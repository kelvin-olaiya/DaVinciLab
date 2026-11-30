<?php
	require_once "../config.php";
	require_once "../userMgr.php";


	$userMgr = new userMgr();

	if($_SERVER['REQUEST_METHOD'] === 'GET')
	{
		$inputParams = filter_input_array(INPUT_GET);
		$dati = $inputParams;

		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>'No Action'));
			exit();
		}

		switch($dati['action'])
		{
			case 'gle': // GetLDAPEntries
				$utenti = $userMgr->getInfoFromLdapLogin();
				print_r($utenti);
				print json_encode(array("success"=>true, "dati"=>$utenti));
			break;
		}
	}


	if($_SERVER['REQUEST_METHOD'] === 'POST')
	{
		$inputParams = filter_input_array(INPUT_POST);
		$dati = $inputParams;

		if(!isset($dati['action']))
		{
			print json_encode(array("success"=>false, "errore"=>'No Action'));
			exit();
		}

		switch($dati['action'])
		{
			case 'dl': //docLogin
			if(!isset($dati['username']))
			{
				print json_encode(array("success"=>false, "errore"=>'No Username'));
				exit();
			}

			if(!isset($dati['password']))
			{
				print json_encode(array("success"=>false, "errore"=>'No Password'));
				exit();
			}

			$username = $dati['username'];
			$password = $dati['password'];

			$esito = $userMgr->login($username, $password);

			if($esito)
			{
				print json_encode(array("success"=>true, "dati"=>$esito));
			}
			else
			{
				print json_encode(array("success"=>false, "errore"=>'No user with this credentials'));
			}
			exit();
			break;

			case 'al': //adminLogin
				if(!isset($dati['username']))
				{
					print json_encode(array("success"=> false, "errore"=>"Nessun Username"));
					exit();
				}

				if(!isset($dati['password']))
				{
					print json_encode(array("success"=> false, "errore"=>"Nessun Password"));
					exit();
				}

				$username = $dati['username'];
				$password = $dati['password'];

				$esito = $userMgr->login_admin($username, $password);

				if($esito)
				{
					print json_encode(array("success"=>true, "dati"=>$esito));
				}
				else
				{
					print json_encode(array("success"=>false, "errore"=>'Forbidden Action'));
				}

				exit();
			break;
		}
	}
