<?php

	require_once "functions.php";

	// Bot telegram
	define("BOT_TOKEN", "");
	define('API_URL', 'https://api.telegram.org/bot'.BOT_TOKEN);

	// servizio LDAP
	define("LDAP_server", "79.10.108.17");
	define("LDAP_port", 23389);
	define("LDAP_user", "");
	define("LDAP_pass", "");

	ini_set("log_errors", 1);
	ini_set("error_log", "/tmp/php-error.log");
	
	date_default_timezone_set('Europe/Rome');
	// calcolo per un futuro switch automatico di database
	function getDBVersion()
	{
		$questoMese = date('n');
		$questoAnno = date('Y');

		if($questoMese >= 9 && $questoMese <= 12)
		{
			return $questoAnno.($questoAnno+1);
		}
		else
		{
			return ($questoAnno-1).$questoAnno;
		}
	}

	// file_put_contents("prova.json", "funziona");
	// print file_get_contents("prova.json");

	// $connectstr_dbhost = 'eu-cdbr-azure-north-e.cloudapp.net';
	// $connectstr_dbname = 'laboratori'; // andraQui getDBVersion
	// $connectstr_dbusername = 'b44bdf9d178e56';
	// $connectstr_dbpassword = '62c00c03';

	//$connectstr_dbhost = '127.0.0.1';
	$connectstr_dbname = 'laboratorioStampo'; // andraQui getDBVersion
	//$connectstr_dbusername = 'root';
	//$connectstr_dbpassword = 'davincilabroot';

	foreach ($_SERVER as $key => $value)
	{
	    if (strpos($key, "MYSQLCONNSTR_localdb") !== 0)
		{
	        continue;
	    }

	    $connectstr_dbhost = preg_replace("/^.*Data Source=(.+?);.*$/", "\\1", $value);
	    //$connectstr_dbname = preg_replace("/^.*Database=(.+?);.*$/", "\\1", $value);
	    $connectstr_dbusername = preg_replace("/^.*User Id=(.+?);.*$/", "\\1", $value);
	    $connectstr_dbpassword = preg_replace("/^.*Password=(.+?)$/", "\\1", $value);
	}

	$link = mysqli_connect($connectstr_dbhost, $connectstr_dbusername, $connectstr_dbpassword,$connectstr_dbname);

	if (!$link)
	{
	    echo "Error: Unable to connect to MySQL." . PHP_EOL;
	    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
	    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
	    exit;
	}
