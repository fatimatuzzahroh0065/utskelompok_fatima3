<?php
require_once 'app/Models/Supplier.php';

class SupplierController
{
    private $supplier;

    public function __construct()
    {
        $this->supplier = new Supplier();
    }

    public function daftarSupplier()
    {
        $data = $this->supplier->tampilkanSemuaSupplier();
        require 'app/Views/supplier_view.php';
    }

    public function tambah()
    {
        require 'app/Views/supplier_form.php';
    }

    public function simpan()
    {
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $no_hp = $_POST['no_hp'];

        $this->supplier->tambahSupplier($nama, $alamat, $no_hp);
        header("Location: index.php?action=supplier&subaction=daftarSupplier");

        exit;
    }

    public function edit()
    {
        $id = $_GET['id'];
        $data = $this->supplier->getSupplierById($id);
        require 'app/Views/supplier_form.php';
    }

    public function update()
    {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $no_hp = $_POST['no_hp'];

        $this->supplier->updateSupplier($id, $nama, $alamat, $no_hp);
        header("Location: index.php?action=supplier&subaction=daftarSupplier");

        exit;
    }

    public function hapus()
    {
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];

            // Hapus transaksi yang terkait terlebih dahulu
            require_once 'config/database.php';
            $db = (new Database())->getConnection();
            $stmt = $db->prepare("DELETE FROM supplier WHERE id_supplier = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            // Baru hapus pelanggan
            $this->supplier->hapusSupplier($id);
        }

        header("Location: index.php?action=supplier&subaction=daftarSupplier");
        exit;
    }
}
?>