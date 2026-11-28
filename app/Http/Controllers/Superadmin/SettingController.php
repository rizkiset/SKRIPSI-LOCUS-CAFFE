<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Memperbarui Aturan DP & Waktu Jeda Cleaning Table
     */
    public function update(Request $request)
    {
        $request->validate([
            'cafe_name'               => 'nullable|string|max:100',
            'dp_percentage'           => 'required|numeric|min:0|max:100',
            'dp_timeout_minutes'      => 'required|integer|min:1|max:1440',
            'cleaning_buffer_minutes' => 'required|integer|min:0|max:240',
        ]);

        if ($request->filled('cafe_name')) {
            Setting::setValue('cafe_name', $request->cafe_name);
        }
        Setting::setValue('dp_percentage', $request->dp_percentage);
        Setting::setValue('dp_timeout_minutes', $request->dp_timeout_minutes);
        Setting::setValue('cleaning_buffer_minutes', $request->cleaning_buffer_minutes);

        Activity::create([
            'user_id'     => auth()->id(),
            'description' => "Memperbarui aturan booking (DP: {$request->dp_percentage}%, Batas Bayar: {$request->dp_timeout_minutes} mnt, Jeda Cleaning: {$request->cleaning_buffer_minutes} mnt)."
        ]);

        return redirect()->route('super_admin.dashboard')
            ->with('success', 'Aturan DP dan waktu jeda cleaning table berhasil diperbarui.')
            ->with('active_tab', 'pengaturan');
    }

    /**
     * Memperbarui Jam Operasional Kafe (Jam Buka & Jam Tutup)
     */
    public function updateHours(Request $request)
    {
        $request->validate([
            'cafe_open_time'  => 'required|date_format:H:i',
            'cafe_close_time' => 'required|date_format:H:i|after:cafe_open_time',
        ], [
            'cafe_open_time.date_format'  => 'Format jam buka tidak valid.',
            'cafe_close_time.date_format' => 'Format jam tutup tidak valid.',
            'cafe_close_time.after'       => 'Jam tutup harus lebih besar / setelah jam buka.',
        ]);

        Setting::setValue('cafe_open_time', $request->cafe_open_time);
        Setting::setValue('cafe_close_time', $request->cafe_close_time);

        Activity::create([
            'user_id'     => auth()->id(),
            'description' => "Memperbarui jam operasional kafe (Buka: {$request->cafe_open_time}, Tutup: {$request->cafe_close_time})."
        ]);

        return redirect()->route('super_admin.dashboard')
            ->with('success', 'Jam operasional kafe berhasil diperbarui.')
            ->with('active_tab', 'pengaturan');
    }

    /**
     * Memperbarui Nama Kafe & Logo (Tampil di User, Admin, dan Super Admin)
     */
    public function updateBranding(Request $request)
    {
        $existingLogo = Setting::getValue('cafe_logo');

        $request->validate([
            'cafe_name' => 'required|string|max:100',
            'cafe_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
        ]);

        Setting::setValue('cafe_name', $request->cafe_name);

        if ($request->hasFile('cafe_logo')) {
            if ($existingLogo && Storage::disk('public')->exists($existingLogo)) {
                Storage::disk('public')->delete($existingLogo);
            }

            $path = $request->file('cafe_logo')->store('branding', 'public');
            Setting::setValue('cafe_logo', $path);
        }

        Activity::create([
            'user_id'     => auth()->id(),
            'description' => "Memperbarui identitas & logo kafe ({$request->cafe_name})."
        ]);

        return redirect()->route('super_admin.dashboard')
            ->with('success', 'Nama kafe dan logo berhasil diperbarui.')
            ->with('active_tab', 'pengaturan');
    }

    /**
     * Memperbarui Konfigurasi API Payment Gateway
     */
    public function updatePayment(Request $request)
    {
        return redirect()->route('super_admin.dashboard')
            ->with('error', 'Konfigurasi API Midtrans dikelola secara eksklusif melalui file .env server.')
            ->with('active_tab', 'pengaturan');
    }

    /**
     * Memperbarui Data & Barcode QRIS Locus Caffe
     */
    public function updateQris(Request $request)
    {
        $existingQris = Setting::getValue('qris_image');

        $request->validate([
            'qris_merchant_name' => 'required|string|max:100',
            'qris_image'         => ($existingQris ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        Setting::setValue('qris_merchant_name', $request->qris_merchant_name);

        if ($request->hasFile('qris_image')) {
            if ($existingQris && Storage::disk('public')->exists($existingQris)) {
                Storage::disk('public')->delete($existingQris);
            }

            $path = $request->file('qris_image')->store('qris', 'public');
            Setting::setValue('qris_image', $path);
        }

        Activity::create([
            'user_id'     => auth()->id(),
            'description' => "Memperbarui data barcode QRIS ({$request->qris_merchant_name})."
        ]);

        return redirect()->route('super_admin.dashboard')
            ->with('success', 'Data barcode QRIS berhasil diperbarui.')
            ->with('active_tab', 'pengaturan');
    }

    /**
     * Memperbarui Nomor WhatsApp Pengirim (Marketing) & Penerima (Operasional)
     */
    public function updateWhatsapp(Request $request)
    {
        $request->validate([
            'wa_marketing'         => 'required|string|max:20',
            'nama_pic_marketing'   => 'nullable|string|max:100',
            'wa_operasional'       => 'required|string|max:20',
            'nama_pic_operasional' => 'nullable|string|max:100',
        ]);

        $normalizePhone = function ($phone) {
            $digits = preg_replace('/\D/', '', $phone);
            if (str_starts_with($digits, '0')) {
                return '62' . substr($digits, 1);
            }
            if (!str_starts_with($digits, '62')) {
                return '62' . $digits;
            }
            return $digits;
        };

        $waMarketing   = $normalizePhone($request->wa_marketing);
        $waOperasional = $normalizePhone($request->wa_operasional);

        Setting::setValue('wa_marketing', $waMarketing);
        Setting::setValue('nama_pic_marketing', $request->nama_pic_marketing ?: 'Tim Marketing Locus Caffe');
        Setting::setValue('wa_operasional', $waOperasional);
        Setting::setValue('nama_pic_operasional', $request->nama_pic_operasional ?: 'PIC Operasional (Kitchen & Bar)');

        Activity::create([
            'user_id'     => auth()->id(),
            'description' => "Memperbarui konfigurasi WhatsApp serah terima (Marketing: {$waMarketing}, Operasional: {$waOperasional})."
        ]);

        return redirect()->route('super_admin.dashboard')
            ->with('success', 'Pengaturan nomor WhatsApp Pengirim (Marketing) & Penerima (Operasional) berhasil diperbarui.')
            ->with('active_tab', 'pengaturan');
    }
}