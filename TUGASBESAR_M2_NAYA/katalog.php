<?php
include 'koneksi.php';
$nama_laundry = "LAUNDRY ASRAMA";
$query_kiloan = mysqli_query($conn, "SELECT * FROM layanan WHERE kategori = 'Kiloan'");
$query_satuan = mysqli_query($conn, "SELECT * FROM layanan WHERE kategori = 'Satuan'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Harga Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <a href="#" class="navbar-brand"><?php echo $nama_laundry; ?></a>
        <div class="nav-menu">
            <a href="katalog.php" class="aktif">Katalog Harga</a>
            <a href="pengaturan.php">Pengaturan</a>
        </div>
    </nav>

    <div class="wadah-konten">
        <div class="header-konten">
            <h1>Daftar Harga Layanan</h1>
        </div>

        <div class="baris-kotak">
            <!-- PAKET KILOAN -->
            <div class="kotak">
                <h3>Paket Kiloan</h3>
                <table>
                    <tr>
                        <th>Layanan</th>
                        <th>Tarif Reguler</th>
                        <th>Tarif Express (1 Hari)</th>
                    </tr>
                    
                    <?php 
                    // Looping baris tabel otomatis buat Paket Kiloan
                    foreach ($paket_kiloan as $item) { 
                    ?>
                        <tr>
                            <td><?php echo $item['layanan']; ?></td>
                            <td>Rp <?php echo number_format($item['reguler'], 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($item['express'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php 
                    } 
                    ?>

                </table>
            </div>

            <!-- PAKET SATUAN -->
            <div class="kotak">
                <h3>Paket Satuan</h3>
                <table>
                    <tr>
                        <th>Layanan</th>
                        <th>Tarif Reguler</th>
                        <th>Tarif Express (1 Hari)</th>
                    </tr>

                    <?php 
                    foreach ($paket_satuan as $item) { 
                    ?>
                        <tr>
                            <td><?php echo $item['layanan']; ?></td>
                            <td>Rp <?php echo number_format($item['reguler'], 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($item['express'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php 
                    } 
                    ?>

                </table>
            </div>
        </div>
    </div> 
</body>
</html>
