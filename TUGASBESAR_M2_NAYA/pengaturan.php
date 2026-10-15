<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Layanan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <a href="#" class="navbar-brand">ADMIN LAUNDRY</a>
        <div class="nav-menu">
            <a href="katalog.php">Katalog Harga</a>
            <a href="pengaturan.php" class="aktif">Pengaturan</a>
        </div>
    </nav>

    <div class="wadah-konten">
        <div class="header-konten">
            <h1>Kelola Data Layanan</h1>
            <a href="tambah.php" class="btn btn-tambah">+ Tambah Layanan</a>
        </div>

        <div class="baris-kotak">
            <!-- KILOAN -->
            <div class="kotak">
                <h3>Paket Kiloan (KAT-01)</h3>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Layanan</th>
                        <th>Reguler</th>
                        <th>Express</th>
                        <th>Aksi</th>
                    </tr>
                    <tr>
                        <td>LAY-01</td>
                        <td>Setrika Saja</td>
                        <td>Rp 5.000</td>
                        <td>Rp 8.000</td>
                        <td>
                            <button class="btn btn-edit">Edit</button>
                            <button class="btn btn-hapus">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>LAY-02</td>
                        <td>Cuci Saja</td>
                        <td>Rp 5.000</td>
                        <td>Rp 8.000</td>
                        <td>
                            <button class="btn btn-edit">Edit</button>
                            <button class="btn btn-hapus">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>LAY-03</td>
                        <td>Cuci + Setrika</td>
                        <td>Rp 6.000</td>
                        <td>Rp 9.000</td>
                        <td>
                            <button class="btn btn-edit">Edit</button>
                            <button class="btn btn-hapus">Hapus</button>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- SATUAN -->
            <div class="kotak">
                <h3>Paket Satuan (KAT-02)</h3>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Layanan</th>
                        <th>Reguler</th>
                        <th>Express</th>
                        <th>Aksi</th>
                    </tr>
                    <tr>
                        <td>LAY-04</td>
                        <td>Bantal / Guling</td>
                        <td>Rp 15.000</td>
                        <td>Rp 18.000</td>
                        <td>
                            <button class="btn btn-edit">Edit</button>
                            <button class="btn btn-hapus">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>LAY-05</td>
                        <td>Bed Cover</td>
                        <td>Rp 20.000</td>
                        <td>Rp 23.000</td>
                        <td>
                            <button class="btn btn-edit">Edit</button>
                            <button class="btn btn-hapus">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>LAY-06</td>
                        <td>Sepatu</td>
                        <td>Rp 30.000</td>
                        <td>Rp 33.000</td>
                        <td>
                            <button class="btn btn-edit">Edit</button>
                            <button class="btn btn-hapus">Hapus</button>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div> 
</body>
</html>