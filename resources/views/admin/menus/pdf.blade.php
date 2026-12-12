
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Menu Soto Tangkar 369</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 25px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #b22222;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #b22222;
            font-size: 23px;
            margin: 0 0 5px;
        }

        .header p {
            margin: 3px 0;
            font-size: 11px;
        }

        .report-title {
            text-align: center;
            margin-bottom: 20px;
        }

        .report-title h2 {
            font-size: 17px;
            margin-bottom: 5px;
        }

        .report-title p {
            font-size: 11px;
            color: #666;
        }

        .info {
            margin-bottom: 12px;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #b22222;
            color: white;
            padding: 10px 6px;
            border: 1px solid #999;
            text-align: center;
        }

        td {
            padding: 8px 6px;
            border: 1px solid #999;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: #f9f1e7;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }

        .signature {
            margin-top: 60px;
            font-weight: bold;
        }

        .print-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background: #b22222;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>SOTO TANGKAR 369</h1>
        <p>Company Profile dan Data Menu</p>
        <p>Laporan Data Menu Restoran</p>
    </div>

    <div class="report-title">
        <h2>LAPORAN DATA MENU</h2>
        <p>Daftar menu Soto Tangkar 369</p>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong>
        {{ date('d-m-Y H:i') }}
        <br>
        <strong>Total Menu:</strong>
        {{ $menus->count() }} menu
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Menu</th>
                <th width="15%">Kategori</th>
                <th width="30%">Deskripsi</th>
                <th width="15%">Harga</th>
                <th width="15%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td>{{ $menu->name }}</td>

                    <td>{{ $menu->category }}</td>

                    <td>{{ $menu->description }}</td>

                    <td>
                        Rp{{ number_format((float) $menu->price, 0, ',', '.') }}
                    </td>

                    <td class="center">
                        {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data menu.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada {{ date('d F Y') }}</p>

        <div class="signature">
            <p>Admin Soto Tangkar 369</p>
        </div>
    </div>

</body>
</html>
