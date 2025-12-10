<?php require_once 'config/database.php';

class Transaksi
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Buat transaksi utama
    public function createTransaksi($id_pelanggan)
    {
        $sql = "INSERT INTO transaksi (id_pelanggan) VALUES (?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_pelanggan);
        $stmt->execute();

        return $this->conn->insert_id;
    }

    // Tambah barang ke transaksi_detail
    public function tambahDetail($id_transaksi, $kode_barang, $jumlah, $subtotal)
    {
        $sql = "INSERT INTO transaksi_detail (id_transaksi, kode_barang, jumlah, subtotal)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiid", $id_transaksi, $kode_barang, $jumlah, $subtotal);
        $stmt->execute();
    }

    // Update total transaksi
    public function updateTotal($id_transaksi, $total)
    {
        $sql = "UPDATE transaksi SET total_harga=? WHERE id_transaksi=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("di", $total, $id_transaksi);
        $stmt->execute();
    }

    // Ambil transaksi utama
    public function getById($id)
    {
        $sql = "SELECT t.*, p.nama AS nama_pelanggan
                FROM transaksi t
                JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
                WHERE t.id_transaksi = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Ambil semua barang pada transaksi
    public function getDetail($id_transaksi)
    {
        $sql = "SELECT d.*, b.nama AS nama_barang, b.harga 
                FROM transaksi_detail d
                JOIN barang b ON b.kode_barang = d.kode_barang
                WHERE d.id_transaksi = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_transaksi);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // List transaksi
   public function getAll()
{
    $sql = "SELECT 
                t.id_transaksi,
                t.id_pelanggan,
                p.nama AS nama_pelanggan,
                t.total_harga,
                GROUP_CONCAT(d.kode_barang SEPARATOR ', ') AS semua_kode_barang,
                GROUP_CONCAT(d.jumlah SEPARATOR ', ') AS semua_jumlah
            FROM transaksi t
            JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
            LEFT JOIN transaksi_detail d 
                ON t.id_transaksi = d.id_transaksi
            GROUP BY t.id_transaksi";

    return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}


}