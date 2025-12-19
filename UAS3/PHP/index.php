<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Nilai Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        form {
            width: 400px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input,
        select,
        button {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }

        button {
            background: #2196f3;
            color: white;
            border: none;
            margin-top: 15px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <form action="hitung_nilai.php" method="post">
        <h2>Form Nilai Mahasiswa</h2>

        <label>Nama Mahasiswa</label>
        <input type="text" name="nama" required>

        <label>NIM</label>
        <input type="text" name="nim" required>

        <label>Mata Kuliah</label>
        <select name="matkul" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            <option>Pemrograman Web</option>
            <option>Basis Data</option>
            <option>Jaringan Komputer</option>
        </select>

        <label>Nilai Tugas</label>
        <input type="number" name="tugas" min="0" max="100" required>

        <label>Nilai UTS</label>
        <input type="number" name="uts" min="0" max="100" required>

        <label>Nilai UAS</label>
        <input type="number" name="uas" min="0" max="100" required>

        <button type="submit">Hitung Nilai</button>
    </form>

</body>

</html>