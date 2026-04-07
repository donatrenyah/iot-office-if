<?php
	//include koneksi
	include "koneksi.php";
	

	$sql = mysqli_query($konek, "SELECT * FROM tb_relay");
	$data = mysqli_fetch_array($sql);
	$lamp1 = $data['lamp1'];

	//respone balik ke nodeMCU
	echo $lamp1; // 1 atau 0
	?>