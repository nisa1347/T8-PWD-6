<?php
require_once 'database.php';
require_once 'buku.php';

$database = new Database();
$db = $database->getConnection();
$buku = new Buku($db);

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'create':
        $buku->judul = $_POST['judul'];
        $buku->penulis = $_POST['penulis'];
        $buku->tahun_terbit = $_POST['tahun_terbit'];
        
        if($buku->create()) {
            header("Location: index.php?status=success");
        } else {
            header("Location: tambah.php?status=error");
        }
        break;
        
    case 'update':
        $buku->id = $_POST['id'];
        $buku->judul = $_POST['judul'];
        $buku->penulis = $_POST['penulis'];
        $buku->tahun_terbit = $_POST['tahun_terbit'];
        
        if($buku->update()) {
            header("Location: index.php?status=updated");
        } else {
            header("Location: ubah.php?id=" . $buku->id . "&status=error");
        }
        break;
        
    case 'delete':
        $buku->id = $_GET['id'];
        
        if($buku->delete()) {
            header("Location: index.php?status=deleted");
        } else {
            header("Location: index.php?status=error");
        }
        break;
        
    default:
        header("Location: index.php");
}
?>