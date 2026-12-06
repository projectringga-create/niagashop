<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <title>Laporan Penjualan NiagaShop</title>

    <style>
        @page {
            margin: 26px 30px;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10px;
            line-height: 1.5;
            color: #222222;
        }

        h1, h2, h3, p {
            margin: 0;
        }

        .header {
            text-align: center;
            padding-bottom: 14px;
            border-bottom: 2px solid #333333;
            margin-bottom: 16px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
        }

        .report-title {
            margin-top: 5px;
            font-size: 15px;
            font-weight: bold;
        }

        .period {
            margin-top: 5px;
            color: #555555;
        }

        .metadata {
            width: 100%;
            margin-bottom: 18px;
            table-layout: fixed;
        }

        .metadata td {
            padding: 3px 0;
            vertical-align: top;
            word-wrap: break-word;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            margin-top: 16px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .summary td {
            border: 1px solid #cccccc;
            padding: 7px 10px;
        }

        .summary-label {
            background-color: #f3f4f6;
            width: 28%;
        }

        .transactions {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 9px;
        }

        .transactions th {
            background-color: #eeeeee;
            border: 1px solid #bbbbbb;
            padding: 7px 5px;
            text-align: left;
            vertical-align: middle;
        }

        .transactions td {
            border: 1px solid #cccccc;
            padding: 7px 5px;
            vertical-align: top;
            word-wrap: break-word;
        }

        .transactions tbody tr:nth-child(even) {
            background-color: #fafafa;
        }

        .transactions thead {
            display: table-header-group;
        }

        .transactions tr {
            page-break-inside: avoid;
        }

        .total-row {
            background-color: #eeeeee !important;
            font-weight: bold;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .note {
            margin-top: 14px;
            font-size: 9px;
            color: #555555;
        }

        .note p {
            margin-bottom: 5px;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #cccccc;
            text-align: center;
            font-size: 9px;
            color: #666666;
        }
    </style>

</head>

<body>

    <div class="header">

        <h1 class="brand">
            NiagaShop
        </h1>

        <h2 class="report-title">
            LAPORAN PENJUALAN
        </h2>

        <p class="period">
            Periode
            {{ \Illuminate\Support\Carbon::parse($start_date)->format('d/m/Y') }}
            sampai
            {{ \Illuminate\Support\Carbon::parse($end_date)->format('d/m/Y') }}
        </p>

    </div>

    <table class="metadata">

        <tr>

            <td width="16%">
                Dicetak oleh
            </td>

            <td width="34%">
                : {{ $printedBy }}
            </td>

            <td width="16%">
                Waktu cetak
            </td>

            <td width="34%">
                : {{ $printedAt }} WIB
            </td>

        </tr>

        <tr>

            <td>
                Sumber data
            </td>

            <td>
                : Transaksi NiagaShop
            </td>

            <td>
                Jenis laporan
            </td>

            <td>
                : Penjualan
            </td>

        </tr>

    </table>

    <h3 class="section-title">
        Ringkasan Penjualan
    </h3>

    <table class="summary">

        <tr>

            <td class="summary-label">
                Jumlah Transaksi
            </td>

            <td>
                {{ number_format($summary['transaction_count'], 0, ',', '.') }}
                transaksi
            </td>

            <td class="summary-label">
                Total Barang Terjual
            </td>

            <td>
                {{ number_format($summary['total_quantity'], 0, ',', '.') }}
                unit
            </td>

        </tr>

        <tr>

            <td class="summary-label">
                Total Penjualan
            </td>

            <td>
                {{ $money($summary['total_revenue']) }}
            </td>

            <td class="summary-label">
                Estimasi Modal
            </td>

            <td>
                {{ $money($summary['estimated_cost']) }}
            </td>

        </tr>

        <tr>

            <td class="summary-label">
                Estimasi Laba Kotor
            </td>

            <td colspan="3">

                <strong>
                    {{ $money($summary['estimated_profit']) }}
                </strong>

            </td>

        </tr>

    </table>

    <h3 class="section-title">
        Rincian Transaksi Penjualan
    </h3>

    <table class="transactions">

        <thead>

            <tr>

                <th width="4%" class="text-center">
                    No.
                </th>

                <th width="23%">
                    Nomor Penjualan
                </th>

                <th width="10%">
                    Tanggal
                </th>

                <th width="14%">
                    Pembeli
                </th>

                <th width="14%">
                    Petugas
                </th>

                <th width="7%" class="text-right">
                    Jumlah
                </th>

                <th width="13%">
                    Pembayaran
                </th>

                <th width="15%" class="text-right">
                    Total
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse ($sales as $sale)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $sale->sale_number }}
                    </td>

                    <td>
                        {{ $sale->sale_date->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $sale->customer_name }}
                    </td>

                    <td>
                        {{ $sale->operator_name }}
                    </td>

                    <td class="text-right">
                        {{ number_format($sale->total_quantity ?? 0, 0, ',', '.') }}
                    </td>

                    <td>
                        @include('reports.sales.partials.payment-status')
                    </td>

                    <td class="text-right">
                        {{ $money($sale->total_amount) }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="text-center">
                        Tidak ada transaksi pada periode terpilih.
                    </td>

                </tr>

            @endforelse

            <tr class="total-row">

                <td colspan="7">
                    Total Penjualan
                </td>

                <td class="text-right">
                    {{ $money($summary['total_revenue']) }}
                </td>

            </tr>

        </tbody>

    </table>

    <div class="note">

        <p>
            <strong>Catatan:</strong>
            Estimasi modal dan laba kotor menggunakan snapshot harga beli
            pada detail transaksi. Nilai tersebut tidak mencerminkan laba
            bersih atau HPP berdasarkan metode akuntansi persediaan.
        </p>

        <p>
            Total penjualan mencakup seluruh transaksi dalam periode terpilih,
            termasuk transaksi yang pembayarannya belum tercatat.
        </p>

    </div>

    <div class="footer">
        Dokumen dihasilkan secara otomatis oleh sistem NiagaShop.
    </div>

</body>
</html>
