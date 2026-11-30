<?php 
	require_once "../config.php";
	require_once "../classiMgr.php";
	
	if($_SERVER['REQUEST_METHOD'] == 'GET')
	{
		$classiMgr = new classiMgr();
		$inputParams = filter_input_array(INPUT_GET);
		$dati = $inputParams;
		
		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>'no action'));
		}
		
		switch($dati['action'])
		{
			case 'gc':
				$classi = $classiMgr->getClassi();
				
				print json_encode(array("success"=>true, "dati"=>$classi));
			break;

			case 'gcfp': // getClassi
				$classi = $classiMgr->getClassiForPrenotazione();
			
				print json_encode(array("success"=>true, "dati"=>$classi));
			break;
			
			case 'gis': //getIndirizziStudio
				$indirizzi = $classiMgr->getIndirizziStudio();
				print json_encode(array("success"=>true, "dati"=>$indirizzi));
			break;
			
			case 'gcioa': //getClassiByIndStudioOrAnnoStudio
				
				$indirizzo = $dati['indirizzo'];
				$anno = $dati['anno'];
				
				$classi = $classiMgr->getClassi($indirizzo, $anno);
				print json_encode(array("success"=>true, "dati"=>$classi));
			break;
		}
	}
	else
	{
		$classiMgr = new classiMgr();
		$inputParams = filter_input_array(INPUT_POST);
		$dati = $inputParams;
		
		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>'Nessuna action'));
			exit();
		}
		
		switch($dati['action'])
		{
			case 'sc':
				$indirizzo = $dati['indirizzo'];
				$anno = $dati['anno'];
				
				$classi = $classiMgr->getClassi($indirizzo, $anno);
				sendData($classi);
			break;

			case 'cc':
				if(!(isset($dati['indirizzo']) 
					&& isset($dati['classe']) 
					&& isset($dati['anno'])))
				{
					sendError("Uno o più dati mancanti");
					exit();
				}
				
				$indirizzo = $dati['indirizzo'];
				$anno = $dati['anno'];
				$classe = $dati['classe'];
				
				$esito = $classiMgr->createClasse(strtoupper($classe), $indirizzo, $anno);
				checkEsito($esito, "Classe inserita con successo");			
				
			break;
			
			case 'uc': //editClasse
				if(!(isset($dati['idClasse']) 
					&& isset($dati['indirizzo']) 
					&& isset($dati['classe']) 
					&& isset($dati['anno'])))
				{
					sendError("Uno o più dati mancanti");
					exit();
				}

				$idClasse = $dati['idClasse'];
				$classe = $dati['classe'];
				$indirizzo = $dati['indirizzo'];
				$anno = $dati['anno'];

				$esito = $classiMgr->updateClasse($idClasse, strtoupper($classe), $indirizzo, $anno);
				checkEsito($esito, "Classe modificata con successo");	
			break;
			
			case 'dc': //deleteClasse
				if(!isset($dati['idClasse']))
				{
					sendError("Nessuna classe da modificare");
					exit();
				}
				$idClasse = $dati['idClasse'];
				
				$esito = $classiMgr->deleteClasse($idClasse);
				
				checkEsito($esito, "La classe è stata eliminata");
			break;
		}
	}
	