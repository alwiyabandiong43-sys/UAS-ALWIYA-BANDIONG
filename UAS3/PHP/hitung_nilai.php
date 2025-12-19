<?php
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$matkul = $_POST['matkul'];
$tugas = $_POST['tugas'];
$uts = $_POST['uts'];
$uas = $_POST['uas'];

// Perhitungan nilai akhir
$nilai_akhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);

// Konversi nilai huruf & status
if ($nilai_akhir >= 85) {
    $huruf = "A";
    $status = "Lulus (Sangat Memuaskan)";
    $warna = "#c8e6c9"; // hijau muda
} elseif ($nilai_akhir >= 70) {
    $huruf = "B";
    $status = "Lulus (Memuaskan)";
    $warna = "#c8e6c9";
} elseif ($nilai_akhir >= 60) {
    $huruf = "C";
    $status = "Lulus (Cukup)";
    $warna = "#c8e6c9";
} elseif ($nilai_akhir >= 40) {
    $huruf = "D";
    $status = "Tidak Lulus (Kurang)";
    $warna = "#ffcdd2"; // merah muda
} else {
    $huruf = "E";
    $status = "Tidak Lulus (Gagal)";
    $warna = "#ffcdd2";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Nilai Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        table {
            border-collapse: collapse;
            width: 70%;
            margin: 40px auto;
            background: white;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #2196f3;
            color: white;
        }
    </style>
</head>

<body>

    <table>
        <tr>
            <th colspan="2">Data Mahasiswa</th>
        </tr>
        <tr style="background-color: <?= $warna ?>">
            <td>Nama</td>
            <td><?= $nama ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>">
            <td>NIM</td>
            <td><?= $nim ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>">
            <td>Mata Kuliah</td>
            <td><?= $matkul ?></td>
        </tr>

        <tr>
            <th colspan="2">Detail Nilai</th>
        </tr>
        <tr style="background-color: <?= $warna ?>">
            <td>Nilai Tugas</td>
            <td><?= $tugas ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>">
            <td>Nilai UTS</td>
            <td><?= $uts ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>">
            <td>Nilai UAS</td>
            <td><?= $uas ?></td>
        </tr>

        <tr>
            <th colspan="2">Hasil Akhir</th>
        </tr>
        <tr style="background-color: <?= $warna ?>">
            <td>Nilai Akhir</td>
            <td><?= number_format($nilai_akhir, 2) ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>">
            <td>Nilai Huruf</td>
            <td><?= $huruf ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>">
            <td>Status</td>
            <td><?= $status ?></td>
        </tr>
    </table>

</body>

</html>