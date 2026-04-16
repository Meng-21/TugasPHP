<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Pertemuan 1 PHP </title>
</head>
<body>
    <h2>Form Input Nilai</h2>

    <form method="post">
        Nama : <br>
        <input type="text" name="nama"><br>

        Email : <br>
        <input type="email" name="email"><br>

        Nilai : <br>
        <input type="number" name="nilai"><br>

        <br>
        <button type="submit">Kirim</button>
    </form>

    <br>
    <hr>
    <br>

    <?php
        $hasil ="";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nama = $_POST['nama'];
            $email = $_POST['email'];
            $nilai = $_POST['nilai'];

            //setruktur kendali yang digunakan
            if ($nilai >= 70) {
                $keterangan = "Lulus";
            } else {
                $keterangan = "Remedial";
            }

            $hasil = "Nama: $nama <br>Email: $email <br>Nilai: $nilai <br>Keterangan: $keterangan";
        }
        
       echo $hasil;
    ?>
</body>
</html>