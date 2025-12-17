<?php
require_once 'database.php';
require_once 'buku.php';

$database = new Database();
$db = $database->getConnection();
$buku = new Buku($db);

$buku->id = isset($_GET['id']) ? $_GET['id'] : die('ID tidak ditemukan');
$buku->readOne();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Buku</title>
    <style>
        body { font-family: Arial; margin: 50px; }
        .container { max-width: 500px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { 
            padding: 10px 20px; 
            background: #4CAF50; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer;
        }
        .btn-cancel { 
            background: #f44336; 
            text-decoration: none; 
            padding: 10px 20px;
            border-radius: 5px;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Ubah Data Buku</h1>
        
        <form action="proses.php?action=update" method="POST">
            <input type="hidden" name="id" value="<?php echo $buku->id; ?>">
            
            <div class="form-group">
                <label>Judul Buku:</label>
                <input type="text" name="judul" value="<?php echo $buku->judul; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Penulis:</label>
                <input type="text" name="penulis" value="<?php echo $buku->penulis; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Tahun Terbit:</label>
                <input type="number" name="tahun_terbit" value="<?php echo $buku->tahun_terbit; ?>" required>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn">Update</button>
                <a href="index.php" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>