<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Harga - Laundry Asrama</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: #000000;
        }
        .navbar {
            background-color: #222222;
            color: #ffffff;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            gap: 30px;
        }
        .navbar .brand {
            font-weight: bold;
            font-size: 18px;
            letter-spacing: 0.5px;
        }
        .navbar a {
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        
        /* Konten Utama */
        .content {
            padding: 30px 40px;
        }
        h2 {
            font-size: 22px;
            margin-bottom: 25px;
            font-weight: bold;
        }
        h3 {
            font-size: 16px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .section-box {
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 30px;
            background: #ffffff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }
        th {
            background-color: #f8fafc;
            color: #000000;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Navbar Atas -->
    <div class="navbar">
        <div class="brand">LAUNDRY ASRAMA</div>
        <a href="#">Katalog Harga</a>
        <a href="#">Pengaturan</a>
    </div>

    <div class="content">
        <h2>Daftar Harga Layanan</h2>

        <div class="section-box">
            <h3>Paket Kiloan</h3>
            <table>
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Tarif Reguler</th>
                        <th>Tarif Express (1 Hari)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paketKiloan as $item)
                    <tr>
                        <td>{{ $item['nama'] }}</td>
                        <td>Rp {{ number_format($item['reguler'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item['express'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="section-box">
            <h3>Paket Satuan</h3>
            <table>
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Tarif Reguler</th>
                        <th>Tarif Express (1 Hari)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paketSatuan as $item)
                    <tr>
                        <td>{{ $item['nama'] }}</td>
                        <td>Rp {{ number_format($item['reguler'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item['express'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>