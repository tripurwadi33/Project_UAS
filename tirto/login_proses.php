<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

$curl = curl_init();
curl_setopt_array($curl, array(
	CURLOPT_URL => 'http://localhost/tirto/api.php/records/admin?filter=username,eq,'.$username.'&filter=password,eq,'.$password,
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'GET',
));
$response = curl_exec($curl);
curl_close($curl);
$data = json_decode($response);

$curl2 = curl_init();
curl_setopt_array($curl2, array(
	CURLOPT_URL => 'http://localhost/tirto/api.php/records/desa?filter=username,eq,'.$username.'&filter=password,eq,'.$password,
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'GET',
));
$response2 = curl_exec($curl2);
curl_close($curl2);
$data2 = json_decode($response2);

if (count($data->records) > 0) {
	session_regenerate_id(true);

	$_SESSION['login'] = true;
	$_SESSION['status'] = 'kec';
	$_SESSION['id'] = $data->records[0]->id_admin;
	$_SESSION['nama'] = $data->records[0]->nama;

	header("Location: index.php");
	exit;
} else if (count($data2->records) > 0) {
	session_regenerate_id(true);

	$_SESSION['login'] = true;
	$_SESSION['status'] = 'desa';
	$_SESSION['id'] = $data2->records[0]->id_desa;
	$_SESSION['nama'] = $data2->records[0]->nama;

	header("Location: perangkat2.php");
	exit;
} else {
	header("Location: login.php?error=1");
	exit;
}