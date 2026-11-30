<?php 
	require_once "../config.php";
	require_once "../FestivitaMgr.php";

	$FestivitaMgr = new FestivitaMgr();

	if($_SERVER['REQUEST_METHOD'] ==  'GET')
	{
		$inputParams = filter_input_array(INPUT_GET);
		$dati = $inputParams;

		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>'Nessuna Action'));
			exit();
		}	

		switch($dati['action'])
		{
			case 'gf': // getFestivita
				$festivita = $FestivitaMgr->getFestivita();

				sendData($festivita);
				break;
		}
	}	