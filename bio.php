<?php
// Ubah data di bawah ini sesuai data kamu sendiri
$nama   = "Nama Kamu";
$alamat = "Alamat Kamu";
$email  = "emailkamu@student.pens.ac.id";
$fb     = "http://fb.com/usernamekamu";
$foto   = "foto.jpg";      // letakkan file foto di folder yang sama dengan bio.php
$footer = "- Nama Panggilan -";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Biodata</title>
    <style>
        table { border-collapse: collapse; width: 500px; font-family: Arial, sans-serif; }
        td, th { border: 1px solid #000; padding: 4px 6px; vertical-align: top; }
        .label { width: 70px; }
        .foto img { width: 160px; display: block; }
    </style>
</head>
<body>

<table>
    <!-- Judul: bold & gabungan 3 kolom -->
    <tr>
        <th colspan="3" align="left">Biodata</th>
    </tr>

    <tr>
        <!-- Foto: gabungan 4 baris -->
        <td rowspan="4" class="foto"><img src="<?= $foto ?>" alt="Foto"></td>
        <td class="label">Nama</td>
        <td>: <?= $nama ?></td>
    </tr>
    <tr>
        <td class="label">Alamat</td>
        <td>: <?= $alamat ?></td>
    </tr>
    <tr>
        <td class="label">Email</td>
        <td>: <a href="mailto:<?= $email ?>"><?= $email ?></a></td>
    </tr>
    <tr>
        <td class="label">FB</td>
        <td>: <a href="<?= $fb ?>" target="_blank"><?= $fb ?></a></td>
    </tr>

    <!-- Footer: gabungan 3 kolom -->
    <tr>
        <td colspan="3" align="center"><?= $footer ?></td>
    </tr>
</table>

</body>
</html>
