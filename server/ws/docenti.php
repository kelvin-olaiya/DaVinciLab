<?php 
	require_once "../config.php";
	require_once "../DocentiMgr.php";
	
	$docentiMgr = new DocentiMgr();
	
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
			case 'gd': //getDocenti
				
				$docenti = $docentiMgr->getDocenti();
				
				print json_encode(array("success"=>true, "dati"=>$docenti));
			break;

			case 'gid': //getInfoDocente
				$idDocente = $dati['idDocente'];
				$info = $docentiMgr->getDocenti($idDocente);

				sendData($info);
			break;

			case 'sd': //searchDocenti
				$idDocente = $dati['idDocente'];
				$nome = $dati['nome'];
				$cognome = $dati['cognome'];
				$idMateria = $dati['idMateria'];
				$username = $dati['username'];
				
				$docenti = $docentiMgr->getDocenti($idDocente, $nome, $cognome, $idMateria, $username);
				
				sendData($docenti);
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
			case 'ud':
				$idDocente = $dati['idDocente'];
				$nome = $dati['nome'];
				$cognome = $dati['cognome'];
				$idMateria = $dati['idMateria'];
				$username = $dati['username'];
				$email = $dati['email'];

				$esito = $docentiMgr->updateDocente($idDocente, $nome, $cognome, $idMateria, $username, $email);

				$messaggio = "I dati sono stati modificati";
				$errore = "Si è verificato un errore";

				checkEsito($esito, $messaggio, $errore); 
			break;
			
			case 'cd': //createDocente
				$nome = $dati['nome'];
				$cognome = $dati['cognome'];
				$idMateria = $dati['idMateria'];

				$esito = $docentiMgr->createDocente($nome, $cognome, $idMateria);
				checkEsito($esito, "Docente creato correttamente", "Si e' verificato un errore..");
			break;

			case 'dd':
				$idDocente = $dati['idDocente'];

				$esito = $docentiMgr->deleteDocente($idDocente);

				checkEsito($esito, "Docente eliminato", "Si è verificato un errore. Riprova");
			break;
			
			case 'sd': //getDocenti
				$nome = $dati['nome'];
				$cognome = $dati['cognome'];
				$idMateria = $dati['idMateria'];
				$username = $dati['username'];
				
				$docenti = $docentiMgr->getDocenti(0, $nome, $cognome, $idMateria, $username);
				
				print json_encode(array("success"=>true, "dati"=>$docenti));
			break;
		}
	}
	