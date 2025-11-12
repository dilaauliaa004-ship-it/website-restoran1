<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // --- Bagian Kodingan Upload Foto Dimulai ---
    $foto = $_FILES['foto'];
    $nama_file = $foto['name'];
    $tmp_file = $foto['tmp_name'];
    $ukuran_file = $foto['size'];
    $error = $foto['error'];

    // Menentukan lokasi folder penyimpanan
    $folder_tujuan = 'uploads/';
    
    // Memberi nama file unik untuk menghindari konflik
    $ekstensi_file = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_file_baru = uniqid() . '.' . $ekstensi_file;

    // Cek apakah file berhasil di-upload
    if ($error === 0) {
        // Pindahkan file dari lokasi sementara ke lokasi tujuan
        if (move_uploaded_file($tmp_file, $folder_tujuan . $nama_file_baru)) {
            // Jika berhasil dipindahkan, nama file unik akan disimpan ke database
            $nama_foto_db = $nama_file_baru;
        } else {
            // Jika gagal, set nama_foto_db menjadi NULL/kosong
            $nama_foto_db = ''; 
            // Pesan error ini muncul jika folder 'uploads/' tidak ditemukan atau tidak memiliki izin tulis.
            echo "Gagal mengupload foto."; 
        }
    } else {
        // Jika tidak ada file di-upload atau ada error
        $nama_foto_db = '';
    }
    // --- Bagian Kodingan Upload Foto Selesai ---

    // Memperbarui query INSERT untuk menyertakan kolom foto
    $query = "INSERT INTO menu (nama_menu, kategori, harga, stok, foto) VALUES ('$nama','$kategori','$harga','$stok','$nama_foto_db')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit(); // Penting untuk menghentikan eksekusi setelah header redirect
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Menu</title>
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
        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        button:hover {
            background: #218838;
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
        <h2>➕ Tambah Menu Baru</h2>
        <form method="POST" enctype="multipart/form-data">
            <div>
                <label for="nama_menu">Nama Menu:</label>
                <input type="text" id="nama_menu" name="nama_menu" required>
            </div>
            
            <div>
                <label for="kategori">Kategori:</label>
                <select id="kategori" name="kategori">
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>
            
            <div>
                <label for="harga">Harga (Rp):</label>
                <input type="number" id="harga" name="harga" required>
            </div>
            
            <div>
                <label for="stok">Stok:</label>
                <input type="number" id="stok" name="stok" required>
            </div>
            
            <div>
                <label for="foto">Foto Menu:</label>
                <input type="file" id="foto" name="foto">
            </div>
            
            <button type="submit" name="simpan">Simpan Menu</button>
        </form>
        <a class="kembali" href="index.php">← Kembali ke Daftar Menu</a>
    </div>
</body>
</html>