<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Permohonan Dana - {{ $periodeLabel }} - Pengajuan #{{ $nomorPengajuan }}</title>
    <style>
        @if (! empty($calibriFonts))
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

        @page {
            size: A5 landscape;
            margin: 7mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #000;
            font-family: Calibri, Arial, Helvetica, sans-serif;
            font-size: 7pt;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 10px 14px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .toolbar a {
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .date-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .date-form label {
            color: #475569;
            font-size: 12px;
            font-weight: 600;
        }

        .date-form input,
        .date-form button {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 6px 8px;
            font: inherit;
        }

        .date-form input {
            background: #fff;
            color: #334155;
            font-size: 12px;
        }

        .date-form button {
            background: #fff;
            color: #334155;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .date-form input:focus-visible,
        .date-form button:focus-visible {
            outline: 2px solid #2563eb;
            outline-offset: 2px;
        }

        .page-header,
        .metadata,
        .items,
        .payment-details,
        .approvals {
            width: 100%;
            border-collapse: collapse;
        }

        .page-header {
            height: 10mm;
        }

        .page-header td {
            vertical-align: middle;
        }

        .document-title {
            text-align: center;
            font-size: 10pt;
            font-weight: 700;
        }

        .logo-cell {
            text-align: right;
        }

        .logo {
            width: 22mm;
            height: 9mm;
            object-fit: contain;
        }

        .metadata {
            margin-bottom: 2mm;
        }

        .metadata td {
            height: 3.3mm;
            padding: 0;
            vertical-align: middle;
        }

        .metadata-label {
            width: 20mm;
            font-weight: 700;
        }

        .metadata-value {
            width: 91mm;
        }

        .items {
            table-layout: fixed;
        }

        .items th,
        .items td {
            border: 0.45pt solid #000;
            padding: 1mm 1.4mm;
            vertical-align: middle;
        }

        .items th {
            height: 6.5mm;
            text-align: center;
            font-weight: 700;
        }

        .items tbody tr.detail-row td {
            height: 5mm;
            padding-top: 0.5mm;
            padding-bottom: 0.5mm;
        }

        .number,
        .unit,
        .quantity {
            text-align: center;
        }

        .amount {
            padding-right: 1.5mm !important;
            padding-left: 1.5mm !important;
        }

        .currency-value {
            width: 100%;
            border-collapse: collapse;
        }

        .currency-value td {
            padding: 0 !important;
            border: 0 !important;
        }

        .money {
            text-align: right;
        }

        .total-row td {
            height: 5mm;
            padding-top: 0.5mm;
            padding-bottom: 0.5mm;
            font-weight: 700;
        }

        .total-label {
            text-align: center;
        }

        .terbilang-row td {
            padding: 1.2mm 1.4mm;
            font-weight: 700;
        }

        .payment-details {
            width: 46%;
            margin-top: 3mm;
            margin-bottom: 2mm;
            table-layout: fixed;
        }

        .payment-details td {
            height: 3.8mm;
            padding: 0.6mm 1mm;
            border: 0.45pt solid #000;
        }

        .payment-title {
            font-weight: 700;
        }

        .payment-label {
            width: 29%;
        }

        .payment-value-centered {
            text-align: center;
        }

        .approval-layout {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .approval-layout > tbody > tr > td {
            padding: 0;
            vertical-align: top;
        }

        .note-column {
            width: 26%;
            padding-right: 4mm !important;
        }

        .note-box {
            height: 30mm;
            border: 0.5pt solid #000;
            padding: 1mm;
        }

        .approvals {
            table-layout: fixed;
        }

        .approvals td {
            height: 27mm;
            padding: 1mm 0.5mm;
            border: 0.45pt solid #000;
            text-align: center;
            vertical-align: top;
            font-weight: 700;
        }

        .approval-title {
            padding-bottom: 0.8mm;
            border-bottom: 0.45pt solid #000;
        }

        .signature-space {
            height: 19mm;
        }

        .signature-line {
            border-top: 0.45pt solid #000;
            padding-top: 0.8mm;
            font-size: 5.5pt;
            font-weight: 400;
            white-space: nowrap;
        }

        @media print {
            .toolbar {
                display: none;
            }
        }
    </style>
</head>
<body>
    @if (! ($printMode ?? false))
        <div class="toolbar">
            <a href="{{ route('pengajuan.documents.show', array_filter(['pengajuanDokumen' => $document, 'minggu' => $minggu, 'riwayat' => $fromHistory ? 1 : null])) }}">&larr; Kembali ke Pengajuan #{{ $nomorPengajuan }}</a>
            <form class="date-form" method="GET" action="{{ route('pengajuan.pdf.preview') }}">
                <input type="hidden" name="dokumen_id" value="{{ $document->id }}">
                @if ($minggu !== null)
                    <input type="hidden" name="minggu" value="{{ $minggu }}">
                @endif
                @if ($fromHistory)
                    <input type="hidden" name="riwayat" value="1">
                @endif
                <label for="tanggal-pengajuan">Tanggal dokumen</label>
                <input id="tanggal-pengajuan" type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" required>
                <button type="submit">Terapkan</button>
            </form>
            <a href="{{ route('pengajuan.pdf.download', array_filter(['dokumen_id' => $document->id, 'minggu' => $minggu, 'riwayat' => $fromHistory ? 1 : null, 'tanggal' => $tanggal->toDateString()])) }}">Unduh PDF</a>
        </div>
    @endif

    @php
        $dipointerLogo = ($printMode ?? false)
            ? 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/dipointer.png')))
            : asset('images/dipointer.png');
        $rupiah = fn ($nilai) => number_format((float) $nilai, 0, ',', '.');
        $minimumRows = max(9, $items->count());
    @endphp

    <table class="page-header">
        <tr>
            <td style="width: 20%;"></td>
            <td style="width: 60%;" class="document-title">PERMOHONAN DANA / PEMINDAHAN DANA</td>
            <td style="width: 20%;" class="logo-cell">
                <img src="{{ $dipointerLogo }}" alt="Dipointer" class="logo">
            </td>
        </tr>
    </table>

    <table class="metadata">
        <tr>
            <td class="metadata-label">Bulan / Tanggal</td>
            <td class="metadata-value">: {{ $periodeLabel }} / {{ \App\Models\DataInvoice::formatTanggal($tanggal) }}</td>
        </tr>
        <tr>
            <td class="metadata-label">No. Pengajuan</td>
            <td class="metadata-value">: {{ $nomorPengajuan }}</td>
        </tr>
        <tr>
            <td class="metadata-label">Nama</td>
            <td class="metadata-value">:</td>
        </tr>
        <tr>
            <td class="metadata-label">Divisi/Dept</td>
            <td class="metadata-value">: Finance, Accounting, Tax Staff</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 55%;">Keterangan</th>
                <th style="width: 12%;">Satuan</th>
                <th style="width: 13%;">Jumlah</th>
                <th style="width: 14%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr class="detail-row">
                    <td class="number">{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_item }}</td>
                    <td class="unit">{{ $item->satuan }}</td>
                    <td class="quantity">{{ $item->jumlah }}</td>
                    <td class="amount">
                        <table class="currency-value">
                            <tr>
                                <td>Rp</td>
                                <td class="money">{{ $rupiah($item->nominal) }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            @endforeach

            @for ($row = $items->count(); $row < $minimumRows; $row++)
                <tr class="detail-row">
                    <td class="number">{{ $row + 1 }}</td>
                    <td></td>
                    <td class="unit"></td>
                    <td class="quantity"></td>
                    <td class="amount"></td>
                </tr>
            @endfor

            <tr class="total-row">
                <td colspan="4" class="total-label">Total</td>
                <td class="amount">
                    <table class="currency-value">
                        <tr>
                            <td>Rp</td>
                            <td class="money">{{ $rupiah($totalNominal) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr class="terbilang-row">
                <td colspan="5">Terbilang: {{ ucfirst($terbilang) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="payment-details">
        <tr>
            <td colspan="2" class="payment-title">Pembayaran secara (TUNAI/TRANSFER)</td>
        </tr>
        <tr>
            <td class="payment-label">Dari rekening</td>
            <td class="payment-value-centered">BCA BISINIS</td>
        </tr>
        <tr>
            <td class="payment-label">Atas nama</td>
            <td class="payment-value-centered">PT.DISTRIBUTION POINT INTERNATIONAL</td>
        </tr>
        <tr>
            <td class="payment-label">Nama Bank</td>
            <td class="payment-value-centered">Mandiri Dalang</td>
        </tr>
        <tr>
            <td class="payment-label">No. Rek</td>
            <td class="payment-value-centered">130-00-909-908-08</td>
        </tr>
    </table>

    <table class="approval-layout">
        <tr>
            <td class="note-column">
                <div class="note-box"><strong>Note:</strong></div>
            </td>
            <td>
                <table class="approvals">
                    <tr>
                        <td>
                            <div class="approval-title">Dibuat Oleh,</div>
                            <div class="signature-space"></div>
                            <div class="signature-line">({{ str_repeat('.', 60) }})</div>
                        </td>
                        <td>
                            <div class="approval-title">Diajukan Oleh,</div>
                            <div class="signature-space"></div>
                            <div class="signature-line">({{ str_repeat('.', 60) }})</div>
                        </td>
                        <td>
                            <div class="approval-title">Diperiksa Oleh,</div>
                            <div class="signature-space"></div>
                            <div class="signature-line">({{ str_repeat('.', 60) }})</div>
                        </td>
                        <td>
                            <div class="approval-title">Disetujui Oleh,</div>
                            <div class="signature-space"></div>
                            <div class="signature-line">({{ str_repeat('.', 60) }})</div>
                        </td>
                        <td>
                            <div class="approval-title">Diketahui Oleh,</div>
                            <div class="signature-space"></div>
                            <div class="signature-line">({{ str_repeat('.', 60) }})</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
