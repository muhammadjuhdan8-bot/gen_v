
<?php

// 1. deklarasi variabel
$namaProduk   = "Jaket Mahasantri PeTIK II Jombang";
$hargaSatuan  = 185000;
$jumlahBeli   = 2;
$diskonPersen = 0.15;
$tersedia     = true;

$varianRasa = [
    "Original",
    "Cokelat",
    "Matcha"
];

// 2. perhitungan transaksi
$subtotal   = $hargaSatuan * $jumlahBeli;
$potongan   = $subtotal * $diskonPersen;
$totalBayar = $subtotal - $potongan;

// 3. menampilkan ringkasan transaksi
echo "==========================================<br>";
echo "       TOKO MERCHANDISE PeTIK JOMBANG     <br>";
echo "==========================================<br>";

echo "Nama Produk   : " . $namaProduk . "<br>";
echo "Harga Satuan  : Rp " . number_format($hargaSatuan, 0, ',', '.') . "<br>";
echo "Jumlah Beli   : " . $jumlahBeli . " pcs<br>";
echo "Diskon        : " . ($diskonPersen * 100) . "%<br>";

echo "------------------------------------------<br>";

echo "Subtotal      : Rp " . number_format($subtotal, 0, ',', '.') . "<br>";
echo "Potongan      : Rp " . number_format($potongan, 0, ',', '.') . "<br>";
echo "Total Bayar   : Rp " . number_format($totalBayar, 0, ',', '.') . "<br>";

echo "------------------------------------------<br>";

echo "Status Produk : " . ($tersedia ? "Tersedia" : "Tidak Tersedia") . "<br>";
echo "Varian Rasa   : " . implode(", ", $varianRasa) . "<br>";

echo "==========================================<br>";

// 4. inspeksi tipe data
echo "<br>BUKTI INSPEKSI TIPE DATA<br>";

var_dump($namaProduk);
var_dump($hargaSatuan);
var_dump($jumlahBeli);
var_dump($diskonPersen);
var_dump($tersedia);
var_dump($varianRasa);

?>
