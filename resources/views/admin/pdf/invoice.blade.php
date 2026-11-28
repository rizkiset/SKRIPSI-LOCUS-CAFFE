<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $reservation->invoice_id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 12px; line-height: 1.5; }
        .header { background-color: #123F36; color: #E8DCC4; padding: 20px; border-radius: 8px; }
        .header h1 { margin: 0; color: #ffffff; font-size: 20px; }
        .header p { margin: 4px 0 0; font-size: 11px; }
        .box { border: 1px solid #d1d5db; border-radius: 8px; padding: 14px; margin-top: 14px; }
        .title { font-size: 11px; font-weight: bold; text-transform: uppercase; color: #123F36; margin-bottom: 8px; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px; }
        table.info { width: 100%; border-collapse: collapse; }
        table.info td { padding: 4px 0; vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.items th { background-color: #F9F7F2; color: #123F36; text-align: left; padding: 8px; border-bottom: 2px solid #123F36; font-size: 11px; }
        table.items td { padding: 8px; border-bottom: 1px solid #e5e7eb; }
        .confirm-box { margin-top: 18px; border: 2px dashed #123F36; background-color: #F9F7F2; padding: 16px; border-radius: 8px; text-align: center; }
        .btn-confirm { display: inline-block; background-color: #123F36; color: #E8DCC4; text-decoration: none; font-weight: bold; padding: 12px 24px; border-radius: 6px; font-size: 13px; margin: 8px 0; }
        .small-url { font-size: 9px; color: #4b5563; word-break: break-all; }

        /* Kotak Keterangan (catatan pemesan) */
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

    @php
        // Catatan / keterangan pemesan.
        // wordwrap(..., true) memotong paksa kata panjang tanpa spasi agar tidak keluar dari kotak.
        $catatan = $reservation->catatan ?? null;
        $catatanTampil = !empty(trim((string) $catatan))
            ? wordwrap(trim((string) $catatan), 80, "\n", true)
            : '-';
    @endphp

    <div class="header">
        <h1>LOCUS CAFFE · INVOICE &amp; WORK ORDER</h1>
        <p>No. Invoice: <strong>{{ $reservation->invoice_id }}</strong> | Status Pembayaran: <strong>{{ strtoupper($reservation->status) }}</strong></p>
    </div>

    <div class="box">
        <div class="title">Informasi Serah Terima Dokumen</div>
        <table class="info">
            <tr>
                <td width="50%">
                    <strong>Pengirim (Marketing):</strong><br>
                    {{ $namaPicMarketing }} (WA: {{ $waMarketing }})
                </td>
                <td width="50%">
                    <strong>Penerima (Operasional):</strong><br>
                    {{ $namaPicOperasional }} (WA: {{ $waOperasional }})
                </td>
            </tr>
        </table>
    </div>

    <div class="box">
        <div class="title">Detail Reservasi Customer</div>
        <table class="info">
            <tr>
                <td width="25%">Nama Pemesan</td>
                <td width="25%">: <strong>{{ $reservation->nama_pemesan }}</strong></td>
                <td width="25%">Tanggal</td>
                <td width="25%">: <strong>{{ \Carbon\Carbon::parse($reservation->tanggal)->translatedFormat('j F Y') }}</strong></td>
            </tr>
            <tr>
                <td>No. WhatsApp</td>
                <td>: {{ $reservation->whatsapp }}</td>
                <td>Jam Reservasi</td>
                <td>: <strong>{{ $reservation->jam_kedatangan }} - {{ $reservation->jam_selesai }} WIB</strong></td>
            </tr>
            <tr>
                <td>Area &amp; Meja</td>
                <td colspan="3">: <strong>{{ $meja ? ($meja->nama_meja . ' - ' . ($meja->area->nama_area ?? '-')) : $reservation->meja_id }}</strong></td>
            </tr>
        </table>
    </div>

    {{-- Keterangan (catatan tambahan dari pemesan) --}}
    <div class="box">
        <div class="title">Keterangan</div>
        <p class="note-text">{{ $catatanTampil }}</p>
    </div>

    <div class="box">
        <div class="title">Rincian Menu Pre-Order</div>
        <table class="items">
            <thead>
                <tr>
                    <th>Nama Menu</th>
                    <th style="text-align:center;">Qty</th>
                    <th style="text-align:right;">Harga Satuan</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menus as $item)
                <tr>
                    <td><strong>{{ $item['name'] ?? '-' }}</strong></td>
                    <td style="text-align:center;">{{ $item['qty'] ?? 1 }}</td>
                    <td style="text-align:right;">Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }}</td>
                    <td style="text-align:right;">Rp {{ number_format(($item['price'] ?? 0) * ($item['qty'] ?? 1), 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="3" style="text-align:right; font-weight:bold;">TOTAL PEMBAYARAN</td>
                    <td style="text-align:right; font-weight:bold;">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- KOTAK VALIDASI OPERASIONAL (HYPERLINK AKTIF DI DALAM PDF) -->
    <div class="confirm-box">
        <p style="margin:0; font-weight:bold; color:#123F36; font-size:13px;">VALIDASI PENERIMAAN OLEH TIM OPERASIONAL</p>
        <p style="margin:4px 0 8px; font-size:11px; color:#374151;">
            Setelah mengecek rincian meja dan menu di atas, klik tombol di bawah ini untuk mengonfirmasi ke sistem bahwa PDF &amp; orderan telah diterima:
        </p>

        <a href="{{ $confirmUrl }}" target="_blank" class="btn-confirm">
            KLIK DI SINI UNTUK KONFIRMASI TERIMA ORDERAN
        </a>

        <p class="small-url">Atau buka tautan berikut jika tombol tidak merespons: {{ $confirmUrl }}</p>
    </div>

</body>
</html>