<?php 
	
	function checkUser()
	{
		//To-Do
	}
	
	function createPassword()
	{
		$alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890";
		$caratteri = str_split($alphabet);
		$pass = "";
		
		for($i = 0; $i < 6; $i++)
		{
			$indice = rand(0, (count($caratteri)-1));
			
			$pass .= $caratteri[$indice];
		}
		
		return $pass;
	}

	function checkAction($dati)
	{
		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>'Non è stata specificata alcuna azione'));
			exit();
		}
	}

	function checkEsito($risultati, $messaggioSuccesso="Operazione completata con successo", $messaggioErrore="Si è verificato un errore. Riprova")
	{
		if($risultati)
		{
			print json_encode(array("success"=>true, "messaggio"=>$messaggioSuccesso));
		}
		else
		{
			print json_encode(array("success"=>false, "errore"=>$messaggioErrore));
		}
	}

	function organizzaLezioni($lezioni)
	{
		$lezioniOrganizzate = array();
		for($i = 0; $i < count($lezioni); $i++)
		{
			$giorno = $lezioni[$i]['giorno'];
			$ora = $lezioni[$i]['ora'];
			
			if(!isset($lezioniOrganizzate[$giorno]))
			{
				$lezioniOrganizzate[$giorno] = array();
			}
			if(!isset($lezioniOrganizzate[$giorno][$ora]))
			{
				$lezioniOrganizzate[$giorno][$ora] = array();
			}
			
			$lezioniOrganizzate[$giorno][$ora] = $lezioni[$i];
		}

		return $lezioniOrganizzate;
	}

	function undefinedAction()
	{
		print json_encode(array('success'=>false, 'errore'=>"La action specificata non è definita nel server"));
	}

	function unsupportedRequestMethod()
	{
		print json_encode(array('success'=>false, 'errore'=>"Il Server non ha definito una azione per questo metodo di richiesta"));
	}

	function sendData($dati)
	{
		print json_encode(array("success"=>true, "dati"=>$dati));
		exit();
	}

	function sendMessage($messaggio)
	{
		print json_encode(array('success'=>true, 'messaggio'=>$messaggio));
	}

	function sendError($errore)
	{
		print json_encode(array('success'=>false, 'errore'=>$errore));
	}

	function dateForClient($data)
	{
		$newDate = implode('/', array_reverse(explode('-', $data)));

		return $newDate;
	}
	
	// Telegram
	function T_sendMessage($chatID, $messaggio, $token)
	{
		//echo "sending message to " . $chatID . "\n";


 		$url = "https://api.telegram.org/" . $token . "/sendMessage?chat_id=" . $chatID;
	 	$url = $url . "&text=" . urlencode($messaggio);
 		$ch = curl_init();
 		$optArray = array(CURLOPT_URL => $url,CURLOPT_RETURNTRANSFER => true);
 		curl_setopt_array($ch, $optArray);
 		$result = curl_exec($ch);
 		curl_close($ch);
	}