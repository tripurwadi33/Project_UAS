<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
	header("Location: index.php");
	exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<title>Manajemen Perangkat Desa Kecamatan Tirto</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="bootstrap/bootstrap.min.css">
	<script src="bootstrap/jquery-3.7.1.slim.min.js"></script>
	<script src="bootstrap/bootstrap.bundle.min.js"></script>
</head>
<body style="background-image: url('img/bgshowcase.png'); height: 100%;">

<div class="container">
	<div class="row justify-content-center align-items-center min-vh-100">
		<div class="col-md-4">
			<center><img src="img/logo.png" style="width: 300px;"></center>
			<div class="card shadow">
				<div class="card-body">
					<h5 class="text-center mb-4">Manajemen Perangkat Desa Kecamatan Tirto</h5>

					<?php if (isset($_GET['error'])): ?>
						<div class="alert alert-danger alert-dismissible text-center">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Username atau Password salah
						</div>
					<?php endif; ?>

					<form method="post" action="login_proses.php">
						<div class="mb-3">
							<label class="form-label">Username</label>
							<input type="text" name="username" class="form-control" required>
						</div>

						<div class="mb-3">
							<label class="form-label">Password</label>
							<input type="password" name="password" class="form-control" required>
						</div>

						<button type="submit" class="btn btn-primary w-100">
							Login
						</button>
					</form>

				</div>
			</div>
		</div>
	</div>
</div>

</body>
</html>