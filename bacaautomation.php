<?php
	//include koneksi
	include "koneksi.php";
	

	$sql = mysqli_query($konek, "SELECT * FROM tb_relay");
	$data = mysqli_fetch_array($sql);
	$auto = $data['automation'];

	//respone balik ke nodeMCU
	echo $auto; // 1 atau 0
	?>