<?php
include 'koneksi.php';

// Batasan variabel untuk mode edit
$id_edit = "";
$nama_edit = "";
$harga_edit = "";
$foto_edit = "";
$deskripsi_edit = "";
$mode_edit = false;

// 1. PROSES TAMBAH & UBAH DATA
if (isset($_POST['simpan'])) {
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga     = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $foto      = mysqli_real_escape_string($koneksi, $_POST['foto']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    if ($_POST['id_produk'] != "") {
        // Jika ID ada, maka jalankan fungsi UPDATE (Ubah)
        $id = $_POST['id_produk'];
        $query = "UPDATE produk SET nama_produk='$nama', harga='$harga', foto='$foto', deskripsi='$deskripsi' WHERE id='$id'";
        mysqli_query($koneksi, $query);
    } else {
        // Jika ID kosong, maka jalankan fungsi CREATE (Tambah Baru)
        $query = "INSERT INTO produk (nama_produk, harga, foto, deskripsi) VALUES ('$nama', '$harga', '$foto', '$deskripsi')";
        mysqli_query($koneksi, $query);
    }
    header("Location: admin.php");
    exit;
}

// 2. PROSES AMBIL DATA UNTUK DIEDIT
if (isset($_GET['aksi']) && $_GET['aksi'] == 'edit') {
    $id = $_GET['id'];
    $mode_edit = true;
    $ambil = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
    $data = mysqli_fetch_assoc($ambil);
    
    if ($data) {
        $id_edit        = $data['id'];
        $nama_edit      = $data['nama_produk'];
        $harga_edit     = $data['harga'];
        $foto_edit      = $data['foto'];
        $deskripsi_edit = $data['deskripsi'];
    }
}

// 3. PROSES HAPUS DATA (DELETE)
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM produk WHERE id='$id'");
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - CRUD Toko Hijab</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Panel Manajemen Katalog Hijab</h1>
    <p>Halaman khusus Admin untuk mengelola stok produk</p>
</header>

<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="index.php" class="btn" style="background-color: #606c38;">← Lihat Website Utama (Katalog)</a>
    </div>

    <div class="flex-container">
        
        <div class="box-info flex-child">
            <h2><?= $mode_edit ? "Ubah Data Hijab" : "Tambah Hijab Baru"; ?></h2>
            <form action="admin.php" method="POST">
                <input type="hidden" name="id_produk" value="<?= $id_edit; ?>">

                <label>Nama Hijab</label>
                <input type="text" name="nama_produk" required value="<?= $nama_edit; ?>" placeholder="Contoh: Pashmina Plisket Premium">

                <label>Harga (Rupiah)</label>
                <input type="number" name="harga" required value="<?= $harga_edit; ?>" placeholder="Contoh: 35000">

                <label>Nama File Foto / Link URL Foto</label>
                <input type="text" name="foto" required value="<?= $foto_edit; ?>" placeholder="Contoh: pashmina.jpg atau link url gambar">

                <label>Deskripsi Produk</label>
                <textarea name="deskripsi" rows="3" required placeholder="Jelaskan bahan dan keunggulan hijab..."><?= $deskripsi_edit; ?></textarea>

                <button type="submit" name="simpan" class="btn" style="width: 100%; background-color: #d4a373;">
                    <?= $mode_edit ? "Update Perubahan" : "Simpan ke Katalog"; ?>
                </button>
                
                <?php if ($mode_edit) { ?>
                    <a href="admin.php" class="btn" style="width: 91%; background-color: #bbb; text-align:center; margin-top:0.5rem;">Batal Edit</a>
                <?php } ?>
            </form>
        </div>

        <div class="box-info flex-child" style="flex: 1.5;">
            <h2>Daftar Katalog Saat Ini</h2>
            <table>
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
                if (mysqli_num_rows($query) == 0) {
                    echo "<tr><td colspan='4' style='text-align:center;'>Belum ada produk di database.</td></tr>";
                }
                while ($row = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td>
                        <img src="<?= $row['foto']; ?>" width="50" height="50" style="object-fit: cover; border-radius: 4px;" onerror="this.src='https://via.placeholder.com/50?text=Hijab'">
                    </td>
                    <td><strong><?= $row['nama_produk']; ?></strong></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="admin.php?aksi=edit&id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="admin.php?aksi=hapus&id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus hijab ini dari katalog?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>

    </div>
</div>

</body>
</html>