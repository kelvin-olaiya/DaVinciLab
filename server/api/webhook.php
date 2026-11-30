<?php 
	require "../config.php";
	
	header("Content-Type: application/json");
	
	$input = file_get_contents('php://input');
	$update = json_decode($input, true);
	
	// for debug
	file_put_contents("update.txt", print_r($update, 1));
	file_put_contents("update.json", json_encode($update));
	
	// ----------------------------------------------------------------
	
	$messaggio = $update['message'];
	
	$risposta = "Caro ".$messaggio['from']['first_name'].",\nattualmente questo bot è in fase di progettazione.	Posso dirti che il messaggio che hai inviato è: ".$messaggio['text'];
	
	switch(strtolower(trim($messaggio['text'])))
	{
		case '/aiuto':
			$risposta = file_get_contents("message/aiuto.txt");
		break;
		
		case 'ciao':
		 $risposta = "Ciao ".$messaggio['from']['first_name'].",
Per informazioni: /aiuto

©Liceo Scientifico Statale \"Leonardo Da Vinci\" Jesi (AN)";
		break;
		
		default:
			$risposta = file_get_contents("message/notUnderstand.txt");
		break;
	}
	
	$chatid = $messaggio['chat']['id'];
	sendMessage($chatid, $risposta , BOT_TOKEN);
	