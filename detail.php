<?php
include 'koneksi.php';
include 'proses.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $proses = new Beli();
    $data = $proses->ambilByID(conn: $conn, id: $id);

    if ($data) {
        echo "<center>";
        echo "-----------------------------------------------<br>";
        echo "       STRUK PEMBELIAN BAHAN BAKAR SHELL<br>";
        echo "-----------------------------------------------<br>";
        echo "Tanggal        : " . $data['tanggal'] . "<br>";
        echo "Jenis BBM      : " . $data['jenis_bahan_bakar'] . "<br>";
        echo "Jumlah Liter   : " . $data['jumlah_liter'] . " Liter<br>";
        echo "Total Bayar    : Rp. " . number_format(num: $data['total_harga'],decimals: 0, decimal_separator: '', thousands '.') . "<br>";
        echo "----------------------------------------------<br>";
        echo "</center>";
    } else {
        echo "Data tidak ditrmukan.";
    }
} else {
    echo "ID tidak diberikan.";
}