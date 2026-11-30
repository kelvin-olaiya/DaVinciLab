<?php 
	require_once "../config.php";
	
	$sql = "SELECT lab.laboratorio, edifici.edificio, lab.idEdificio, lab.IdLab FROM lab
			JOIN edifici on lab.idEdificio = edifici.IdEdificio ORDER BY lab.IdLab";
	
	$ris = mysqli_query($link, $sql);
	
	$fetched = mysqli_fetch_all($ris, MYSQLI_BOTH);
	
	print json_encode(array("success"=>true, "dati"=>$fetched));
	