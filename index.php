<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Buku</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { 
            padding: 10px 15px; 
            background: #4CAF50; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            border: none;
            cursor: pointer;
        }
        .btn-danger { background: #f44336; }
        .btn-warning { background: #ff9800; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .actions { display: flex; gap: 10px; }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4);
        }
        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 300px;
            text-align: center;
            border-radius: 10px;
        }
        .modal-buttons { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Data Buku Perpustakaan</h1>
            <a href="tambah.php" class="btn">+ Tambah Buku</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tahun Terbit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require_once 'database.php';
                require_once 'buku.php';
                
                $database = new Database();
                $db = $database->getConnection();
                $buku = new Buku($db);
                
                $stmt = $buku->read();
                $no = 1;
                
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . $no . "</td>";
                    echo "<td>" . $row['judul'] . "</td>";
                    echo "<td>" . $row['penulis'] . "</td>";
                    echo "<td>" . $row['tahun_terbit'] . "</td>";
                    echo "<td class='actions'>";
                    echo "<a href='ubah.php?id=" . $row['id'] . "' class='btn btn-warning'>Ubah</a>";
                    echo "<button onclick='konfirmasiHapus(" . $row['id'] . ")' class='btn btn-danger'>Hapus</button>";
                    echo "</td>";
                    echo "</tr>";
                    $no++;
                }
                ?>
            </tbody>
        </table>
        
        <!-- Modal Konfirmasi Hapus -->
        <div id="modalHapus" class="modal">
            <div class="modal-content">
                <h3>Konfirmasi Hapus</h3>
                <p>Apakah Anda yakin ingin menghapus data ini?</p>
                <div class="modal-buttons">
                    <button onclick="hapusData()" class="btn btn-danger">Ya, Hapus</button>
                    <button onclick="tutupModal()" class="btn">Batal</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let idHapus = 0;
        
        function konfirmasiHapus(id) {
            idHapus = id;
            document.getElementById('modalHapus').style.display = 'block';
        }
        
        function tutupModal() {
            document.getElementById('modalHapus').style.display = 'none';
        }
        
        function hapusData() {
            window.location.href = 'proses.php?action=delete&id=' + idHapus;
        }
        
        // Tutup modal jika klik di luar
        window.onclick = function(event) {
            var modal = document.getElementById('modalHapus');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>