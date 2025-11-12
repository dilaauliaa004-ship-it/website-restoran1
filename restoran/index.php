<?php
include 'koneksi.php';
// Mengambil semua kolom, termasuk 'foto'
$result = mysqli_query($conn, "SELECT * FROM menu");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Menu Restoran</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        
        body { 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            padding: 30px 0; 
            background: #f0f2f5; 
            color: #333;
        }
        .container {
            width: 95%;
            max-width: 1200px;
            margin: 0 auto;
        }
        h2 { 
            text-align: center; 
            color: #1a1a1a; 
            font-weight: 700; 
            margin-bottom: 30px;
        }
        /* Style untuk tombol Tambah Menu */
        .header-actions {
            display: flex;
            justify-content: flex-end; /* Posisikan tombol ke kanan */
            margin-bottom: 20px;
        }
        .tambah { 
            text-decoration: none; 
            background: #28a745; 
            color: white; 
            padding: 10px 20px; 
            border-radius: 6px; 
            font-weight: 600; 
            transition: background 0.3s;
        }
        .tambah:hover {
            background: #218838;
        }

        /* Style Tabel yang Elegan */
        table { 
            border-collapse: collapse; 
            width: 100%; 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Efek Bayangan */
            border-radius: 8px;
            overflow: hidden; /* Penting agar border-radius berfungsi pada header */
            background: white;
        }
        th, td { 
            border: none; /* Hilangkan border internal */
            padding: 15px 12px; 
            text-align: left; /* Teks rata kiri, kecuali foto dan aksi */
        }
        th { 
            background: #007bff; /* Header berwarna biru */
            color: #ffffff; 
            font-weight: 600;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f7f7f7; /* Warna latar belakang untuk baris genap */
        }
        tr:hover {
            background-color: #e9ecef; /* Hover effect */
        }
        
        /* Style untuk Kolom Aksi */
        td:nth-last-child(2), td:nth-last-child(1) {
            text-align: center;
        }

        /* Style Foto */
        .foto-menu { 
            width: 70px; 
            height: 70px; 
            object-fit: cover; /* Memastikan gambar terpotong rapi */
            border-radius: 4px; 
            border: 1px solid #ddd;
        }
        
        /* Style Tombol Aksi */
        .aksi a {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.9em;
            margin: 0 3px;
            transition: background 0.3s;
        }
        .aksi a:first-child {
            background-color: #ffc107;
            color: #1a1a1a;
        }
        .aksi a:last-child {
            background-color: #dc3545;
            color: white;
        }
        .aksi a:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📋 Daftar Menu Restoran</h2>
        
        <div class="header-actions">
            <a class="tambah" href="tambah.php">➕ Tambah Menu</a>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th style="text-align: center;">Foto</th> 
                <th style="text-align: center;">Aksi</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id_menu']; ?></td>
                <td><?= $row['nama_menu']; ?></td>
                <td><?= $row['kategori']; ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= $row['stok']; ?></td>
                <td>
                    <?php if (!empty($row['foto'])) { ?>
                        <img src="uploads/<?= $row['foto']; ?>" alt="<?= $row['nama_menu']; ?>" class="foto-menu">
                    <?php } else { ?>
                        <span style="color: #6c757d;">Tidak Ada</span>
                    <?php } ?>
                </td>
                <td class="aksi">
                    <a href="edit.php?id=<?= $row['id_menu']; ?>">✏️ Edit</a> 
                    <a href="hapus.php?id=<?= $row['id_menu']; ?>" onclick="return confirm('Yakin ingin menghapus menu ini?')">🗑️ Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>