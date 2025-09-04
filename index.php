<?php
// Menghubungkan ke database
include 'koneksi.php';

// Memuat class Beli dari file proses.php
include 'proses.php';

// Membuat objek dari class Beli
$proses = new Beli();

// Menetapkan harga masing-masing jenis bahan bakar
$proses->setHarga(tipe1: 15420, tipe2: 16130, tipe3: 18310, tipe4: 16510);

// Mengecek apakah tombol "kirirm" ditekan
if (isset($_POST['kirim'])) {
    // Mengambil data liter dan jennis bahan bakar dari form
    $proses->jumlah = $_POST['liter'];
    $proses->jenis = $_POST['jenis'];

    //menyimpan data pembelian ke database
    $proses->simpanPembelian(conn: $conn);
}

// Mengambil semua data pembelian untuk ditampilkan
$dataPembelian = $proses->ambilSemua(conn: $conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bahan Bakar Shell</title>
</head>

<body>
    <center>
        <h2>Pembelian Bahan Bakar Shell</h2>

        <!-- Form input data pembelian -->
         <form action="" method="post">
            <table>
                <tr>
                    <td>Masukkan Jumlah Liter:</td>
                    <td><input type="number" name="liter" required></td>
                </tr>
                <tr>
                    <td>Pilih Tipe Bahan Bakar:</td>
                    <td>
                        <!-- Dropdown pilihan jenis bahan bakar -->
                         <select name="jenis" required>
                            <option value="SSuper">Shell Super</option>
                            <option value="SVPower">Shell V-Power</option>
                            <option value="SVPowerDiesel">Shell V-Power Diesel</option>
                            <option value="SVPowerNitro">Shell V-Power Nitro</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <!-- Tombol untuk mengirim form -->
                     <td colspan="2"><input type="submit" name="kirim" value="Beli"></td>
                </tr>
            </table>
        </form>
        <!-- Menampilkan data pembelian -->
        <h3>Riwayat Pembelian</h3>
        <table border="1" cellpadding="8">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jumlah Liter</th>
                <th>Jenis</th>
                <th>Total Harga</th>
                <th>Detail</th>
            </tr>

            <?php
            // Menampilkan data pembelian dengan perulangan foreach
            $no = 1;
            foreach ($dataPembelian as $row) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>"; // Nomor urut
                echo "<td>" . $row['tanggal']  . "</td>"; // Tanggal pembelian
                echo "<td>" . $row['jumlah_liter'] . "</td>"; // Jumlah liter dibeli
                echo "<td>" . $row['jennis_bahan_bakar'] . "</td>"; // Jenis bahan bakar
                // Menampilkan total harga dengan format angka (ribuan pakai titik)
                echo "<td>Rp. " . number_format(num: $row['total_harga'], decimals: 0, decimal_separator: '', thousands '.') . "</td>";
                // Link untuk melihat detail pembelian
                echo "<td><a href='detail.php?id=" . $row['id'] . "' target='_blank'>Detail</a></td>";
                echo "</tr>"
            }
            ?>
        </table>
    </center>
</body>

</html>