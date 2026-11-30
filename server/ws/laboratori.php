<?php 
	require_once "../config.php";
	require_once "../laboratoriMgr.php";
	
	$laboratoriMgr = new laboratoriMgr();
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
			case 'gln': //GetLabName
				if(!isset($dati['idLaboratorio']))
				{
					print json_encode(array("success"=>false, "errore"=>'Nessun Id'));
					exit();
				}
				$idLaboratorio = $dati['idLaboratorio'];
				
				$laboratorio = $laboratoriMgr->getLabNameById($idLaboratorio);
				print json_encode(array("success"=>true, "dati"=>$laboratorio)); 
			break;

			case 'gl':
				$laboratori = $laboratoriMgr->getLaboratori();
				sendData($laboratori);
			break;
		}
	}	
	else
	{
		$inputParams = filter_input_array(INPUT_POST);
		$dati = $inputParams;
		
		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>'no action'));
			exit();
		}
		
		switch($dati['action'])
		{	
			case 'cl':

			$laboratorio = $dati['laboratorio'];
			$esito = $laboratoriMgr->createLaboratorio($laboratorio);
			checkEsito($esito, "laboratorio creato correttamente");
			break;

			case 'ul':
			$idLaboratorio = $dati['idLaboratorio'];
			$laboratorio = $dati['laboratorio'];

			$esito = $laboratoriMgr->updateLaboratorio($idLaboratorio, $laboratorio);
			checkEsito($esito, "Laboratorio modificato con successo");
			break;

			case 'dl':
			$idLaboratorio = $dati['idLaboratorio'];

			$esito = $laboratoriMgr->deleteLaboratorio($idLaboratorio);
			checkEsito($esito, "Laboratorio eliminato con successo");
			break;
		}	
	}
	