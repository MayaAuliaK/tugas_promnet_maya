<?php
// Membuat array 1 dimensi
$buah = array("Apel", "Jeruk", "Mangga", "Pisang", "Anggur");

// Menampilkan daftar buah menggunakan perulangan for
echo "Daftar Buah:<br>";

for ($i = 0; $i < count($buah); $i++) {
    echo ($i + 1) . ". " . $buah[$i] . "<br>";
}
?>
