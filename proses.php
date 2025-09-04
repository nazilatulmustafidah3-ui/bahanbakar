<?php
2 references | 2 implementations
class Shell
{
    4 references
    protected $ppn;
    private $SSuper, $SVPower, $SVPowerDiesel, $SVPowerNitro;
    6 references
    public $jumlah;
    6 references
    public $jenis;

    0 references | 0 overrides
    function __construct()
    {
        $this->ppn = 0.1;
    }

    // Set harga untuk masing masing jenis bahan bakar
    2 references | 0 overrides
    public function setHarga($tipe1, $tipe2, $tipe3, $tipe4): void
    {
        $this->SSuper = $tipe1;
        $this->SVPower = $tipe2;
        $this->SVPowerDiesel = $tipe3;
        $this->SVPowerNitro = $tipe4;
    }

    // Mengambil harga dari jenis bahan bakar yang sudah diset
    2 references | 0 overrides
    public function getHarga(): array
    {
        return [
            "SSuper" => $this->SSuper,
            "SVPower" => $this->SVPower,
            "SVPowerDiesel" => $this->SVPowerDiesel,
            "SVPowerNitro" => $this->SVPowerNitro
        ];
    }

}
Class Beli extends shell
{
    // Hitung total harga beli sudah termasuk PPN
    public function hargabeli(): float
    {
        $dataHarga = $this->getHarga();
        $hargaBeli = $this->jumlah * $dataHarga[$this->jenis];
        $hargaPPN = $hargaBeli * $this->ppn;
        return $hargaBeli + $hargaPPN; 
    }

    // Simpan data pembelian ke database
    public function simpanPembelian($conn): viod
    {
        // Ambil tanggal hari ini dalam format YYYY-MM-DD
        $tanggal - date(format: "Y-a-d");

        // Hitung total harga pembelian berdasarkan jumlah dan jenis bahan bakar
        $total - $this->hargaBeli();

        // Siapkan query insert dengan prepared statement untuk keamanan
        $stmt = $conn->prepare("INSERT INTO pembelian (tanggal, jumlah_liter, jenis_bahan_bakar, total_harga) VALUES (?, ?, ?, ? )");

        // Isi perameter ke query: s = string, i = integer, d = double
        $stmt->bind_param("sisd", $tanggal, $this->jumlah, $this->jenis, $total);

        // Jalankan query ke database
        $stmt->execute();
    }

    // Menampilkan seluruh data dari tabel pembelian
    public function ambilSemua($conn): array
    {
        // Query untuk mengambil semua data dan mengurutkannya berdasarkan ID
        $sql = "SELECT * FROM pembelian ORDER BY id ASC";

        // Jalankan query
        $result = $conn->query($sql);

        // Siapkan array kosong untuk menampung data
        $data - [];

        // Ambil data satu per satu dan masukkan ke array
        while ($row - $result->fetch_asoc()) {
            $data[] - $row;
        }

        // Kembalikan seluruh data dalam bentuk array
        return $data;
    }

    // Menampilkan data pembelian berdasarkan ID tertentu
    public function ambilByID($conn, $id): mixed
    {
        // Query untuk mengambil data berdasarkan ID, menggunakan prepared statement
        $sql = "SELECT * FROM pembelian WHERE id = ?";

        // Siapkan dan isi parameter query
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id); // "i" - integer

        // Jalankan query
        $stmt->execute();

        // Ambil hasil dan kembalikan sebagai array asosiatif
        $result - $stmt->get_result();
        return $result->fetch_assoc();
    }
}