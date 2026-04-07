<?php 
	
	//include koneksi
	include "koneksi.php";
	
	//tangkap parameter stat yang di kirim ajax
	$kondisi = $_GET['kondisimode'];
	if ($kondisi == "ON") 
	{
		//ubah field fan menjadi 1
		mysqli_query($konek, "UPDATE tb_relay SET automation=1");
		//Respon
		echo "Otomatis Aktif";
	}
	else
	{
		//ubah field fan menjadi 0
		mysqli_query($konek, "UPDATE tb_relay SET automation=0");
		//Respon
		echo "Otomatis Tidak Aktif";
	}
 ?>