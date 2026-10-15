
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Layanan Baru</title>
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
            <h1>Tambah Layanan Baru</h1>
            <a href="pengaturan.php" class="btn btn-edit">Kembali</a>
        </div>

        <div class="kotak">
            
            <form action="">
                
                <div class="grup-isian">
                    <label>ID Layanan</label>
                    <input type="text">
                </div>

                <div class="grup-isian">
                    <label>Kategori Paket</label>
                    <select>
                        <option>Paket Kiloan</option>
                        <option>Paket Satuan</option>
                    </select>
                </div>

                <div class="grup-isian">
                    <label>Nama Layanan</label>
                    <input type="text">
                </div>

                <div class="grup-isian">
                    <label>Harga Reguler (Rp)</label>
                    <input type="number">
                </div>

                <div class="grup-isian">
                    <label>Harga Express (Rp)</label>
                    <input type="number">
                </div>

                <div class="grup-tombol">
                    <button type="button" class="btn btn-tambah">Simpan Layanan</button>
                </div>

            </form>
        </div>
    </div> 
</body>
</html>