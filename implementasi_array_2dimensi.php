<?php
// Membuat array multidimensi
$mahasiswa = [
    ["Jaka", "22001", "Informatika"],
    ["Sinta", "22002", "Sistem Informasi"],
    ["Budi", "22003", "Teknik Komputer"]
];

// Menampilkan data dalam bentuk tabel
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr>
        <th>Nama</th>
        <th>NIM</th>
        <th>Program Studi</th>
      </tr>";

for ($i = 0; $i < count($mahasiswa); $i++) {
    echo "<tr>";
    echo "<td>" . $mahasiswa[$i][0] . "</td>";
    echo "<td>" . $mahasiswa[$i][1] . "</td>";
    echo "<td>" . $mahasiswa[$i][2] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
