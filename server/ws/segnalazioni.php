<?php
	require_once "../config.php";
	require_once "../segnalazioniMgr.php";
	
	$segnalazioniMgr = new segnalazioniMgr();
	
	
	if($_SERVER["REQUEST_METHOD"] == "GET")
	{
		$inputParams = filter_input_array(INPUT_GET);
		$dati = $inputParams;
		
		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>"Nessuna action impostata"));
			exit();
		}
		
		switch($dati['action'])
		{
			case '':
				exit();
			break;
		}
	}
	else
	{
		$inputParams = filter_input_array(INPUT_POST);
		$dati = $inputParams;
		
		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>"Nessuna action impostata"));
			exit();
		}
		
		switch($dati['action'])
		{
			case 'as':
				
				if(!isset($dati['segnalazione']['email']))
				{
					print json_encode(array("success"=>false, "errore"=>"Inserisci email"));
					exit();
				}
				
				if(!isset($dati['segnalazione']['problema']))
				{
					print json_encode(array("success"=>false, "errore"=>"Definisci il tuo problema"));
					exit();
				}
				
				$email = $dati['segnalazione']['email'];
				$problema = $dati['segnalazione']['problema'];
				
				$esito = $segnalazioniMgr->inserisciSegnalazione($email, $problema);
				
				if($esito)
				{
					$messaggio = "La tua segnalazione è stata appena registrata. 
					Non appena la segnalazione verrà presa in carico riceverà 
					una mail all'indirizzo specificato. Grazie per la collaborazione";
					
					print json_encode(array("success"=>true, "messaggio"=>$messaggio));
				}
				else
				{
					$errore = "Si è verificato un errore... Che figuraccia :( ";
					
					print json_encode(array("success"=>true, "errore"=>$errore));
				}
				exit();
			break;
		}
	}