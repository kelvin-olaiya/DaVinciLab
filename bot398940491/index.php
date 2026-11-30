<?php
	require_once "../server/config.php";
	require_once "../server/classiMgr.php"; 
	require_once "functions.php";
	
	$classiMgr = new classiMgr();
	
	header("Content-Type: application/json");
	
	$input = file_get_contents('php://input');
	$update = json_decode($input, true);
	
	//for debug
	file_put_contents("update.txt", print_r($update, 1));
	file_put_contents("update.json", json_encode($update));
	
	// ----------------------------------------------------------------
	
	
	$message = $update['message'];
	$from = $message['from']['id'];
	$text = $message['text'];
	
	switch($text)
	{
		case '/notifiche':
		$indirizzi = $classiMgr->getIndirizziStudio();
		$classi = $classiMgr->getClassi();
		
		// steps
		// 0 - Deve scegliere un indirizzo
		// 1 - Ha scelto un indirizzo
		// 2 - Deve scegliere una classe
		// stop inserisco il record 
		
		$keyboard = array();
		foreach($indirizzi as $i)
		{
			$keyboard[] = array($i['indirizzo']);	
		}
		
		sendKeyboard($from, "Scegli il tuo indirizzo:", $keyboard);
		exit();
		break;
	}
	
	
	sendMessage($from, $text);

	
	//switch($text)
	//{
		//case '/notifiche':
			//$risposta = "Vuoi ricevere le notifiche relative alla tua classe?";
			//sendMessage($from, $risposta);
		//break;
	//}
	
	
	
