<?php
	require_once "../config.php";
	require_once "../LezioniMgr.php";

	$lezioniMgr = new LezioniMgr();

	if($_SERVER['REQUEST_METHOD'] === 'GET')
	{
		$inputParams = filter_input_array(INPUT_GET);
		//error_log(print_r($inputParams,1));
		$dati = $inputParams;

		checkAction($dati);

		switch ($dati['action'])
		{
			case 'tlpl': //tabellaLezioniPerLaboratorio
				$idLaboratorio = $dati['idLaboratorio'];

				$lezioni = $lezioniMgr->getLezioniByIdLaboratorio($idLaboratorio, true, true);

				sendData($lezioni);
				break;
			case 'lcl': //lezioniCeduteLaboratorio
				$idLaboratorio = $dati['idLaboratorio'];
				
				$lezioni = $lezioniMgr->getLezioniCedute($idLaboratorio);
				sendData($lezioni);
				break;

			case 'glc': //getLezioniByIdClasse
				$idClasse = $dati['idClasse'];

				$lezioni = $lezioniMgr->getLezioniByIdClasse($idClasse);
				sendData($lezioni);
				break;

			case 'gld': //getLezioniByIdDocente
				$idDocenti = $dati['idDocente'];
				$lezioni = $lezioniMgr->getLezioniByIdDocente($idDocente);
				sendData($lezioni);
				break;

			case 'gyl': // getYearLimit
				$limiti = $lezioniMgr->getYearLimit();
				sendData($limiti);
				break;

			case 'glr': // getLezioniRegolari
				$idLaboratorio = $_GET['idLaboratorio'];
				//$lezioni = ;
				$lezioni = $lezioniMgr->getLezioniR(0,0,0,0,0,$idLaboratorio, true);
				sendData(organizzaLezioni($lezioni));
				break;
				
			case 'gthl':
				$giorno = date('Y-m-d');
				$ora = $_GET['ora'];
				
				$lezioni = $lezioniMgr->getLezioniByGiornoOrOra($giorno, $ora);
				sendData($lezioni);
				break;
				
			case 'gnhl':
				$giorno = date('Y-m-d');
				$ora = $_GET['ora']+1;
				
				$lezioni = $lezioniMgr->getLezioniByGiornoOrOra($giorno, $ora);
				sendData($lezioni);
				break;

			default:
				print json_encode(array("success"=>false, "errore"=>"Server non ancora pronto"));
				break;
		}
	}
	else if($_SERVER['REQUEST_METHOD'] === 'POST')
	{
		$inputParams = filter_input_array(INPUT_POST);
		$dati = $inputParams;

		//checkAction

		switch ($dati['action'])
		{
			case 'clp': // createLezioneP
				
				$idDocente = $dati['idDocente'];
				$idClasse = $dati['idClasse'];
				$giorno = $dati['giorno'];
				$ora = $dati['ora'];
				$idLaboratorio = $dati['idLaboratorio'];

				$esito = $lezioniMgr->createLezioneP($idDocente, $idClasse, $giorno, $ora, $idLaboratorio);

				$messaggio = "La sua prenotazione è stata registrata";
				$errore = "Si è verificato un problema durante il salvataggio";

				checkEsito($esito, $messaggio, $errore);
				break;

			case 'clr': // createLezioneR
				$idDocente = $dati['idDocente'];
				$idClasse = $dati['idClasse'];
				$giorno = $dati['giorno'];
				$ora = $dati['ora'];
				$idLaboratorio = $dati['idLaboratorio'];

				$esito = $lezioniMgr->createLezioneR($idDocente, $idClasse, $giorno, $ora, $idLaboratorio);

				$messaggio = "La lezione è stata registrata";
				$errore = "Si è verificato un problema durante il salvataggio";

				checkEsito($esito, $messaggio, $errore);
				break;

			case 'ulp': // updateLezioneP
				
				$idLezione = $dati['idLezione'];
				$idClasse = $dati['idClasse'];

				$esito = $lezioniMgr->updateLezioneP($idLezione, $idClasse);

				$messaggio = "La sua prenotazione è stata modificata";
				$errore = "Si è verificato un errore. Verificare la prensenza di conflitti";

				checkEsito($esito, $messaggio, $errore);
				break;

			case 'ulr': // updateLezioneR
				$idLezione = $dati['idLezione'];
				$idDocente = $dati['idDocente'];
				$idClasse = $dati['idClasse'];
				$giorno = $dati['giorno'];
				$ora = $dati['ora'];

				$esito = $lezioniMgr->updateLezioneR($idLezione, $idDocente, $idClasse, $giorno, $ora);

				$messaggio = "La lezione è stata modificata";
				$errore = "Si è verificato un problema durante il salvataggio";

				checkEsito($esito, $messaggio, $errore);
				break;

			case 'dlp':
				$idLezioneP = $dati['idLezione'];

				$esito = $lezioniMgr->deleteLezioneP($idLezioneP);

				$messaggio = "La prenotazione è stata cancellata";
				$errore = "Si è verificato un'errore. Riprovare, altrimenti contatta un'amministratore";

				checkEsito($esito, $messaggio, $errore);
				break;

			case 'dlr':
				$idLezioneR = $dati['idLezione'];

				$esito = $lezioniMgr->deleteLezioneR($idLezioneR);

				$messaggio = "La lezione è stata rimossa";
				$errore = "Riprovare, altrimenti contatta lo sviluppatore";

				checkEsito($esito, $messaggio, $errore);
				break;
				
			case 'llr': // liberaLezioneRegolare
				$idLezioneRegolare = $dati['idLezioneRegolare'];
				$giorno = $dati['giorno'];
				
				$esito = $lezioniMgr->liberaLezioneRegolare($idLezioneRegolare, $giorno);
				checkEsito($esito);
				break;
				
			case 'rlr': // riprendiLezioneRegolare
				$id = $dati['id'];
				
				$esito = $lezioniMgr->riprendiLezioneRegolare($id);
				checkEsito($esito);
				break;


			default:
				print json_encode(array("success"=>false, "errore"=>"Server non ancora pronto"));
				break;
		}
	}