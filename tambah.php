<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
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
        <h1>Tambah Buku Baru</h1>
        
        <form action="proses.php?action=create" method="POST">
            <div class="form-group">
                <label>Judul Buku:</label>
                <input type="text" name="judul" required>
            </div>
            
            <div class="form-group">
                <label>Penulis:</label>
                <input type="text" name="penulis" required>
            </div>
            
            <div class="form-group">
                <label>Tahun Terbit:</label>
                <input type="number" name="tahun_terbit" required>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn">Simpan</button>
                <a href="index.php" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>