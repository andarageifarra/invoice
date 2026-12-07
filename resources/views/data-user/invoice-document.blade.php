<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $invoice->no_tagihan }}</title>
    <style>
        @if ($calibriFonts !== null)
            @font-face {
                font-family: Calibri;
                font-style: normal;
                font-weight: 400;
                src: url('{{ $calibriFonts['regular'] }}') format('truetype');
            }
            @font-face {
                font-family: Calibri;
                font-style: normal;
                font-weight: 700;
                src: url('{{ $calibriFonts['bold'] }}') format('truetype');
            }
            @font-face {
                font-family: Calibri;
                font-style: italic;
                font-weight: 400;
                src: url('{{ $calibriFonts['italic'] }}') format('truetype');
            }
            @font-face {
                font-family: Calibri;
                font-style: italic;
                font-weight: 700;
                src: url('{{ $calibriFonts['bold_italic'] }}') format('truetype');
            }
        @endif
        @page { size: A4 portrait; margin: 0; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #fff;
            color: #111;
            font-family: Calibri, Arial, "DejaVu Sans", sans-serif;
            font-size: 8pt;
        }
        .invoice-page {
            box-sizing: content-box;
            width: 198.85mm;
            min-height: 258.7mm;
            margin: 0 auto;
            padding: 19.3mm 4.8mm 19mm 6.35mm;
            background: #fff;
        }
        .header {
            display: table;
            width: 100%;
            height: 36.78mm;
            table-layout: fixed;
            margin-bottom: 0;
        }
        .header-cell {
            display: table-cell;
            vertical-align: top;
        }
        .header-left { width: 35.9%; }
        .header-center { width: 23.2%; }
        .header-right { width: 40.9%; }
        .urban-logo {
            width: 23mm;
            height: 18.3mm;
            object-fit: contain;
            object-position: left top;
        }
        .dipointer-logo {
            width: 33mm;
            height: 25.4mm;
            object-fit: contain;
            object-position: right top;
            float: right;
        }
        .invoice-heading {
            margin-top: 15.875mm;
            text-align: center;
        }
        .invoice-heading strong {
            display: block;
            width: 100%;
            height: 10.319mm;
            padding: 0;
            border-bottom: 1.5px solid #111;
            font-size: 22pt;
            line-height: 10.319mm;
            font-style: italic;
            color: #808080;
        }
        .invoice-heading small {
            display: block;
            height: 5.292mm;
            margin-top: 0;
            padding: 0;
            border-top: 1px solid #111;
            font-size: 11pt;
            line-height: 5.292mm;
        }
        .top-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-bottom: 9.208mm;
        }
        .top-left, .top-right {
            display: table-cell;
            vertical-align: top;
            line-height: 12pt;
        }
        .top-left { width: 47%; }
        .top-right { width: 53%; padding-top: 15pt; }
        .bill-to-label { line-height: 15pt; }
        .label { font-weight: 400; }
        .issuer { font-weight: 700; }
        .meta-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }
        .meta-table td { padding: 0; line-height: 12pt; vertical-align: baseline; }
        .meta-label { width: 47%; white-space: nowrap; }
        .meta-colon { width: 1%; }
        .meta-value { width: 52%; white-space: nowrap; }
        .period-value { font-weight: 700; }
        .meta-label em { font-size: 8pt; font-weight: 400; }
        .due-date { color: #c00000; font-weight: 700; }
        .items {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 0;
        }
        .items th {
            height: 5.292mm;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 0 1mm;
            background: #dae3f3;
            color: #000;
            font-size: 8pt;
            line-height: 12pt;
            text-align: center;
        }
        .items td {
            height: 4.57mm;
            padding: 0.35mm 1mm;
            border-top: 0.5px solid #222;
            border-bottom: 0.5px solid #222;
            vertical-align: middle;
        }
        .items td.description { padding-left: 2mm; }
        .items .net-period { font-weight: 700; }
        .items .money { display: table; width: 100%; table-layout: fixed; white-space: nowrap; }
        .items .money span { display: table-cell; }
        .items .money span:last-child { text-align: right; }
        .items .center { text-align: center; }
        .summary-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-top: 0;
        }
        .summary-bottom-rule {
            height: 0;
            margin-top: -1px;
            border-top: 1px solid #404040;
        }
        .terbilang-cell, .totals-cell {
            display: table-cell;
            width: 47%;
            vertical-align: top;
        }
        .totals-cell { width: 53%; }
        .terbilang-cell { padding-right: 4mm; line-height: 1.35; }
        .terbilang-cell em, .totals em { font-style: italic; }
        .totals em { font-weight: 400; }
        .totals {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }
        .totals tr { height: 4.568mm; }
        .totals td {
            border-bottom: 0.5px solid #404040;
            padding: 0 0.5mm;
        }
        .totals td:first-child { width: 50%; }
        .totals .currency { width: 8mm; text-align: center; white-space: nowrap; }
        .totals .amount { text-align: right; white-space: nowrap; }
        .totals tr.grand td {
            border-bottom: none;
            font-weight: 700;
        }
        .transfer {
            margin-top: 3.917mm;
            line-height: 12pt;
        }
        .transfer-title { height: 15pt; line-height: 15pt; }
        .transfer-line { height: 12pt; line-height: 12pt; }
        .footer {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-top: 0;
        }
        .footer-left, .footer-spacer, .footer-right {
            display: table-cell;
            vertical-align: top;
        }
        .footer-left { width: 59.5%; padding-top: 8.15mm; }
        .footer-spacer { width: 13%; }
        .footer-right { width: 27.5%; }
        .info-box {
            width: 100%;
            min-height: 31.33mm;
            border: 1px solid #404040;
            padding: 0 1mm;
            line-height: 11.1pt;
            font-size: 8pt;
            white-space: nowrap;
        }
        .info-box strong { color: #404040; font-weight: 400; }
        .signature {
            padding-top: 0;
            text-align: center;
            line-height: 12pt;
        }
        .signature-space { height: 31.33mm; }
        .signature-name {
            display: block;
            height: 11.1pt;
            font-weight: 700;
            color: #000;
            line-height: 11.1pt;
        }
        .signature-company {
            display: block;
            height: 11.1pt;
            line-height: 11.1pt;
        }
        .paid-badge {
            display: inline-block;
            margin-top: 2mm;
            padding: 1mm 3mm;
            border: 1.5px solid #047857;
            color: #047857;
            font-size: 9pt;
            font-weight: 700;
            letter-spacing: 0.08em;
        }
        .preview-toolbar {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            border-bottom: 1px solid #e2e8f0;
            background: rgba(255,255,255,.96);
        }
        .preview-toolbar a {
            display: inline-block;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 10px;
            background: #fff;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }
        @media screen {
            body { background: #eef2f7; }
            .invoice-page { box-shadow: 0 12px 35px rgba(15,23,42,.12); }
        }
        @media print {
            .preview-toolbar { display: none; }
            body { background: #fff; }
            .invoice-page { margin: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    @if (! $printMode)
        <div class="preview-toolbar">
            <a href="{{ route('data-user.invoices', $user->id_user) }}">&larr; Kembali ke Riwayat Invoice</a>
            <a href="{{ route('data-user.invoices.download', [$user->id_user, $invoice->periode]) }}">Download PDF</a>
        </div>
    @endif

    @php
        $formatAmount = fn ($nilai) => (float) $nilai === 0.0
            ? '-'
            : number_format((float) $nilai, 0, ',', '.');
        $urbanLogo = $printMode
            ? 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/urban-access.png')))
            : asset('images/urban-access.png');
        $dipointerLogo = $printMode
            ? 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/dipointer.png')))
            : asset('images/dipointer.png');
    @endphp

    <main class="invoice-page">
        <div class="header">
            <div class="header-cell header-left">
                <img class="urban-logo" src="{{ $urbanLogo }}" alt="Urban Access">
            </div>
            <div class="header-cell header-center">
                <div class="invoice-heading">
                    <strong>INVOICE</strong>
                    <small>TAGIHAN</small>
                    @if ($invoice->is_lunas)
                        <span class="paid-badge">LUNAS</span>
                    @endif
                </div>
            </div>
            <div class="header-cell header-right">
                <img class="dipointer-logo" src="{{ $dipointerLogo }}" alt="Dipointer">
            </div>
        </div>

        <div class="top-grid">
            <div class="top-left">
                <div class="bill-to-label label">Kepada / Bill to :</div>
                <strong>{{ $user->nama_pelanggan }}</strong><br>
                @if ($user->blok)
                    {{ $user->blok }}<br>
                @endif
                {{ $user->alamat_lengkap ?: $user->proyeksi_area ?: '-' }}<br>
                <br>
                Ditujukan/ Attention :<br>
                <br>
                NPWP / ID Tax Number : -
            </div>
            <div class="top-right">
                <div class="label issuer">PT. DISTRIBUTION POINT INTERNATIONAL</div>
                <table class="meta-table">
                    <colgroup>
                        <col style="width: 47%">
                        <col style="width: 1%">
                        <col style="width: 52%">
                    </colgroup>
                    <tbody>
                        <tr>
                            <td class="meta-label">NPWP <em>/ ID Tax Number</em></td>
                            <td class="meta-colon">:</td>
                            <td class="meta-value">81.041.667.7.423.000</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Nomor Tagihan <em>/ Invoice number</em></td>
                            <td class="meta-colon">:</td>
                            <td class="meta-value">{{ $invoice->no_tagihan }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Tanggal Tagihan <em>/ Invoice Date</em></td>
                            <td class="meta-colon">:</td>
                            <td class="meta-value">{{ $invoice->tgl_tagihan?->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Periode Tagihan <em>/ Invoice Period</em></td>
                            <td class="meta-colon">:</td>
                            <td class="meta-value period-value">{{ $invoice->tgl_tagihan?->format('F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">ID Pelanggan <em>/ Customer ID</em></td>
                            <td class="meta-colon">:</td>
                            <td class="meta-value">{{ $user->id_user }}</td>
                        </tr>
                        <tr class="due-date">
                            <td class="meta-label">JATUH TEMPO <em>/ Due Date</em></td>
                            <td class="meta-colon">:</td>
                            <td class="meta-value">{{ $invoice->tgl_jatuh_tempo?->format('d F Y') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <table class="items">
            <colgroup>
                <col style="width: 47%">
                <col style="width: 12%">
                <col style="width: 14%">
                <col style="width: 27%">
            </colgroup>
            <thead>
                <tr>
                    <th>DESKRIPSI</th>
                    <th>KUANTITI</th>
                    <th>HARGA SATUAN</th>
                    <th>TOTAL HARGA</th>
                </tr>
            </thead>
            @php
                $invoiceItems = $invoice->resolvedItems();
                $isSingleUnit = count($invoiceItems) === 1 && (int) ($invoiceItems[0]['kuantiti'] ?? 1) === 1;
                $usedRows = $isSingleUnit ? 2 : (1 + count($invoiceItems));
                $blankRows = max(0, 7 - $usedRows);
            @endphp
            <tbody>
                @if ($isSingleUnit)
                    <tr>
                        <td class="description">
                            <span class="net-period">NET {{ strtoupper($invoice->tgl_tagihan?->format('F Y') ?? $invoice->periode_label) }}</span>
                        </td>
                        <td class="center">1</td>
                        <td><span class="money"><span>Rp</span><span>{{ $formatAmount($invoiceItems[0]['harga_satuan']) }}</span></span></td>
                        <td><span class="money"><span>Rp</span><span>{{ $formatAmount($invoiceItems[0]['total_harga']) }}</span></span></td>
                    </tr>
                    <tr>
                        <td class="description">{{ $invoiceItems[0]['deskripsi_layanan'] ?: ($invoice->deskripsi_layanan ?: $user->nama_layanan_tampil) }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @else
                    <tr>
                        <td class="description">
                            <span class="net-period">NET {{ strtoupper($invoice->tgl_tagihan?->format('F Y') ?? $invoice->periode_label) }}</span>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    @foreach ($invoiceItems as $item)
                        <tr>
                            <td class="description">{{ $item['deskripsi_layanan'] }}</td>
                            <td class="center">{{ $item['kuantiti'] }}</td>
                            <td><span class="money"><span>Rp</span><span>{{ $formatAmount($item['harga_satuan']) }}</span></span></td>
                            <td><span class="money"><span>Rp</span><span>{{ $formatAmount($item['total_harga']) }}</span></span></td>
                        </tr>
                    @endforeach
                @endif
                @for ($i = 0; $i < $blankRows; $i++)
                    <tr><td>&nbsp;</td><td></td><td></td><td></td></tr>
                @endfor
            </tbody>
        </table>

        <div class="summary-grid">
            <div class="terbilang-cell">
                <span class="label">Terbilang :</span><br>
                <em>{{ ucfirst($invoice->terbilang ?: 'nol rupiah') }}</em>
            </div>
            <div class="totals-cell">
                <table class="totals">
                    <tr><td>SUB TOTAL TAGIHAN <em>/ Amount</em></td><td class="currency">Rp</td><td class="amount">{{ $formatAmount($invoice->harga_sat) }}</td></tr>
                    <tr><td>PPN <em>/ VAT</em></td><td class="currency">Rp</td><td class="amount">{{ $formatAmount($invoice->ppn) }}</td></tr>
                    <tr><td>Bea Materai <em>/ Stamp Duty</em></td><td class="currency">Rp</td><td class="amount">{{ $formatAmount(0) }}</td></tr>
                    <tr class="grand"><td>JUMLAH TAGIHAN <em>/ Amount Total</em></td><td class="currency">Rp</td><td class="amount">{{ $formatAmount($invoice->nilai) }}</td></tr>
                </table>
            </div>
        </div>
        <div class="summary-bottom-rule" aria-hidden="true"></div>

        <div class="transfer">
            <div class="transfer-title"><em>Silahkan transfer Total Tagihan ke :</em></div>
            <div class="transfer-line">PT. DISTRIBUTION POINT INTERNATIONAL</div>
            <div class="transfer-line">BCA KCU ASIA AFRIKA</div>
            <div class="transfer-line">Nomor Rekening : 008-820-8881 ( IDR )</div>
        </div>

        <div class="footer">
            <div class="footer-left">
                <div class="info-box">
                    Informasi lainnya :<br>
                    1. Mohon cantumkan Nomor Invoice atau ID Pelanggan dalam slip Pembayaran dan mengirimkan Bukti<br>
                    Pembayaran via email ke finance@dipointer.com atau menghubungi nomor (022) 3050 8080, Faktur<br>
                    Pajak akan kami kirimkan setelah pembayaran dilakukan.<br>
                    2. Apabila memotong PPh Pasal 23, wajib mengirimkan Bukti Potong ke Finance paling lambat<br>
                    tanggal 01 bulan berikutnya.<br>
                    3. Apabila tidak mengirimkan Bukti Potong, maka pembayaran akan dianggap kurang bayar dan<br>
                    akan ditagihkan pada invoice berikutnya.
                </div>
            </div>
            <div class="footer-spacer"></div>
            <div class="footer-right">
                <div class="signature">
                    Signature,
                    <div class="signature-space"></div>
                    <span class="signature-name">FINANCE</span>
                    <span class="signature-company">PT DISTRIBUTION POINT INTERNATIONAL</span>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
