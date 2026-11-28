<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $laporan['judul'] }} - {{ $kafe['nama'] }}</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #1f2937; }

        .kop { width: 100%; border-collapse: collapse; border-bottom: 3px solid #123F36; }
        .kop td { padding: 0 0 8px 0; vertical-align: bottom; }
        .kop .nama { font-size: 20px; font-weight: bold; color: #123F36; }
        .kop .alamat { font-size: 8px; color: #6b7280; margin-top: 2px; }
        .kop .judul { text-align: right; font-size: 8px; color: #6b7280; }
        .kop .judul strong { display: block; font-size: 11px; color: #123F36; }

        h1 { font-size: 14px; color: #123F36; margin: 14px 0 2px 0; }
        .meta { color: #6b7280; font-size: 8.5px; margin: 0 0 8px 0; }

        table.kpi { width: 100%; border-collapse: separate; border-spacing: 6px; margin: 0 -6px 4px -6px; }
        table.kpi td { border: 1px solid #E8DCC4; background: #F9F7F2; padding: 7px 9px; vertical-align: top; }
        .kpi .label { font-size: 8px; color: #6b7280; }
        .kpi .value { font-size: 13px; font-weight: bold; margin-top: 2px; }
        .kpi .sub { font-size: 7.5px; color: #6b7280; margin-top: 1px; }
        .green { color: #123F36; } .yellow { color: #8A6A00; } .red { color: #9B2C1F; } .default { color: #1f2937; }

        /* Insight 2 Kolom (Jam Tersibuk & Menu Terlaris) */
        table.insight-wrap { width: 100%; border-collapse: separate; border-spacing: 8px; margin: 4px -8px 6px -8px; page-break-inside: avoid; }
        table.insight-wrap > tbody > tr > td.box { width: 50%; border: 1px solid #E8DCC4; background: #FFFFFF; padding: 8px 10px; vertical-align: top; }
        .box-title { font-size: 10px; font-weight: bold; color: #123F36; margin-bottom: 1px; }
        .box-sub { font-size: 7px; color: #6b7280; margin-bottom: 6px; }
        table.bar-list { width: 100%; border-collapse: collapse; }
        table.bar-list td { padding: 2px 0; font-size: 7.5px; vertical-align: middle; }
        .bar-track { width: 100%; height: 7px; background: #F9F7F2; border: 1px solid #E8DCC4; }
        .bar-fill { height: 7px; background: #123F36; }

        table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data th { background: #123F36; color: #E8DCC4; font-size: 8px; padding: 6px 5px; border: 1px solid #123F36; }
        table.data td { padding: 5px; border: 1px solid #E8DCC4; font-size: 8px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #FBFAF6; }
        table.data tfoot td { background: #F9F7F2; font-weight: bold; color: #123F36; border-top: 2px solid #123F36; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }

        .left { text-align: left; } .right { text-align: right; } .center { text-align: center; }
        .mono { font-family: 'DejaVu Sans Mono', monospace; font-size: 7.5px; }
        .empty { text-align: center; padding: 18px; color: #6b7280; }

        .ttd { width: 100%; margin-top: 26px; border-collapse: collapse; page-break-inside: avoid; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; padding: 0 30px; }
        .ttd .ruang { height: 62px; }
        .ttd .garis { border-top: 1px solid #1f2937; padding-top: 3px; margin: 0 40px; }

        .cetak { margin-top: 14px; font-size: 7.5px; color: #9ca3af; }
    </style>
</head>
<body>

    {{-- KOP --}}
    <table class="kop">
        <tr>
            <td>
                <div class="nama">{{ strtoupper($kafe['nama']) }}</div>
                @if ($kafe['alamat'] || $kafe['telepon'])
                    <div class="alamat">
                        {{ $kafe['alamat'] }}@if ($kafe['alamat'] && $kafe['telepon']) &nbsp;|&nbsp; @endif @if ($kafe['telepon']) Telp. {{ $kafe['telepon'] }} @endif
                    </div>
                @endif
            </td>
            <td class="judul">
                <strong>{{ strtoupper($laporan['judul']) }}</strong>
                Dokumen internal manajemen
            </td>
        </tr>
    </table>

    <h1>{{ $laporan['judul'] }}</h1>
    <p class="meta">
        Periode: <strong>{{ $laporan['periode'] }}</strong> &nbsp;|&nbsp;
        {{ $laporan['basis'] }} &nbsp;|&nbsp;
        {{ $laporan['status_label'] }}
    </p>

    @php
        $perRow = count($laporan['kpi']) % 4 === 0 ? 4 : 3;
        $show   = $laporan['show'];
        $fin    = $laporan['fin'] ?? null;
    @endphp

    {{-- KPI --}}
    <table class="kpi">
        @foreach (collect($laporan['kpi'])->chunk($perRow) as $chunk)
            <tr>
                @foreach ($chunk as $k)
                    <td style="width: {{ round(100 / $perRow, 2) }}%;">
                        <div class="label">{{ $k['label'] }}</div>
                        <div class="value {{ $k['tone'] ?? 'default' }}">{{ $k['value'] }}</div>
                        @if (!empty($k['sub']))<div class="sub">{{ $k['sub'] }}</div>@endif
                    </td>
                @endforeach
                @for ($i = $chunk->count(); $i < $perRow; $i++)<td style="border:none;background:none;"></td>@endfor
            </tr>
        @endforeach
    </table>

    {{-- JAM RESERVASI TERSIBUK (reservasi) & MENU TERLARIS (menu) --}}
    @if ($show['peak'] || $show['top'])
    @php $lebar = ($show['peak'] && $show['top']) ? '50%' : '100%'; @endphp
    <table class="insight-wrap">
        <tr>
            @if ($show['peak'])
            <td class="box" style="width: {{ $lebar }};">
                <div class="box-title">Jam Reservasi Tersibuk</div>
                <div class="box-sub">Berdasarkan jam kedatangan pada periode terpilih</div>
                @if (!empty($peakHours))
                    <table class="bar-list">
                        @foreach ($peakHours as $hour => $count)
                            <tr>
                                <td style="width: 36px; color: #6b7280;">{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00</td>
                                <td>
                                    <div class="bar-track">
                                        <div class="bar-fill" style="width: {{ max(3, round($count / $peakMax * 100)) }}%;"></div>
                                    </div>
                                </td>
                                <td style="width: 28px; text-align: right; font-weight: bold;">{{ $count }}</td>
                            </tr>
                        @endforeach
                    </table>
                @else
                    <div style="text-align:center; color:#6b7280; padding:12px 0; font-size:8px;">Belum ada data.</div>
                @endif
            </td>
            @endif

            @if ($show['top'])
            <td class="box" style="width: {{ $lebar }};">
                <div class="box-title">Menu Terlaris (Top 5)</div>
                <div class="box-sub">Porsi menu dipesan pada periode terpilih</div>
                @if (!empty($topMenus))
                    <table class="bar-list">
                        @foreach ($topMenus as $i => $m)
                            <tr>
                                <td style="padding-top: 3px;">
                                    <strong>{{ $i + 1 }}. {{ $m['name'] }}</strong>
                                    <span style="float:right; color:#6b7280;">{{ $m['qty'] }} porsi</span>
                                    <div class="bar-track" style="margin-top: 2px;">
                                        <div class="bar-fill" style="width: {{ max(3, round($m['qty'] / $topMenuMax * 100)) }}%;"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                @else
                    <div style="text-align:center; color:#6b7280; padding:12px 0; font-size:8px;">Belum ada data menu.</div>
                @endif
            </td>
            @endif
        </tr>
    </table>
    @endif

    {{-- HARI PALING RAMAI + MEJA FAVORIT (reservasi) --}}
    @if ($show['hari'] || $show['meja'])
        @php $ex = $laporan['extra']; @endphp
        <table class="insight-wrap" style="page-break-inside: auto;">
            <tr>
                <td class="box" style="width: 50%;">
                    <div class="box-title">Hari Paling Ramai</div>
                    <div class="box-sub">Reservasi per hari (Senin - Minggu) pada periode terpilih</div>
                    <table class="bar-list">
                        @foreach ($ex['hari'] as $h)
                            <tr>
                                <td style="width: 40px; color: #6b7280;">{{ $h['nama'] }}</td>
                                <td>
                                    <div class="bar-track">
                                        <div class="bar-fill" style="width: {{ $h['jumlah'] > 0 ? max(3, round($h['jumlah'] / $ex['hariMax'] * 100)) : 0 }}%;"></div>
                                    </div>
                                </td>
                                <td style="width: 28px; text-align: right; font-weight: bold;">{{ $h['jumlah'] }}</td>
                            </tr>
                        @endforeach
                    </table>
                </td>
                <td class="box" style="width: 50%;">
                    <div class="box-title">Meja Favorit</div>
                    <div class="box-sub">Seluruh meja &middot; dipesan berapa kali</div>
                    @if (!empty($ex['meja']))
                        <table class="bar-list">
                            @foreach ($ex['meja'] as $m)
                                <tr>
                                    <td style="width: 90px; color: #6b7280;">{{ $m['nama'] }}</td>
                                    <td>
                                        <div class="bar-track">
                                            <div class="bar-fill" style="width: {{ $m['jumlah'] > 0 ? max(3, round($m['jumlah'] / $ex['mejaMax'] * 100)) : 0 }}%;"></div>
                                        </div>
                                    </td>
                                    <td style="width: 28px; text-align: right; font-weight: bold;">{{ $m['jumlah'] }}x</td>
                                </tr>
                            @endforeach
                        </table>
                    @else
                        <div style="text-align:center; color:#6b7280; padding:12px 0; font-size:8px;">Belum ada data meja.</div>
                    @endif
                </td>
            </tr>
        </table>
    @endif

    {{-- KEUANGAN: REKAP QRIS + ARUS KAS --}}
    @if ($fin)
        <table class="insight-wrap">
            <tr>
                <td class="box" style="width: 34%;">
                    <div class="box-title">Rekap QRIS Dinamis</div>
                    <div class="box-sub">Pembayaran DP 50% via QRIS Midtrans</div>
                    <div style="font-size:7.5px; color:#6b7280;">Total diterima via QRIS</div>
                    <div style="font-size:14px; font-weight:bold; color:#123F36;">{{ $fin['qris']['total'] }}</div>
                    <div style="font-size:7.5px; color:#6b7280;">{{ number_format($fin['qris']['count'], 0, ',', '.') }} transaksi berhasil @if ($fin['qris']['count'] > 0)&middot; {{ $fin['qris']['verified'] }} terverifikasi Midtrans @endif</div>
                    <div style="margin-top:8px; padding-top:6px; border-top:1px solid #E8DCC4; font-size:7.5px; color:#6b7280;">Pelunasan tunai di kafe</div>
                    <div style="font-size:11px; font-weight:bold;">{{ $fin['tunai']['total'] }}</div>
                    <div style="font-size:7.5px; color:#6b7280;">{{ number_format($fin['tunai']['count'], 0, ',', '.') }} transaksi</div>
                </td>
                <td class="box" style="width: 66%;">
                    <div class="box-title">Arus Kas ({{ $fin['grafik'] === 'harian' ? 'Harian' : 'Bulanan' }})</div>
                    <div class="box-sub">
                        DP 50% (hijau) vs Pelunasan (emas) &middot;
                        {{ $fin['kedatangan'] ? 'menurut tanggal kedatangan tamu' : 'menurut tanggal pembayaran masuk' }}
                        &middot; periode tanpa transaksi tidak ditampilkan
                    </div>
                    @php $arus = collect($fin['periods'])->filter(fn ($p) => $p['dp'] > 0 || $p['pelunasan'] > 0); @endphp
                    @if ($arus->count())
                        <table class="bar-list">
                            @foreach ($arus as $p)
                                <tr>
                                    <td style="width: 44px; color:#6b7280;">{{ $p['label'] }}</td>
                                    <td>
                                        <div class="bar-track"><div class="bar-fill" style="width: {{ max(2, round($p['dp'] / $fin['chartMax'] * 100)) }}%;"></div></div>
                                        <div class="bar-track" style="margin-top:1px;"><div class="bar-fill" style="background:#C9A24B; width: {{ max(2, round($p['pelunasan'] / $fin['chartMax'] * 100)) }}%;"></div></div>
                                    </td>
                                    <td style="width: 96px; text-align:right; font-size:7px;">
                                        DP Rp {{ number_format($p['dp'], 0, ',', '.') }}<br>
                                        Lunas Rp {{ number_format($p['pelunasan'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    @else
                        <div style="text-align:center; color:#6b7280; padding:12px 0; font-size:8px;">Belum ada dana masuk pada periode ini.</div>
                    @endif
                </td>
            </tr>
        </table>
    @endif

    {{-- TABEL --}}
    @if ($show['tabel'])
    <table class="data">
        <thead>
            <tr>
                @foreach ($laporan['columns'] as $c)
                    <th class="{{ $c['align'] }}">{{ $c['label'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan['rows'] as $row)
                <tr>
                    @foreach ($laporan['columns'] as $c)
                        <td class="{{ $c['align'] }} {{ $c['type'] === 'mono' ? 'mono' : '' }}">{{ $row[$c['key']] }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td class="empty" colspan="{{ count($laporan['columns']) }}">Tidak ada data pada periode dan filter ini.</td></tr>
            @endforelse
        </tbody>
        @if ($laporan['rows']->count() && !empty($laporan['footer']))
            <tfoot>
                <tr>
                    @foreach ($laporan['columns'] as $c)
                        <td class="{{ $c['align'] }}">{{ $laporan['footer'][$c['key']] ?? '' }}</td>
                    @endforeach
                </tr>
            </tfoot>
        @endif
    </table>
    @endif

    @if (!empty($laporan['catatan']))
        <p class="meta" style="margin-top:6px;">Catatan: {{ $laporan['catatan'] }}</p>
    @endif

    {{-- TANDA TANGAN --}}
    <table class="ttd">
        <tr>
            <td>
                Dibuat oleh,<br>Admin
                <div class="ruang"></div>
                <div class="garis">&nbsp;</div>
            </td>
            <td>
                Mengetahui,<br>Manajer
                <div class="ruang"></div>
                <div class="garis">&nbsp;</div>
            </td>
        </tr>
    </table>

    <div class="cetak">Dicetak pada {{ $dicetakPada }} oleh {{ $dicetakOleh }}</div>

</body>
</html>