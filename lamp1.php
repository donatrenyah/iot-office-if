<?php 
	
	//include koneksi
	include "koneksi.php";
	
	//tangkap parameter stat yang di kirim ajax
	$kondisi = $_GET['kondisi'];
	if ($kondisi == "ON") 
	{
		//ubah field fan menjadi 1
		mysqli_query($konek, "UPDATE tb_relay SET lamp1=1");
		//Respon
		echo "ON";
	}
	else
	{
		//ubah field fan menjadi 0
		mysqli_query($konek, "UPDATE tb_relay SET lamp1=0");
		//Respon
		echo "OFF";
	}
 ?>