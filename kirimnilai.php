<?php 
	
	//include koneksi
	include "koneksi.php";

	//baca data yang di kirim nodeMCU
	$gas = $_GET['gas'];
	$suhu = $_GET['suhu'];

	//simpan ke tb_sensor

	//auto increment = 1
	mysqli_query($konek, "ALTER TABLE tb_sensor AUTO_INCREMENT =1");
	//simpan data sensor ke tb_sensor
	$simpan = mysqli_query($konek, "INSERT INTO tb_sensor(gas, suhu)values('$gas', '$suhu')");

	//uji simpan untuk memberikan respon
	if($simpan)
		echo "Nilai Gas dan Suhu Berhasil Terkirim";
	else
		echo "Nilai Gas dan Suhu Gagal Terkirim";


?>