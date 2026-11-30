<?php 
	require_once "config.php";
	
class lezioniMgr
{
	public function getLezioniListed()
	{
		
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getLabNameById($id)
	{
		global $link;
		$sql = "SELECT laboratorio FROM lab WHERE IdLab = ".$id;
	
		$query = mysqli_query($link, $sql);

		$lab = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		$nomeLab = $lab[0]['laboratorio'];
		
		return $nomeLab;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getLezioniByIdLab($id)
	{
		global $link;
		
		//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		
		$sql = "SELECT lezioni.IdLez, lezioni.IdDoc, lezioni.Giorno, lezioni.Ora, CONCAT(docenti.Cognome, ' ', docenti.Nome) as Docente, lab.laboratorio, classi.Classe  FROM lezioni
				JOIN docenti ON lezioni.IdDoc = docenti.IdDoc
				JOIN lab ON lab.IdLab = lezioni.IdLab
				JOIN classi ON lezioni.IdClasse = classi.IdClasse
				WHERE lezioni.IdLab = ".$id;
				
		$query1 = mysqli_query($link, $sql);
		$lez_Prenotate = mysqli_fetch_all($query1, MYSQLI_ASSOC);
		$numPrenotate = count($lez_Prenotate);
		
		$lezioniPrenotate = array();
		for($i = 0; $i < $numPrenotate; $i++)
		{
			$giorno = $lez_Prenotate[$i]['Giorno'];
			$ora = $lez_Prenotate[$i]['Ora'];
			
			if(!isset($lezioniPrenotate[$giorno]))
			{
				$lezioniPrenotate[$giorno] = array();
			}
			if(!isset($lezioniPrenotate[$giorno][$ora]))
			{
				$lezioniPrenotate[$giorno][$ora] = array();
			}
			
			$lezioniPrenotate[$giorno][$ora] = $lez_Prenotate[$i];
		}
		
		//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
			
		$sql = "SELECT lezionifisse.IdFis, lezionifisse.Giorno, lezionifisse.Ora, CONCAT(docenti.Cognome, ' ', docenti.Nome) as Docente, lab.laboratorio, classi.Classe, lezionifisse.inizio, lezionifisse.fine FROM lezionifisse
		JOIN docenti ON lezionifisse.IdDoc = docenti.IdDoc
		JOIN lab ON lab.IdLab = lezionifisse.IdLab
		JOIN classi ON lezionifisse.IdClasse = classi.IdClasse
		WHERE lezionifisse.IdLab = ".$id;
	
		$query2 = mysqli_query($link, $sql);
		$lez_Regolari = mysqli_fetch_all($query2, MYSQLI_ASSOC);
		$numRegolari = count($lez_Regolari);
		
		$lezioniRegolari = array();
		for($i = 0; $i < $numRegolari; $i++)
		{
			$giorno = $lez_Regolari[$i]['Giorno'];
			$ora = $lez_Regolari[$i]['Ora'];
			
			if(!isset($lezioniRegolari[$giorno]))
			{
				$lezioniRegolari[$giorno] = array();
			}
			if(!isset($lezioniRegolari[$giorno][$ora]))
			{
				$lezioniRegolati[$giorno][$ora] = array();
			}
			
			$lezioniRegolari[$giorno][$ora] = $lez_Regolari[$i];
		}
		
		//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
		
		$lezioni = array($lezioniPrenotate, $lezioniRegolari);	
		return $lezioni;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getLezioniByIdClasse($idClasse)
	{
		global $link;
		
		$oggi = date('Y-m-d');
		$trentesimoGiorno = date('Y-m-d', strtotime("+30 days"));
		
		$sql = "SELECT CONCAT(docenti.Cognome, ' ' , docenti.Nome) as docente, lezioni.Giorno, lezioni.Ora, materie.Materia, classi.Classe, lab.laboratorio
				FROM lezioni
				JOIN docenti ON lezioni.IdDoc = docenti.IdDoc
				JOIN materie ON docenti.Materia = materie.IdMat
				JOIN classi ON lezioni.IdClasse = classi.IdClasse
				JOIN lab ON lezioni.IdLab = lab.IdLab
				WHERE lezioni.IdClasse = $idClasse
				AND lezioni.Giorno BETWEEN '$oggi' AND '$trentesimoGiorno'"; 
		$query = mysqli_query($link, $sql);
		$lezioni = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		$sql = "SELECT CONCAT(docenti.Cognome, ' ' , docenti.Nome) as docente, lezionifisse.Giorno, lezionifisse.Ora, materie.Materia, classi.Classe, lab.laboratorio
				FROM lezionifisse
				JOIN docenti ON lezionifisse.IdDoc = docenti.IdDoc
				JOIN materie ON docenti.Materia = materie.IdMat
				JOIN classi ON lezionifisse.IdClasse = classi.IdClasse
				JOIN lab ON lezionifisse.IdLab = lab.IdLab
				WHERE lezionifisse.IdClasse = $idClasse"; 
		$query = mysqli_query($link, $sql);
		$lezioniReg = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		$ris = array($lezioni, $lezioniReg);
		
		return $ris;
	}
	
	
	private function possibleActionLezioniRegolare($docente, $lab, $giorno, $ora, $classe, $id=0)
	{
		global $link;
		$sql = "SELECT * FROM lezionifisse WHERE (IdDoc = $docente AND Giorno = '$giorno' AND Ora = $ora)
				OR (IdLab = $lab AND Giorno = '$giorno' AND Ora = $ora)
				OR (IdClasse = $classe AND Giorno = '$giorno' AND Ora = $ora)";
		if($id > 0)
		{
			$sql = "SELECT * FROM lezionifisse WHERE (IdDoc = $docente AND Giorno = '$giorno' AND Ora = $ora AND IdFis != $id)
				OR (IdLab = $lab AND Giorno = '$giorno' AND Ora = $ora AND IdFis != $id)
				OR (IdClasse = $classe AND Giorno = '$giorno' AND Ora = $ora AND IdFis != $id)";
		}
				
		$query = mysqli_query($link, $sql);
		
		if(mysqli_num_rows($query) >= 1)
		{
			return false;
		}
		
		return true;	
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function insertLezione($idDocente, $idClasse, $data, $ora, $idLaboratorio, $regolare=0, $inizio="", $fine="")
	{
		global $link;
		$tabella = "lezioni";
		if($regolare > 0)
		{
			if(!$this->possibleActionLezioniRegolare($idDocente, $idLaboratorio, $data, $ora, $idClasse))
			{
				return false;
			}
			$tabella .= "fisse"; 
		}
		
		$sql = "INSERT INTO ".$tabella." (IdDoc, IdClasse, Giorno, Ora, IdLab";
		
		
		$sql .= ") VALUES ( $idDocente, $idClasse,'$data',$ora,$idLaboratorio";
		$sql.=")";
		
		if(mysqli_query($link, $sql))
		{
			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		
		return false;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function deleteLezioneById($idLez, $regolare=0)
	{
		global $link;
		
		$sql = "DELETE FROM lezioni WHERE IdLez = $idLez";
		
		if($regolare > 0)
		{
			// = date('Y-m-d');
			// = "UPDATE lezionifisse SET al = '$data' WHERE IdFis = $idLez";
			$sql = "DELETE FROM lezionifisse WHERE IdFis = $idLez";
		}
		
		if(mysqli_query($link, $sql))
		{
			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		
		return false;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function editLezioneById($idLezione, $idClasse) // può solo modificare la classe
	{
		global $link;
		$sql = "UPDATE lezioni SET IdClasse = $idClasse WHERE IdLez = $idLezione";
		
		if(mysqli_query($link, $sql))
		{
			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		
		return false;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function docHasAlreadyLesson($idDocente, $data, $ora)
	{
		global $link;
		$sql = "SELECT * FROM lezioni WHERE IdDoc = $idDocente AND Giorno = '$data' AND Ora = $ora";
		
		$query = mysqli_query($link, $sql);
		if(mysqli_num_rows($query) > 0)
		{
			return true;
		}
		$data = date('w', strtotime($data));
		$sql = "SELECT * FROM lezionifisse WHERE IdDoc = $idDocente AND Giorno = '$data' AND Ora = $ora";
		
		$query = mysqli_query($link, $sql);
		if(mysqli_num_rows($query) > 0)
		{
			return true;
		}
		
		return false;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function classHasAlreadyLesson($idClasse, $data, $ora)
	{
		global $link;
		$sql = "SELECT * FROM lezioni WHERE IdClasse = $idClasse AND Giorno = '$data' AND Ora = $ora";
		$query = mysqli_query($link, $sql);
		if(mysqli_num_rows($query) > 0)
		{
			return true;
		}
		$data = date('w', strtotime($data));
		$sql = "SELECT * FROM lezionifisse WHERE IdClasse = $idClasse AND Giorno = '$data' AND Ora = $ora";
		$query = mysqli_query($link, $sql);
		if(mysqli_num_rows($query) > 0)
		{
			return true;
		}
		
		return false;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getTodayLesson($ora, $giorno)
	{
		global $link;
		$sql = "SELECT IdLab, Ora, IdClasse FROM lezioni WHERE Giorno = '".$giorno."' AND (Ora = $ora OR Ora = ".($ora+1).")";
		$query = mysqli_query($link, $sql);
		$pre = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
				
		$sql = "SELECT IdLab, Ora, IdClasse FROM lezionifisse WHERE Giorno = '".date('w', strtotime($giorno))."' AND (Ora = $ora OR Ora = ".($ora+1).")";
		$query = mysqli_query($link, $sql);
		$reg = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		$risultati = array();
		$numPre = count($pre);
		
		for($i = 0; $i < $numPre; $i++)
		{
			$idLab = $pre[$i]['IdLab'];
			$orario = $pre[$i]['Ora'];
			if(!isset($risultati[$idLab]))
			{
				$risultati[$idLab] = array();
			}
			if(!isset($risultati[$idLab][$orario]))
			{
				$risultati[$idLab][$orario] = array();
			}
			
			$risultati[$idLab][$orario] = $pre[$i]['IdClasse'];
			
		}
		
		$numReg = count($reg);
		for($i = 0; $i < $numReg; $i++)
		{
			$idLab = $reg[$i]['IdLab'];
			$orario = $reg[$i]['Ora'];
			if(!isset($risultati[$idLab]))
			{
				$risultati[$idLab] = array();
			}
			if(!isset($risultati[$idLab][$orario]))
			{
				$risultati[$idLab][$orario] = array();
			}
			
			$risultati[$idLab][$orario] = $reg[$i]['IdClasse'];
		}
		
		
		
		return $risultati;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getLezioniPByIdDoc($id)
	{
		global $link;
		$oggi = date('Y-m-d');
		
		$sql = "SELECT lezioni.IdLez, lezioni.Giorno, lezioni.Ora, lab.laboratorio, classi.Classe FROM lezioni
				JOIN lab ON lezioni.IdLab = lab.IdLab
				JOIN classi ON lezioni.IdClasse = classi.IdClasse
				WHERE lezioni.IdDoc = $id AND lezioni.Giorno >= CURDATE()";
				
		$query = mysqli_query($link, $sql);
		$lezioni = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return $lezioni;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getLezioniRByIdDoc($id)
	{
		global $link;
		
		$sql = "SELECT lezionifisse.IdFis, lezionifisse.Giorno, lezionifisse.Ora, lab.laboratorio, classi.Classe FROM lezionifisse
				JOIN lab ON lezionifisse.IdLab = lab.IdLab
				JOIN classi ON lezionifisse.IdClasse = classi.IdClasse
				WHERE lezionifisse.IdDoc = $id";
				
		$query = mysqli_query($link, $sql);
		$lezioni = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return $lezioni;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getLezioniRByIdLab($id)
	{
		global $link;
		
		$sql = "SELECT lezionifisse.IdFis, lezionifisse.Giorno, lezionifisse.Ora, lab.laboratorio, classi.Classe, CONCAT(docenti.Cognome, ' ', docenti.Nome) as docente, lezionifisse.IdDoc, lezionifisse.IdClasse FROM lezionifisse
				JOIN lab ON lezionifisse.IdLab = lab.IdLab
				JOIN classi ON lezionifisse.IdClasse = classi.IdClasse
				JOIN docenti ON lezionifisse.IdDoc = docenti.IdDoc
				WHERE lezionifisse.IdLab = $id ORDER BY lezionifisse.Giorno, lezionifisse.IdDoc";
				
		$query = mysqli_query($link, $sql);
		$lezioni = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return $lezioni;
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getTodayLezioni()
	{
		global $link;
		$giorno = date('Y-m-d');
		$sql = "SELECT lab.laboratorio, CONCAT(docenti.Cognome, ' ', docenti.Nome) as docente, Ora, classi.Classe FROM lezioni
				JOIN lab ON lezioni.IdLab = lab.IdLab
				JOIN docenti ON lezioni.IdDoc = docenti.IdDoc
				JOIN classi ON lezioni.IdClasse = classi.IdClasse
				WHERE lezioni.Giorno = '".$giorno."'";
				
		$query = mysqli_query($link, $sql);
		$pre = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		global $link;
		$sql = "SELECT lab.laboratorio, CONCAT(docenti.Cognome, ' ', docenti.Nome) as docente, Ora, classi.Classe FROM lezionifisse
				JOIN lab ON lezionifisse.IdLab = lab.IdLab
				JOIN docenti ON lezionifisse.IdDoc = docenti.IdDoc
				JOIN classi ON lezionifisse.IdClasse = classi.IdClasse
				WHERE lezionifisse.Giorno = '".date('w', strtotime($giorno))."'";
				
		$query = mysqli_query($link, $sql);
		$reg = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		$numPre = count($pre);
		$numReg = count($reg);
		
		$lezioniP = array();
		for($i = 0; $i < $numPre; $i++)
		{
			$ora = $pre[$i]['Ora'];
			
			if(!isset($lezioniP[$ora]))
			{
				$lezioniP[$ora] = array();
			}
			
			$lezioniP[$ora][] = $pre[$i]; 
		}
		
		$lezioniR = array();
		for($i = 0; $i < $numReg; $i++)
		{
			$ora = $reg[$i]['Ora'];
			
			if(!isset($lezioniR[$ora]))
			{
				$lezioniR[$ora] = array();
			}
			
			$lezioniR[$ora][] = $reg[$i]; 
		}
		
		return array("pre"=>$lezioniP, "reg"=>$lezioniR);
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getCurrentHourLezioni($ora)
	{
		global $link;
		$giorno = date('Y-m-d');
		$sql = "SELECT lab.laboratorio, CONCAT(docenti.Cognome, ' ', docenti.Nome) as docente, Ora, classi.Classe FROM lezioni
				JOIN lab ON lezioni.IdLab = lab.IdLab
				JOIN docenti ON lezioni.IdDoc = docenti.IdDoc
				JOIN classi ON lezioni.IdClasse = classi.IdClasse
				WHERE lezioni.Giorno = '".$giorno."' AND Ora = $ora ORDER BY lezioni.IdLab";
				
		$query = mysqli_query($link, $sql);
		$pre = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		$sql = "SELECT lab.laboratorio, CONCAT(docenti.Cognome, ' ', docenti.Nome) as docente, Ora, classi.Classe FROM lezionifisse
				JOIN lab ON lezionifisse.IdLab = lab.IdLab
				JOIN docenti ON lezionifisse.IdDoc = docenti.IdDoc
				JOIN classi ON lezionifisse.IdClasse = classi.IdClasse
				WHERE lezionifisse.Giorno = '".date('w', strtotime($giorno))."' AND Ora = $ora";
				
		$query = mysqli_query($link, $sql);
		$reg = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return array_merge($pre,$reg);
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getNextHourLezioni($ora)
	{
		global $link;
		$giorno = date('Y-m-d');
		$sql = "SELECT lab.laboratorio, CONCAT(docenti.Cognome, ' ', docenti.Nome) as docente, Ora, classi.Classe FROM lezioni
				JOIN lab ON lezioni.IdLab = lab.IdLab
				JOIN docenti ON lezioni.IdDoc = docenti.IdDoc
				JOIN classi ON lezioni.IdClasse = classi.IdClasse
				WHERE lezioni.Giorno = '".$giorno."' AND Ora = $ora ORDER BY lezioni.IdLab";
				
		$query = mysqli_query($link, $sql);
		$pre = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		$sql = "SELECT lab.laboratorio, CONCAT(docenti.Cognome, ' ', docenti.Nome) as docente, Ora, classi.Classe FROM lezionifisse
				JOIN lab ON lezionifisse.IdLab = lab.IdLab
				JOIN docenti ON lezionifisse.IdDoc = docenti.IdDoc
				JOIN classi ON lezionifisse.IdClasse = classi.IdClasse
				WHERE lezionifisse.Giorno = '".date('w', strtotime($giorno))."' AND Ora = $ora ORDER BY lezionifisse.IdLab";
				
		$query = mysqli_query($link, $sql);
		$reg = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return array_merge($pre,$reg);
	}
	
	// ***********************************************************************************************************************************************************************************************
	
	public function getNumOfLezioniP()
	{
		global $link;
		$giorno = date('Y-m-d');
		
		$sql = "SELECT COUNT(*) as num FROM lezioni WHERE Giorno = '$giorno'";
		$query = mysqli_query($link, $sql);
		$num = mysqli_fetch_assoc($query);
		
		return $num['num'];
	}
	
	public function getNumOfLezioniR()
	{
		global $link;
		$giorno = date('Y-m-d');
		
		$sql = "SELECT COUNT(*) as num FROM lezionifisse WHERE Giorno = '".date('w',strtotime($giorno))."'";
		$query = mysqli_query($link, $sql);
		$num = mysqli_fetch_assoc($query);
		
		return $num['num'];
	}
	
	// ************************************************************************************************************************************************************************************************
	
	public function editLezioneRegolare($Id, $docente, $classe, $giorno, $ora, $lab, $q)
	{
		//if(!$this->possibleActionLezioniRegolare($docente, $lab, $giorno, $ora, $classe, $Id))
		//{
			//error_log("sisisissi");
			//return false;
		//}
		
		global $link;
		$sql = "UPDATE lezionifisse SET Giorno = '$giorno', Ora = $ora, IdDoc = $docente, IdClasse = $classe WHERE IdFis = $Id";
		
		if(mysqli_query($link, $sql))
		{
			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		
		return false;
	}
	
}
