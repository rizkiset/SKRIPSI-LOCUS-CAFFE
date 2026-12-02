<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Area;
use App\Models\Meja;
use App\Models\MenuCategory;
use App\Models\Menu;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class ReservationController extends Controller
{
   // Page 1: Menampilkan halaman selamat datang, panduan, denah, dan preview menu
    public function stepOne()
    {
        // 1. Ambil data Area & Meja untuk preview Denah Caffe
        $areas = Area::all()->keyBy('kode_area');
        $mejas = Meja::with('area')->get();
        $mejasKeyed = $mejas->keyBy('kode_meja');

        // 2. Ambil data Kategori & Menu inputan Admin untuk preview Katalog Menu
        $dbCategories = MenuCategory::all()->map(function($c) {
            return [
                'id'   => $c->id,
                'name' => $c->name
            ];
        });
        $dbCategories->prepend(['id' => 'all', 'name' => 'Semua Menu']);

        $dbMenus = Menu::with('category')->get()->map(function($menu) {
            return [
                'id'            => $menu->id,
                'name'          => $menu->name,
                'category'      => $menu->menu_category_id,
                'category_name' => $menu->category->name ?? '-',
                'price'         => $menu->price,
                'description'   => $menu->description ?? '',
                'keterangan'    => $menu->keterangan ?? '',
                'image'         => $menu->image 
                                    ? asset('storage/' . $menu->image) 
                                    : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=500&q=60',
            ];
        });

        return view('reservation.step1', compact('areas', 'mejasKeyed', 'dbCategories', 'dbMenus'));
    }
// Page 2: Menampilkan form penentuan waktu
    public function stepTwo()
    {
        // Ambil jam operasional dari pengaturan Super Admin (format H:i)
        $jamBuka  = substr(Setting::getValue('cafe_open_time', '10:00'), 0, 5);
        $jamTutup = substr(Setting::getValue('cafe_close_time', '22:00'), 0, 5);

        return view('reservation.step2', compact('jamBuka', 'jamTutup'));
    }

    // Memproses data dari Page 2 dan lanjut ke Page 3
    public function storeStepTwo(Request $request)
    {
        $request->validate([
            // DIUBAH: minimal besok (H+1), reservasi hari ini tidak diperbolehkan
            'tanggal'        => 'required|date|after_or_equal:tomorrow',
            'jam_kedatangan' => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_kedatangan',
        ], [
            // DIUBAH: pesan error menyesuaikan aturan baru
            'tanggal.after_or_equal'    => 'Reservasi minimal dilakukan 1 hari sebelumnya. Silakan pilih tanggal mulai besok.',
            'jam_kedatangan.date_format' => 'Format jam kedatangan tidak valid.',
            'jam_selesai.date_format'    => 'Format jam selesai tidak valid.',
            'jam_selesai.after'          => 'Jam selesai harus lebih besar / setelah jam kedatangan.',
        ]);

        // Validasi sisi server: waktu reservasi harus berada dalam jam operasional kafe
        $jamBuka  = substr(Setting::getValue('cafe_open_time', '10:00'), 0, 5);
        $jamTutup = substr(Setting::getValue('cafe_close_time', '22:00'), 0, 5);

        // Format H:i berpadding nol, sehingga aman dibandingkan sebagai string
        if ($request->jam_kedatangan < $jamBuka || $request->jam_selesai > $jamTutup) {
            throw ValidationException::withMessages([
                'jam_kedatangan' => "Reservasi hanya dapat dilakukan pada jam operasional kafe ({$jamBuka} - {$jamTutup}).",
            ]);
        }

        session([
            'reservation.tanggal'        => $request->tanggal,
            'reservation.jam_kedatangan' => $request->jam_kedatangan,
            'reservation.jam_selesai'    => $request->jam_selesai,
        ]);

        session()->flash('success', 'Waktu reservasi berhasil disimpan.');

        return redirect()->route('reservation.step3');
    }
    
    // Page 3: Menampilkan Pemilihan Lokasi & Meja dengan Pengecekan Bentrok Waktu & Jeda Cleaning Soft-Code
    public function stepThree()
    {
        $areas = Area::all()->keyBy('kode_area');
        $mejas = Meja::with('area')->get();
        $mejasKeyed = $mejas->keyBy('kode_meja');

        $tanggal = session('reservation.tanggal');
        $jamKedatangan = session('reservation.jam_kedatangan');
        $jamSelesai = session('reservation.jam_selesai');

        if (!$tanggal || !$jamKedatangan || !$jamSelesai) {
            return redirect()->route('reservation.step2')->with('error', 'Silakan tentukan tanggal dan waktu reservasi terlebih dahulu.');
        }

        $reqStart = self::timeToMinutes($jamKedatangan);
        $reqEnd = self::timeToMinutes($jamSelesai);

        // Ambil durasi jeda cleaning table dari pengaturan global Super Admin (default 5 menit)
        $cleaningBuffer = (int) Setting::getValue('cleaning_buffer_minutes', 5);

        $bookedTables = [];
        $reservations = Reservation::where('tanggal', $tanggal)->where('status', '!=', 'Dibatalkan')->get();

        foreach ($mejas as $meja) {
            $tableReservations = $reservations->where('meja_id', $meja->id);

            foreach ($tableReservations as $res) {
                $exStart = self::timeToMinutes($res->jam_kedatangan);
                // Tambahan jeda waktu cleaning meja (soft-code dari Super Admin)
                $exEnd = self::timeToMinutes($res->jam_selesai) + $cleaningBuffer;

                // Rumus bentrok waktu
                if ($reqStart < $exEnd && $exStart < $reqEnd) {
                    $availableTime = self::minutesToTime($exEnd);
                    $bookedTables[$meja->id] = $availableTime;
                    $bookedTables[$meja->kode_meja] = $availableTime;
                    break;
                }
            }
        }

        // BARU: Daftar meja yang sedang maintenance (diset oleh Admin)
        $maintenanceTables = $mejas->where('is_maintenance', true)
            ->mapWithKeys(fn ($m) => [$m->kode_meja => true])
            ->toArray();

        // BARU: 'maintenanceTables' ditambahkan ke compact
        return view('reservation.step3', compact('areas', 'mejasKeyed', 'bookedTables', 'cleaningBuffer', 'maintenanceTables'));
    }

    // Memproses data Meja dari Page 3
    public function storeStepThree(Request $request)
    {
        $request->validate([
            'meja_id' => 'required'
        ]);

        // BARU: Validasi server-side, tolak jika meja sedang maintenance
        $meja = Meja::find($request->meja_id);
        if ($meja && $meja->is_maintenance) {
            return redirect()->route('reservation.step3')
                ->with('error', 'Maaf, meja tersebut sedang dalam perawatan (maintenance) dan tidak dapat dipesan.');
        }

        session(['reservation.meja_id' => $request->meja_id]);

        return redirect()->route('reservation.step4');
    }
    // Page 4: Menampilkan Pemesanan Menu
    public function stepFour()
    {
        $dbCategories = MenuCategory::all()->map(function($c) {
            return ['id' => $c->id, 'name' => $c->name];
        });
        $dbCategories->prepend(['id' => 'all', 'name' => 'Semua Menu']);

        $dbMenus = Menu::with('category')->get()->map(function($menu) {
            return [
                'id' => $menu->id,
                'name' => $menu->name,
                'category' => $menu->menu_category_id,
                'category_name' => $menu->category->name ?? '-',
                'price' => $menu->price,
                'description' => $menu->description ?? '',
                'keterangan' => $menu->keterangan ?? '',
                'sold_out' => $this->isMenuSoldOut($menu),
                'image' => $menu->image ? asset('storage/'.$menu->image) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=500&q=60',
            ];
        });

        return view('reservation.step4', compact('dbCategories', 'dbMenus'));
    }

    // Memproses data Keranjang (Cart) dari Page 4
    public function storeStepFour(Request $request)
    {
        $request->validate([
            'cart_data'   => 'required|json',
            'total_price' => 'required|numeric|min:0',
        ]);

        $cartArray = json_decode($request->cart_data, true);

        if (empty($cartArray)) {
            return back()->with('error', 'Keranjang pesanan tidak boleh kosong!');
        }

        // Validasi ulang di server: menu sold out / sudah dihapus tidak boleh dipesan
        $menuIds = collect($cartArray)->pluck('id')->filter()->unique()->values();
        $menus   = Menu::whereIn('id', $menuIds)->get()->keyBy('id');

        $tidakTersedia = [];
        foreach ($cartArray as $item) {
            $menu = $menus->get($item['id'] ?? null);

            if (!$menu) {
                $tidakTersedia[] = $item['name'] ?? 'Menu';
            } elseif ($this->isMenuSoldOut($menu)) {
                $tidakTersedia[] = $menu->name;
            }
        }

        if (!empty($tidakTersedia)) {
            return redirect()->route('reservation.step4')->with(
                'error',
                'Maaf, menu berikut sedang sold out / tidak tersedia: ' . implode(', ', array_unique($tidakTersedia)) . '. Silakan pilih menu lain.'
            );
        }

        session([
            'reservation.cart'  => $cartArray,
            'reservation.total_price' => $request->total_price,
        ]);

        return redirect()->route('reservation.step5'); 
    }

    // Menu dianggap sold out jika keterangan mengandung "sold out", "habis", atau "kosong"
    // (aturan yang sama dengan MenuController@toggleStatus)
    private function isMenuSoldOut($menu): bool
    {
        $ket = mb_strtolower(trim((string) ($menu->keterangan ?? '')));

        return str_contains($ket, 'sold out')
            || str_contains($ket, 'habis')
            || str_contains($ket, 'kosong');
    }

    // Page 5: Menampilkan Form Data Diri & Info Aturan DP
    public function stepFive()
    {
        $dpPercentage = (float) Setting::getValue('dp_percentage', 50);
        $dpTimeoutMinutes = (int) Setting::getValue('dp_timeout_minutes', 15);

        return view('reservation.step5', compact('dpPercentage', 'dpTimeoutMinutes'));
    }

    // Memproses input Form Data Diri dari Page 5
    public function storeStepFive(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'whatsapp' => 'required|numeric',
            'catatan'  => 'nullable|string'
        ]);

        session([
            'reservation.customer' => [
                'nama'     => $request->nama,
                'whatsapp' => $request->whatsapp,
                'catatan'  => $request->catatan,
            ]
        ]);

        return redirect()->route('reservation.step6');
    }

    // Page 6: Menampilkan Konfirmasi Pesanan (Summary Lengkap sebelum DP)
    public function stepSix()
    {
        $allData = session('reservation');
        $meja = null;
        
        if (!empty($allData['meja_id'])) {
            $meja = Meja::with('area')->where('id', $allData['meja_id'])->orWhere('kode_meja', $allData['meja_id'])->first();
        }

        $dpPercentage = (float) Setting::getValue('dp_percentage', 50);
        $dpTimeoutMinutes = (int) Setting::getValue('dp_timeout_minutes', 15);

        return view('reservation.step6', compact('meja', 'dpPercentage', 'dpTimeoutMinutes'));
    }

    // Memproses Konfirmasi Akhir (Simpan DB) dan lanjut ke Pembayaran DP
    public function storeStepSix(Request $request)
    {
        $allData = session('reservation');

        if (!$allData) {
            return redirect()->route('reservation.step1')->with('error', 'Sesi reservasi telah habis.');
        }

        $invoiceId = 'INV-' . strtoupper(uniqid());
        $totalPrice = $allData['total_price'] ?? 0;
        $dpPercentage = (float) Setting::getValue('dp_percentage', 50);
        $dpTimeoutMinutes = (int) Setting::getValue('dp_timeout_minutes', 15); // [PERUBAHAN] untuk expiry Midtrans
        
        // Hitung nominal DP yang harus dibayar ke Midtrans
        $dpAmount = ($totalPrice * $dpPercentage) / 100;
        
        $reservation = Reservation::create([
            'invoice_id'       => $invoiceId,
            'payment_order_id' => $invoiceId, // [PERUBAHAN] catat order id Midtrans
            'tanggal'          => $allData['tanggal'] ?? null,
            'jam_kedatangan'   => $allData['jam_kedatangan'] ?? null,
            'jam_selesai'      => $allData['jam_selesai'] ?? null,
            'meja_id'          => $allData['meja_id'] ?? null,
            'cart_data'        => json_encode($allData['cart'] ?? []),
            'total_price'      => $totalPrice,
            'dp_amount'        => $dpAmount, // [PERUBAHAN] simpan nominal DP agar muncul benar di invoice PDF
            'nama_pemesan'     => $allData['customer']['nama'] ?? null,
            'whatsapp'         => $allData['customer']['whatsapp'] ?? null,
            'catatan'          => $allData['customer']['catatan'] ?? null,
            'status'           => 'Pending', // Status awal sebelum dibayar via Midtrans
        ]);

        if (!empty($allData['cart'])) {
            foreach ($allData['cart'] as $item) {
                DB::table('reservation_menus')->insert([
                    'reservation_id' => $reservation->id,
                    'menu_id'        => $item['id'],
                    'qty'            => $item['qty'],
                    'harga_satuan'   => $item['price'],
                    'subtotal'       => $item['price'] * $item['qty'],
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }
        }

        // Generate Midtrans Snap Token secara dinamis
        $snapToken = null;
        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production', false);
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id'     => $invoiceId,
                    'gross_amount' => (int) round($dpAmount), // Pembayaran DP sesuai persentase setting
                ],
                'customer_details' => [
                    'first_name' => $allData['customer']['nama'] ?? 'Customer',
                    'phone'      => $allData['customer']['whatsapp'] ?? '',
                ],
                // [PERUBAHAN] Midtrans ikut kedaluwarsa sesuai pengaturan timeout DP
                'expiry' => [
                    'unit'     => 'minutes',
                    'duration' => $dpTimeoutMinutes,
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);
        } catch (\Exception $e) {
            Log::error("Midtrans Snap Error: " . $e->getMessage());
        }

        // [PERUBAHAN] Reset status bayar lama agar reservasi baru tidak otomatis "berhasil"
        session()->forget('reservation.is_paid');

        session([
            'reservation.invoice_id' => $invoiceId,
            'reservation.snap_token' => $snapToken,
        ]);

        return redirect()->route('reservation.step7');
    }

    // Page 7: Menampilkan QRIS/Snap Pembayaran, Status Berhasil, & Download Invoice
    public function stepSeven()
    {
        $dpPercentage = (float) Setting::getValue('dp_percentage', 50);
        $dpTimeoutMinutes = (int) Setting::getValue('dp_timeout_minutes', 15);
        $qrisImage = Setting::getValue('qris_image');
        $qrisMerchantName = Setting::getValue('qris_merchant_name', 'Locus Caffe');
        
        $invoiceId = session('reservation.invoice_id');
        $snapToken = session('reservation.snap_token');
        $clientKey = config('services.midtrans.client_key');
        $isProduction = (bool) config('services.midtrans.is_production', false);

        $reservation = Reservation::where('invoice_id', $invoiceId)->first();

        return view('reservation.step7', compact(
            'dpPercentage', 
            'dpTimeoutMinutes', 
            'qrisImage', 
            'qrisMerchantName', 
            'snapToken', 
            'clientKey', 
            'isProduction',
            'reservation'
        ));
    }

    // ==========================================
    // FUNGSI HELPER UNTUK KALKULASI WAKTU
    // ==========================================
    private static function timeToMinutes($timeStr) 
    {
        list($hours, $minutes) = explode(':', $timeStr);
        return ((int)$hours * 60) + (int)$minutes;
    }

    private static function minutesToTime($minutes) 
    {
        $hours = floor($minutes / 60) % 24;
        $mins = $minutes % 60;
        return sprintf('%02d:%02d', $hours, $mins);
    }

    /**
     * [PERUBAHAN] Konfirmasi pembayaran sekarang diverifikasi langsung ke Midtrans,
     * tidak lagi percaya begitu saja pada request dari browser.
     */
    public function confirmPayment(Request $request)
    {
        $invoiceId = $request->input('invoice_id') ?? session('reservation.invoice_id');

        $reservation = $invoiceId
            ? Reservation::where('invoice_id', $invoiceId)->first()
            : null;

        if (!$reservation) {
            return response()->json(['success' => false, 'message' => 'Reservasi tidak ditemukan'], 404);
        }

        // Jika sudah Lunas (misalnya sudah diubah oleh webhook), langsung sukses
        if ($reservation->status === 'Lunas') {
            return response()->json(['success' => true]);
        }

        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production', false);

            $status = \Midtrans\Transaction::status($invoiceId);
            $trx = is_array($status) ? (object) $status : $status;

            $transactionStatus = $trx->transaction_status ?? null;
            $fraudStatus       = $trx->fraud_status ?? null;

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            if ($isPaid) {
                $reservation->status = 'Lunas';
                $reservation->paid_at = now();

                if (\Illuminate\Support\Facades\Schema::hasColumn('reservations', 'payment_status')) {
                    $reservation->payment_status = 'paid';
                }

                $reservation->save();

                return response()->json(['success' => true]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Pembayaran belum terkonfirmasi (status: ' . ($transactionStatus ?? 'unknown') . ')',
            ], 422);
        } catch (\Exception $e) {
            Log::error('Cek status Midtrans gagal: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Pembayaran belum terkonfirmasi',
            ], 422);
        }
    }

    // [PERUBAHAN] Method handleNotification dihapus.
    // Webhook sekarang ditangani oleh App\Http\Controllers\Api\MidtransCallbackController@handle

    public function downloadInvoice($invoiceId)
    {
        $reservation = Reservation::with(['meja.area'])
            ->where('invoice_id', $invoiceId)
            ->first();

        $sessionData = session('reservation', []);

        // [PERUBAHAN] Cari meja: meja_id bisa berisi id (angka) atau kode_meja (mis. IN34-01)
        $meja = null;
        if ($reservation && !empty($reservation->meja_id)) {
            $meja = Meja::with('area')->where('kode_meja', $reservation->meja_id)->first();

            if (!$meja && is_numeric($reservation->meja_id)) {
                $meja = Meja::with('area')->find($reservation->meja_id);
            }

            if (!$meja) {
                $meja = $reservation->meja; // fallback ke relasi model
            }
        }

        // Ambil daftar menu secara fleksibel (dari relasi model, kolom JSON, atau session)
        $rawItems = [];
        if ($reservation) {
            foreach (['reservationItems', 'details', 'menus'] as $rel) {
                if (method_exists($reservation, $rel)) {
                    $reservation->load($rel);
                    $rawItems = $reservation->$rel;
                    break;
                }
            }

            if (empty($rawItems) || count($rawItems) === 0) {
                foreach (['items', 'menu_items', 'menus', 'orders', 'pesanan', 'cart'] as $col) {
                    $val = $reservation->getAttribute($col);
                    if (!empty($val)) {
                        $rawItems = is_string($val) ? json_decode($val, true) : $val;
                        break;
                    }
                }
            }
        }

        if (empty($rawItems)) {
            $rawItems = $sessionData['cart'] ?? $sessionData['items'] ?? $sessionData['menus'] ?? [];
        }

        $orderedItems = [];
        foreach ($rawItems as $item) {
            if (is_object($item)) {
                $menuObj = $item->menu ?? null;
                $orderedItems[] = [
                    'name'  => $menuObj->name ?? $menuObj->nama_menu ?? $item->name ?? $item->nama_menu ?? $item->menu_name ?? 'Menu',
                    'qty'   => (int) ($item->quantity ?? $item->qty ?? $item->jumlah ?? 1),
                    'price' => (float) ($item->price ?? $item->harga ?? $menuObj->price ?? $menuObj->harga ?? 0),
                ];
            } elseif (is_array($item)) {
                $orderedItems[] = [
                    'name'  => $item['name'] ?? $item['nama_menu'] ?? $item['menu_name'] ?? 'Menu',
                    'qty'   => (int) ($item['qty'] ?? $item['quantity'] ?? $item['jumlah'] ?? 1),
                    'price' => (float) ($item['price'] ?? $item['harga'] ?? 0),
                ];
            }
        }

        $cafeName  = Setting::getValue('cafe_name', 'Locus Caffe');
        $cafeLogo  = Setting::getValue('cafe_logo');
        $dpPercent = (int) Setting::getValue('dp_percentage', 50);

        // Konversi logo ke Base64 agar tidak deadlock saat memakai php artisan serve
        $logoBase64 = null;
        if (!empty($cafeLogo) && file_exists(public_path('storage/' . $cafeLogo))) {
            $path = public_path('storage/' . $cafeLogo);
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $pdf = Pdf::loadView('reservation.invoice_pdf', [
            'invoiceId'    => $invoiceId,
            'reservation'  => $reservation,
            'meja'         => $meja, // [PERUBAHAN] kirim data meja + area ke template PDF
            'orderedItems' => $orderedItems,
            'sessionData'  => $sessionData,
            'cafeName'     => $cafeName,
            'logoBase64'   => $logoBase64,
            'dpPercent'    => $dpPercent,
        ])->setPaper('a5', 'portrait');

        return $pdf->download('Invoice-' . $invoiceId . '.pdf');
    }
}
