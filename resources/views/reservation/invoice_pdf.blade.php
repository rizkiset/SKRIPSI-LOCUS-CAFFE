<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoiceId }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; margin: 0; padding: 20px; }
        .header { border-bottom: 2px solid #123F36; padding-bottom: 12px; margin-bottom: 16px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .cafe-name { font-size: 18px; font-weight: bold; color: #123F36; margin: 0; }
        .subtitle { font-size: 10px; color: #6b7280; margin-top: 2px; }
        .badge-paid { background-color: #dcfce7; color: #15803d; border: 1px solid #86efac; padding: 4px 10px; border-radius: 12px; font-weight: bold; font-size: 10px; }
        .box { background-color: #F9F7F2; border: 1px solid #E8DCC4; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px; }
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 3px 0; vertical-align: top; }
        .label { color: #6b7280; width: 38%; }
        .value { font-weight: bold; color: #123F36; text-align: right; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 8px; margin-bottom: 14px; }
        .items-table th { background-color: #123F36; color: #E8DCC4; text-align: left; padding: 6px 8px; font-size: 10px; }
        .items-table td { border-bottom: 1px solid #e5e7eb; padding: 6px 8px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary-table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        .summary-table td { padding: 4px 0; }
        .total-row td { border-top: 1.5px solid #123F36; padding-top: 8px; font-size: 13px; font-weight: bold; color: #123F36; }
        .footer { margin-top: 20px; border-top: 1px dashed #d1d5db; padding-top: 10px; text-align: center; font-size: 9.5px; color: #6b7280; }

        /* Kotak Keterangan (catatan pemesan) */
        .note-title { font-weight: bold; color: #123F36; margin: 0 0 4px 0; }
        .note-text {
            margin: 0;
            text-align: left;
            font-weight: normal;
            color: #1f2937;
            line-height: 1.5;
            white-space: pre-line;      /* pertahankan baris baru dari form */
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
    </style>
</head>
<body>
    {{-- Nama kolom disesuaikan dengan model Reservation & struktur session --}}
    @php
        $customerName  = $reservation->nama_pemesan ?? ($sessionData['customer']['nama'] ?? 'Pelanggan');
        $customerPhone = $reservation->whatsapp ?? ($sessionData['customer']['whatsapp'] ?? '-');
        $date          = $reservation->tanggal ?? ($sessionData['tanggal'] ?? date('Y-m-d'));
        $startTime     = substr($reservation->jam_kedatangan ?? ($sessionData['jam_kedatangan'] ?? '-'), 0, 5);
        $endTime       = substr($reservation->jam_selesai ?? ($sessionData['jam_selesai'] ?? '-'), 0, 5);
        $mejaNama      = $meja->nama_meja ?? '-';
        $areaNama      = $meja->area->nama_area ?? '-';
        $totalPrice    = $reservation->total_price ?? ($sessionData['total_price'] ?? 0);
        $dpPaid        = (!empty($reservation->dp_amount) && $reservation->dp_amount > 0)
                            ? $reservation->dp_amount
                            : ($totalPrice * ($dpPercent / 100));
        $remaining     = max(0, $totalPrice - $dpPaid);

        // Catatan / keterangan pemesan.
        // wordwrap(..., true) memotong paksa kata panjang tanpa spasi agar tidak keluar dari kotak.
        $catatan = $reservation->catatan ?? ($sessionData['customer']['catatan'] ?? null);
        $catatanTampil = !empty(trim((string) $catatan))
            ? wordwrap(trim((string) $catatan), 60, "\n", true)
            : '-';
    @endphp

    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 52px;">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" style="width: 44px; height: 44px; object-fit: contain;">
                    @endif
                </td>
                <td>
                    <p class="cafe-name">{{ $cafeName }}</p>
                    <p class="subtitle">Bukti Reservasi Meja &amp; Pre-Order Menu</p>
                </td>
                <td class="text-right">
                    <span class="badge-paid">DP LUNAS ({{ $dpPercent }}%)</span>
                </td>
            </tr>
        </table>
    </div>

    <div class="box">
        <table class="info-table">
            <tr>
                <td class="label">No. Invoice</td>
                <td class="value">{{ $invoiceId }}</td>
            </tr>
            <tr>
                <td class="label">Nama Pemesan</td>
                <td class="value">{{ $customerName }} ({{ $customerPhone }})</td>
            </tr>
            <tr>
                <td class="label">Tanggal Kunjungan</td>
                <td class="value">{{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Jam Reservasi</td>
                <td class="value">{{ $startTime }} - {{ $endTime }} WIB</td>
            </tr>
            <tr>
                <td class="label">Area &amp; Meja</td>
                <td class="value">{{ $areaNama }} &mdash; {{ $mejaNama }}</td>
            </tr>
        </table>
    </div>

    {{-- Keterangan (catatan tambahan dari pemesan) --}}
    <div class="box">
        <p class="note-title">Keterangan</p>
        <p class="note-text">{{ $catatanTampil }}</p>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Menu Pre-Order</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orderedItems as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td class="text-center">{{ $item['qty'] }}</td>
                    <td class="text-right">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center" style="color: #6b7280;">Reservasi Meja (Tanpa Pre-Order Menu)</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="box">
        <table class="summary-table">
            <tr>
                <td class="label">Total Pesanan</td>
                <td class="value">Rp {{ number_format($totalPrice, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">DP Dibayar via QRIS ({{ $dpPercent }}%)</td>
                <td class="value" style="color: #15803d;">- Rp {{ number_format($dpPaid, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td>Sisa Pelunasan di Kasir</td>
                <td class="text-right">Rp {{ number_format($remaining, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Harap tunjukkan invoice digital/cetak ini kepada kasir saat tiba di {{ $cafeName }}.<br>
        Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB
    </div>
</body>
</html>