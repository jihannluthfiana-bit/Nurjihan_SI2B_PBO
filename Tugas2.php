<?php
class PegadaianSyariah {
    public $pinjaman;
    public $bunga;
    public $lamaAngsuran;
    public $keterlambatan;

    public function __construct($pinjaman, $bunga, $lamaAngsuran, $keterlambatan) {
        $this->pinjaman = $pinjaman;
        $this->bunga = $bunga;
        $this->lamaAngsuran = $lamaAngsuran;
        $this->keterlambatan = $keterlambatan;
    }

    // Hitung total pinjaman (pinjaman + bunga)
    public function totalPinjaman() {
        return $this->pinjaman + ($this->pinjaman * $this->bunga / 100);
    }

    // Hitung angsuran per bulan
    public function angsuranPerBulan() {
        return $this->totalPinjaman() / $this->lamaAngsuran;
    }

    // Hitung denda keterlambatan (0.15% per hari dari angsuran)
    public function dendaKeterlambatan() {
        return $this->angsuranPerBulan() * 0.0015 * $this->keterlambatan;
    }

    // Total pembayaran (angsuran + denda)
    public function totalPembayaran() {
        return $this->angsuranPerBulan() + $this->dendaKeterlambatan();
    }

    public function tampilkan() {
        echo "Besaran Pinjaman : Rp. " . number_format($this->pinjaman,0,",",".") . "<br>";
        echo "Total Pinjaman + Bunga : Rp. " . number_format($this->totalPinjaman(),0,",",".") . "<br>";
        echo "Lama Angsuran : " . $this->lamaAngsuran . " bulan<br>";
        echo "Besaran Angsuran : Rp. " . number_format($this->angsuranPerBulan(),0,",",".") . "<br>";
        echo "Keterlambatan : " . $this->keterlambatan . " hari<br>";
        echo "Denda : Rp. " . number_format($this->dendaKeterlambatan(),0,",",".") . "<br>";
        echo "Total Pembayaran : Rp. " . number_format($this->totalPembayaran(),0,",",".") . "<br>";
    }
}

// Contoh penggunaan
$pinjaman = 1000000;
$bunga = 10; // %
$lamaAngsuran = 5; // bulan
$keterlambatan = 40; // hari

$pegadaian = new PegadaianSyariah($pinjaman, $bunga, $lamaAngsuran, $keterlambatan);
$pegadaian->tampilkan();
?>
