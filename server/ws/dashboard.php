<?php 
	require "../config.php";
	require "../DocentiMgr.php";
	require "../LezioniMgr.php";
	require "../classiMgr.php";
	
	$inputParams = filter_input_array(INPUT_GET);
	$dati = $inputParams;
	
	$lezioniMgr = new lezioniMgr();
	$classiMgr = new classiMgr();
	$docentiMgr = new DocentiMgr();
	
	switch($dati['action'])
	{
		case 'gv': //getValues
			$numDocenti = $docentiMgr->getNumOfDoc();
			$numClassi = $classiMgr->getNumOfClass();
			$numLezPre = $lezioniMgr->getNumOfLezioniP();
			$numLezReg = $lezioniMgr->getNumOfLezioniR();
			print json_encode(array("success"=>true, "numDoc"=>$numDocenti, "numClass"=>$numClassi, "numLezP"=>$numLezPre, "numLezR"=>$numLezReg));
			exit();
		break;
	}