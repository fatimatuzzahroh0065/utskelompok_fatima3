<?php 
require_once 'app/models/Transaksi.php';

class TransaksiController
{
    public function daftarTransaksi()
    {
        $model = new Transaksi();
        $data = $model->getAll();   // DIGANTI - ambil transaksi utama
        require 'app/views/transaksi_view.php';
    }

    public function tambah()
    {
        require_once 'config/database.php';
        $db = new Database();
        $conn = $db->getConnection();

        // ambil barang
        $barang = $conn->query("SELECT * FROM barang")->fetch_all(MYSQLI_ASSOC);

        // ambil pelanggan
        $pelanggan = $conn->query("SELECT * FROM pelanggan")->fetch_all(MYSQLI_ASSOC);

        require 'app/views/transaksi_form.php';
    }


    // ===========================
    //      SIMPAN TRANSAKSI
    // ===========================
    public function simpan()
    {
        require_once 'app/models/Transaksi.php';
        $model = new Transaksi();

        $id_pelanggan = $_POST['id_pelanggan'];
        $barang_dibeli = $_POST['barang']; // array kode_barang => jumlah

        // 1. Buat transaksi utama
        $id_transaksi = $model->createTransaksi($id_pelanggan);

        // 2. Ambil harga barang
        require_once 'config/database.php';
        $db = new Database();
        $conn = $db->getConnection();

        $harga = [];
        $result = $conn->query("SELECT kode_barang, harga FROM barang");
        while ($row = $result->fetch_assoc()) {
            $harga[$row['kode_barang']] = $row['harga'];
        }

        $total = 0;

        // 3. Simpan ke transaksi_detail
        foreach ($barang_dibeli as $kode_barang => $jumlah) {
            if ($jumlah > 0) {
                $subtotal = $jumlah * $harga[$kode_barang];
                $model->tambahDetail($id_transaksi, $kode_barang, $jumlah, $subtotal);
                $total += $subtotal;
            }
        }

        // 4. Update total transaksi
        $model->updateTotal($id_transaksi, $total);

        header("Location: index.php?action=transaksi");
    }


    // ===========================
    //          DETAIL
    // ===========================
    public function detail()
    {
        require_once 'app/models/Transaksi.php';
        $model = new Transaksi();

        $id = $_GET['id'];
        $transaksi = $model->getById($id);
        $detail = $model->getDetail($id);  // ambil barang2 di transaksi

        require 'app/views/detail_transaksi.php';
    }


    // ===========================
    //          CETAK NOTA
    // ===========================
    public function nota($id)
    {
        require_once 'app/models/Transaksi.php';
        $model = new Transaksi();

        $transaksi = $model->getById($id);
        $detail = $model->getDetail($id);

        require 'app/views/nota_transaksi.php';
    }


    // ===========================
    //          HAPUS
    // ===========================
    public function hapus($id)
    {
        require_once 'config/database.php';
        $db = new Database();
        $conn = $db->getConnection();

        // hapus detail dulu
        $conn->query("DELETE FROM transaksi_detail WHERE id_transaksi = $id");

        // hapus transaksi utama
        $conn->query("DELETE FROM transaksi WHERE id_transaksi = $id");

        header("Location: index.php?action=transaksi");
    }
}
