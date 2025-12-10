<?php
require_once 'config/database.php';

class Pelanggan {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function tampilkanSemuaPelanggan() {
        $sql = "SELECT * FROM pelanggan";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
public function tambahPelanggan($nama, $alamat, $no_hp)
    {
        $stmt = $this->conn->prepare("INSERT INTO pelanggan (nama, alamat, no_hp) VALUES (?, ?, ?)");
        $stmt->bind_param("sss",$nama, $alamat, $no_hp);
        $stmt->execute();
    }

    public function getPelangganById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM pelanggan WHERE id_pelanggan = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function updatePelanggan($id, $nama, $alamat, $no_hp)
    {
        $stmt = $this->conn->prepare("UPDATE pelanggan SET nama=?, alamat=?, no_hp=? WHERE id_pelanggan=?");
        $stmt->bind_param("sssi", $nama, $alamat, $no_hp, $id);
        $stmt->execute();
    }

    public function hapusPelanggan($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM pelanggan WHERE id_pelanggan = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
?>
