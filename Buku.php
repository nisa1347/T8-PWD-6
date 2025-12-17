<?php
class Buku {
    private $conn;
    private $table_name = "buku";
    
    public $id;
    public $judul;
    public $penulis;
    public $tahun_terbit;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // READ - Ambil semua data
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY tahun_terbit DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    // CREATE - Tambah data
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (judul, penulis, tahun_terbit) 
                  VALUES (:judul, :penulis, :tahun_terbit)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":judul", $this->judul);
        $stmt->bindParam(":penulis", $this->penulis);
        $stmt->bindParam(":tahun_terbit", $this->tahun_terbit);
        
        return $stmt->execute();
    }
    
    // UPDATE - Ubah data
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET judul = :judul, penulis = :penulis, tahun_terbit = :tahun_terbit 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":judul", $this->judul);
        $stmt->bindParam(":penulis", $this->penulis);
        $stmt->bindParam(":tahun_terbit", $this->tahun_terbit);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }
    
    // DELETE - Hapus data
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }
    
    // Ambil data berdasarkan ID
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->judul = $row['judul'];
            $this->penulis = $row['penulis'];
            $this->tahun_terbit = $row['tahun_terbit'];
        }
    }
}
?>