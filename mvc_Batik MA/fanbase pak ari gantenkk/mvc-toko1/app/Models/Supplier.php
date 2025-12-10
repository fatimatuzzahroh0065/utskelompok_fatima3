<?php
require_once 'config/database.php';

class Supplier {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function tampilkanSemuaSupplier() {
        $sql = "SELECT * FROM supplier";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
public function tambahSupplier($nama, $alamat, $no_hp)
    {
        $stmt = $this->conn->prepare("INSERT INTO supplier (nama, alamat, no_hp) VALUES (?, ?, ?)");
        $stmt->bind_param("sss",$nama, $alamat, $no_hp);
        $stmt->execute();
    }

    public function getSupplierById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM supplier WHERE id_supplier = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function updateSupplier($id, $nama, $alamat, $no_hp)
    {
        $stmt = $this->conn->prepare("UPDATE supplier SET nama=?, alamat=?, no_hp=? WHERE id_supplier=?");
        $stmt->bind_param("sssi", $nama, $alamat, $no_hp, $id);
        $stmt->execute();
    }

    public function hapusSupplier($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM supplier WHERE id_supplier = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
?>
