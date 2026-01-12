<?php
	session_start();
	if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
		header("Location: login.php");
		exit;
	}
?>
<!DOCTYPE html>
<html lang="en" style="height: 100%;">
<head>
	<title>Manajemen Perangkat Desa Kecamatan Tirto</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="bootstrap/bootstrap.min.css">
	<script src="bootstrap/jquery-3.7.1.slim.min.js"></script>
	<script src="bootstrap/bootstrap.bundle.min.js"></script>
</head>
<body style="background-image: url('img/bgshowcase.png'); height: 100%;">
	<div class="container" style="background-color: white; min-height: 100%;">
		<br>
		<img src="img/logo.png" width="180px" class="float-left">
		<h3 style="color: #1A6BA1; font-weight: bold;">Manajemen Perangkat Desa Kecamatan Tirto</h3>

		<nav class="navbar navbar-expand-sm bg-light">
			<ul class="navbar-nav">
				<li class="nav-item" style="border: 1px solid #007bff; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="index.php">Perangkat Desa</a>
				</li>
				<li class="nav-item" style="border: 1px solid #007bff; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="arsip.php">Arsip Perangkat</a>
				</li>
				<li class="nav-item" style="border: 1px solid #007bff; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="desa.php">Desa</a>
				</li>
				<li class="nav-item" style="border: 1px solid #007bff; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="admin.php">Admin</a>
				</li>
				<li class="nav-item" style="border: 1px solid #007bff; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="jabatan.php">Master Jabatan</a>
				</li>
				<li class="nav-item" style="border: 1px solid #007bff; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="logout.php">Logout</a>
				</li>
			</ul>
			<span style="float-right">
		</span>
		</nav>
		<br><br>

		<?php if (isset($_GET['tambah'])): ?>
			<div class="alert alert-success alert-dismissible text-center">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Data Berhasil Disimpan
			</div>
		<?php endif; ?>
		<?php if (isset($_GET['ubah'])): ?>
			<div class="alert alert-info alert-dismissible text-center">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Data Berhasil Diubah
			</div>
		<?php endif; ?>
		<?php if (isset($_GET['hapus'])): ?>
			<div class="alert alert-danger alert-dismissible text-center">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Data Berhasil Dihapus
			</div>
		<?php endif; ?>