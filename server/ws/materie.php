<?php 
	require_once "../config.php";
	require_once "../materieMgr.php";
	
	$materieMgr = new materieMgr();
	
	if($_SERVER['REQUEST_METHOD'] === 'GET')
	{
		$inputParams = filter_input_array(INPUT_GET);
		$dati = $inputParams;
		
		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>'No action'));
			exit();
		}
		
		switch($dati['action'])
		{
			case 'gm': //getMaterie
				$materie = $materieMgr->getMaterie();
				
				print json_encode(array("success"=>true, "dati"=>$materie));
			break;
		}
	}
	else
	{
		$inputParams = filter_input_array(INPUT_POST);
		$dati = $inputParams;
		
		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>'No action'));
			exit();
		}
		
		switch($dati['action'])
		{
			case 'cm': //nuovaMateria
				if(!isset($dati['materia']))
				{
					sendError("Nessuna materia da aggiungere");
					exit();
				}

				$materia = $dati['materia'];
				$esito = $materieMgr->createMateria($materia);
				
				checkEsito($esito, "Materia aggiunta", "Si è verificato un errore. Riprova");
			break;
			
			case 'dm': //removeMateria
				if(!isset($dati['idMateria']))
				{
					sendError("Nessuna materia da eliminare");
					exit();
				}
				$idMateria = $dati['idMateria'];
				$esito = $materieMgr->deleteMateria($idMateria);
				
				checkEsito($esito, "Materia eliminata con successo");
			break;
			
			case 'um': //editMateria
				if(!isset($dati['idMateria']))
				{
					sendError("Nessuna materia da modificare");
					exit();
				}
				$idMateria = $dati['idMateria'];
				
				if(!isset($dati['materia']))
				{
					sendError("Nessuna materia da modificare");
				}
				$materia = $dati['materia'];
				
				
				$esito = $materieMgr->updateMateria($idMateria, $materia);
				
				checkEsito($esito, "Materia modificata con successo");
			break;
		}
	}
	
	