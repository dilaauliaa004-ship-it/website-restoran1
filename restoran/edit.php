<?php
include 'koneksi.php';

// Cek apakah ID menu ada di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// 1. Ambil data menu yang akan diedit
$result = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu=$id");
if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}
$data = mysqli_fetch_assoc($result);

// 2. Logika Update data saat form disubmit
if (isset($_POST['update'])) {
    $nama = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $foto_lama = $_POST['foto_lama']; 

    // --- Bagian Kodingan Upload Foto Dimulai ---
    $foto_baru = $_FILES['foto'];
    $nama_file_baru = $foto_baru['name'];
    $tmp_file = $foto_baru['tmp_name'];
    
    $nama_foto_db = $foto_lama; // Default, gunakan foto lama

    // Cek apakah ada foto baru yang diupload
    if (!empty($nama_file_baru)) {
        
        $ekstensi_file = pathinfo($nama_file_baru, PATHINFO_EXTENSION);
        $nama_file_unik = uniqid() . '.' . $ekstensi_file;
        $folder_tujuan = 'uploads/';
        
        // Pindahkan file baru
        if (move_uploaded_file($tmp_file, $folder_tujuan . $nama_file_unik)) {
            $nama_foto_db = $nama_file_unik;
            
            // Hapus foto lama jika ada dan bukan kosong/null
            if (!empty($foto_lama) && file_exists($folder_tujuan . $foto_lama)) {
                unlink($folder_tujuan . $foto_lama);
            }
        } else {
            echo "Gagal mengupload foto baru.";
        }
    }
    // --- Bagian Kodingan Upload Foto Selesai ---

    // 3. Update data di database
    $query = "UPDATE menu SET 
                nama_menu='$nama', 
                kategori='$kategori', 
                harga='$harga', 
                stok='$stok', 
                foto='$nama_foto_db' 
              WHERE id_menu=$id";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        body { 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            padding: 50px 0; 
            background: #f0f2f5; 
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
        }
        h2 { 
            text-align: center; 
            color: #1a1a1a; 
            margin-bottom: 25px; 
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        form div {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
        }
        input[type="text"], input[type="number"], select { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, input[type="number"]:focus, select:focus {
            border-color: #007bff;
            outline: none;
        }
        .foto-preview {
            display: block;
            margin-top: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        button:hover {
            background: #0056b3;
        }
        .kembali {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>✏️ Edit Menu: <?= $data['nama_menu']; ?></h2>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_menu" value="<?= $data['id_menu']; ?>">
            <input type="hidden" name="foto_lama" value="<?= $data['foto']; ?>">
            
            <div>
                <label for="nama_menu">Nama Menu:</label>
                <input type="text" id="nama_menu" name="nama_menu" value="<?= $data['nama_menu']; ?>" required>
            </div>
            
            <div>
                <label for="kategori">Kategori:</label>
                <select id="kategori" name="kategori">
                    <option value="Makanan" <?= ($data['kategori'] == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                    <option value="Minuman" <?= ($data['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                </select>
            </div>
            
            <div>
                <label for="harga">Harga (Rp):</label>
                <input type="number" id="harga" name="harga" value="<?= $data['harga']; ?>" required>
            </div>
            
            <div>
                <label for="stok">Stok:</label>
                <input type="number" id="stok" name="stok" value="<?= $data['stok']; ?>" required>
            </div>
            
            <div>
                <label>Foto Saat Ini:</label>
                <?php if (!empty($data['foto'])): ?>
                    <img src="uploads/<?= $data['foto']; ?>" width="100" class="foto-preview">
                <?php else: ?>
                    <span style="color: #6c757d;">Tidak Ada Foto</span>
                <?php endif; ?>
                
                <label for="foto" style="margin-top: 15px;">Pilih Foto Baru (Kosongkan jika tidak ganti):</label>
                <input type="file" id="foto" name="foto">
            </div>
            
            <button type="submit" name="update">Update Menu</button>
        </form>
        <a class="kembali" href="index.php">← Kembali ke Daftar Menu</a>
    </div>
</body>
</html>