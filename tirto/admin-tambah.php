<?php
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];

$curl = curl_init();
curl_setopt_array($curl, array(
	CURLOPT_URL => 'http://localhost/tirto/api.php/records/admin',
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'POST',
	CURLOPT_POSTFIELDS => array('nama' => $nama, 'username' => $username, 'password' => $password),
));
$response = curl_exec($curl);
curl_close($curl);

header('Location: admin.php?tambah=1');
die();