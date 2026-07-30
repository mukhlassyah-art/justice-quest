<?php
session_start();
include("../config/koneksi.php");

if(isset($_POST['mulai'])){

    $nama = trim($_POST['nama_tim']);
    $anggota = trim($_POST['anggota']);

    if($nama!=""){

        $kode = "TIM".rand(1000,9999);

        mysqli_query($conn,"INSERT INTO teams(kode_tim,nama_tim,anggota)
        VALUES('$kode','$nama','$anggota')");

        $id=mysqli_insert_id($conn);

        $_SESSION['team_id']=$id;
        $_SESSION['nama_tim']=$nama;

        header("Location: dashboard.php");
        exit;

    }

}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Justice Quest</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#b30000;

height:100vh;

display:flex;

justify-content:center;

align-items:center;

}

.card{

border-radius:25px;

}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow-lg">

<div class="card-body p-5">

<h2 class="text-center">

🇮🇩 Justice Quest

</h2>

<p class="text-center">

QR Treasure Hunt

</p>

<form method="POST">

<div class="mb-3">

<label>Nama Tim</label>

<input
type="text"
name="nama_tim"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Nama Anggota</label>

<textarea
name="anggota"
class="form-control"
rows="4"
placeholder="Pisahkan dengan koma tanpa spasi"></textarea>

</div>

<button
class="btn btn-danger w-100"
name="mulai">

🚀 Mulai Petualangan

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>