<?php 
	require_once "../config.php";
	require_once "../notizieMgr.php";
	
	if($_SERVER['REQUEST_METHOD'] == 'GET')
	{
		$notizieMgr = new notizieMgr();
		$inputParams = filter_input_array(INPUT_GET);
		$dati = $inputParams;
		
		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>'nessuna action'));
			exit();
		}
		
		switch($dati['action'])
		{
			case 'dn': //dammi Notizie
			$notizie = $notizieMgr->getNotizie();
			
			print json_encode(array("success"=>true, "dati"=>$notizie));
			break;
		}
	}