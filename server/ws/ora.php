<?php
	require_once "../config.php";
	
	$ora = date('H');
	
	print json_encode(array("success"=>true, "dati"=>($ora-7)));