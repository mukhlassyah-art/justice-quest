<?php
session_start();

if(!isset($_SESSION['team_id'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark text-white">

<div class="container mt-5">

<h1>

Selamat Datang

</h1>

<h2>

<?php

echo $_SESSION['nama_tim'];

?>

</h2>

<hr>

<p>

Justice Quest berhasil berjalan.

</p>

</div>

</body>

</html>