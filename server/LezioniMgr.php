<?php 
	// CRUD
    //-----------------------------------------------
	// Verbi:
	// 		C reate -> create;
	// 		R ead -> get;
	// 		U pdate -> update;
	// 		D elete -> delete;
	//-----------------------------------------------


	// Manager delle lezioni

	// Lezioni Prenotate -> LezioneP; Lezioni Regolari -> LezioneR

	class LezioniMgr
	{
		public function getLezioniByIdDocente($idDocente, $perTabella = false, $past = false)
		{
			$lezioniP = $this->getLezioniP(0,$idDocente,0,0,0,0,$past);
			$lezioniR = $this->getLezioniR(0,$idDocente);

			if($perTabella)
			{
				$lezioniP = organizzaLezioni($lezioniP);
				$lezioniR = organizzaLezioni($lezioniR);
			}

			return array("prenotate"=>$lezioniP, "regolari"=>$lezioniR);
		}

		public function getLezioniByIdClasse($idClasse, $perTabella = false, $past = false)
		{
			$lezioniP = $this->getLezioniP(0,0,$idClasse,0,0,$past);
			$lezioniR = $this->getLezioniR(0,0,$idClasse);

			if($perTabella)
			{
				$lezioniP = organizzaLezioni($lezioniP);
				$lezioniR = organizzaLezioni($lezioniR);
			}

			return array("prenotate"=>$lezioniP, "regolari"=>$lezioniR);
		}

		public function getLezioniByGiornoOrOra($giorno, $ora = 0, $perTabella = false, $past = false)
		{

			$lezioniP = $this->getLezioniP(0,0,0, $giorno, $ora, 0, $past);
			$lezioniR = $this->getLezioniR(0,0,0, date('w', strtotime($giorno)), $ora);

			if($perTabella)
			{
				$lezioniP = organizzaLezioni($lezioniP);
				$lezioniR = organizzaLezioni($lezioniR);
			}

			return array("prenotate"=>$lezioniP, "regolari"=>$lezioniR);
		}

		public function getLezioniByIdLaboratorio($idLaboratorio, $perTabella = false, $past)
		{
			$lezioniP = $this->getLezioniP(0,0,0,'',0,$idLaboratorio, $past);
			$lezioniR = $this->getLezioniR(0,0,0,0,0,$idLaboratorio, $past);

			if($perTabella)
			{
				$lezioniP = organizzaLezioni($lezioniP);
				$lezioniR = organizzaLezioni($lezioniR);
			}

			return array("prenotate"=>$lezioniP, "regolari"=>$lezioniR);
		}
		
		//-----------------------------CORE FUNCTIONS------------------------------------------
		public function createLezioneP($idDocente, $idClasse, $giorno, $ora, $idLaboratorio)
		{
			global $link;

			$sql = "INSERT INTO lezioni (idDocente, idClasse, giorno, ora, idLaboratorio) 
					VALUES ($idDocente, $idClasse, '$giorno', $ora, $idLaboratorio)";



			if(mysqli_query($link, $sql))
			{
				return true;
			}

			return false;
		}

		public function createLezioneR($idDocente, $idClasse, $giorno, $ora, $idLaboratorio)
		{
			global $link;
			$sql = "INSERT INTO lezioniRegolari (idDocente, idClasse, giorno, ora, idLaboratorio) 
					VALUES ($idDocente, $idClasse, '$giorno', $ora, $idLaboratorio)";

			if(mysqli_query($link, $sql))
			{
				return true;
			}

			return false;
		}

		//**********************************************************

		private function getLezioniP($id = 0, $idDocente = 0, $idClasse = 0, $giorno = '', $ora = 0, $idLaboratorio = 0, $past = false)
		{
			global $link;
			$sql = "SELECT lezioni.IdLezione, lezioni.idDocente, CONCAT(docenti.cognome, ' ', docenti.nome) AS docente, materie.materia, classi.classe, laboratori.laboratorio, giorno, ora FROM lezioni 
				JOIN docenti ON lezioni.idDocente = docenti.IdDocente
				JOIN materie ON docenti.idMateria = materie.IdMateria
				JOIN classi ON lezioni.idClasse = classi.IdClasse
				JOIN laboratori ON lezioni.idLaboratorio = laboratori.IdLaboratorio ";

			$filters = array();

			if($id > 0)
			{
				$filters[] = "lezioni.IdLezione = $id ";
			}

			if($idDocente > 0)
			{
				$filters[] = "lezioni.idDocente = $idDocente ";
			}

			if($idClasse > 0)
			{
				$filters[] = "lezioni.idClasse = $idClasse ";
			}

			if($giorno > '')
			{
				$filters[] = "lezioni.giorno = '$giorno' ";
			}

			if($ora > 0)
			{
				$filters[] = "lezioni.ora = $ora ";
			}

			if($idLaboratorio > 0)
			{
				$filters[] = "lezioni.idLaboratorio = $idLaboratorio ";
			}

			if(!$past)
			{
				$filters[] = "lezioni.giorno >= CURDATE()";
			}

			if(count($filters) > 0)
			{
				$sql .= " WHERE ";

				for($i = 0; $i < count($filters); $i++)
				{
					if($i != 0)
					{
						$sql .= " AND ";
					}

					$sql .= $filters[$i];
				}
			}



			$sql .= " ORDER BY giorno ASC, ora ASC";

			$query = mysqli_query($link, $sql);

			$lezioni = mysqli_fetch_all($query, MYSQLI_ASSOC);

			return $lezioni;
		}

		public function getLezioniR($id = 0, $idDocente = 0, $idClasse = 0, $giorno = 0, $ora = 0, $idLaboratorio = 0, $past = false)
		{
			global $link;
			$sql = "SELECT lezioniRegolari.IdLezioneRegolare, lezioniRegolari.idDocente, CONCAT(docenti.cognome, ' ', docenti.nome) AS docente, materie.materia, classi.classe, lezioniRegolari.idClasse, laboratori.laboratorio, lezioniRegolari.giorno, lezioniRegolari.ora,lezioniRegolari.inizio, lezioniRegolari.fine FROM lezioniRegolari 
				JOIN docenti ON lezioniRegolari.idDocente = docenti.IdDocente
				JOIN materie ON docenti.idMateria = materie.IdMateria
				JOIN classi ON lezioniRegolari.idClasse = classi.IdClasse
				JOIN laboratori ON lezioniRegolari.idLaboratorio = laboratori.IdLaboratorio ";

			$filters = array();

			if($id > 0)
			{
				$filters[] = "lezioniRegolari.IdLezioneRegolare = $id ";
			}

			if($idDocente > 0)
			{
				$filters[] = "lezioniRegolari.idDocente = $idDocente ";
			}

			if($idClasse > 0)
			{
				$filters[] = "lezioniRegolari.idClasse = $idClasse ";
			}

			if($giorno > 0)
			{
				$filters[] = "lezioniRegolari.giorno = '$giorno' ";
			}

			if($ora > 0)
			{
				$filters[] = "lezioniRegolari.ora = $ora ";
			}

			if($idLaboratorio > 0)
			{
				$filters[] = "lezioniRegolari.idLaboratorio = $idLaboratorio ";
			}

			if(!$past)
			{
				$oggi = date('w');

				$filters[] = "lezioniRegolari.giorno >= $oggi ";
			}

			if(count($filters) > 0)
			{
				$sql .= " WHERE ";

				for($i = 0; $i < count($filters); $i++)
				{
					if($i != 0)
					{
						$sql .= " AND ";
					}
					
					$sql .= $filters[$i];
				}
			}

			$sql .= " ORDER BY lezioniRegolari.giorno ASC, lezioniRegolari.ora ASC";

			$query = mysqli_query($link, $sql);

			$lezioniR = mysqli_fetch_all($query, MYSQLI_ASSOC);
			
			//print $sql;
			return $lezioniR;
			//return array();

		}

		//**********************************************************

		public function updateLezioneP($idLezione, $idClasse)
		{
			global $link;
			$sql = "UPDATE lezioni SET idClasse = $idClasse WHERE IdLezione = $idLezione";

			if(mysqli_query($link, $sql))
			{
				return true;
			}

			return false;
		}

		public function updateLezioneR($idLezioneR, $idDocente, $idClasse, $giorno, $ora)
		{
			global $link;
			$sql = "UPDATE lezioniRegolari SET idDocente = $idDocente, idClasse = $idClasse, giorno = '$giorno', ora = $ora WHERE IdLezioneRegolare = $idLezioneR";

			if(mysqli_query($link, $sql))
			{
				return true;
			}

			return false;
		}

		//**********************************************************

		public function deleteLezioneP($idLezione)
		{
			global $link;
			$sql = "DELETE FROM lezioni WHERE IdLezione = $idLezione";

			if(mysqli_query($link, $sql))
			{
				return true;
			}

			return false;
		}

		public function deleteLezioneR($idLezioneR)
		{
			global $link;
			$sql = "DELETE FROM lezioniRegolari WHERE IdLezioneRegolare = $idLezioneR";

			if(mysqli_query($link, $sql))
			{
				return true;
			}

			return false;
		}

		public function getNumOfLezioniP()
		{
			global $link;
			$giorno = date('Y-m-d');
			
			$sql = "SELECT COUNT(*) as num FROM lezioni WHERE giorno = '$giorno'";
			$query = mysqli_query($link, $sql);
			$num = mysqli_fetch_assoc($query);
			
			return $num['num'];
		}
		
		public function getNumOfLezioniR()
		{
			global $link;
			$giorno = date('Y-m-d');
			
			$sql = "SELECT COUNT(*) as num FROM lezioniRegolari WHERE giorno = '".date('w',strtotime($giorno))."'";
			$query = mysqli_query($link, $sql);
			$num = mysqli_fetch_assoc($query);
			
			return $num['num'];
		}

		public function getYearLimit()
		{
			global $link;

			$sql = "SELECT * FROM annoScolastico WHERE variabile IN ('inizioAnno', 'fineAnno')";

			$query = mysqli_query($link, $sql);

			$dati = array();
			while ($row = mysqli_fetch_assoc($query))
			{
				$dati[$row['variabile']] = dateForClient($row['valore']);
			}

			return $dati;
		}
		
		public function liberaLezioneRegolare($idLezione, $giorno)
		{
			global $link;
			$sql = "INSERT INTO noLezioneRegolare (giorno, idLezioneRegolare) VALUES ('$giorno',$idLezione)";
			
			return mysqli_query($link, $sql);
		}
		
		public function riprendiLezioneRegolare($id)
		{
			global $link;
			$sql = "DELETE FROM noLezioneRegolare WHERE id = $id";
			
			return mysqli_query($link, $sql);
		}
		
		public function getLezioniCedute($idLaboratorio = 0)
		{
			global $link;
			$sql = "SELECT nlr.*, lr.ora, lr.idLaboratorio FROM noLezioneRegolare as nlr
					JOIN lezioniRegolari as lr ON lr.IdLezioneRegolare = nlr.idLezioneRegolare";
			
			if($idLaboratorio > 0)
			{
				$sql .= " WHERE lr.IdLaboratorio = $idLaboratorio";
			}
			
			$query = mysqli_query($link, $sql);
			$rows = mysqli_fetch_all($query, MYSQLI_ASSOC);
			
			$lezioniCedute = array();
			
			if($idLaboratorio > 0)
			{
				foreach($rows as $l)
				{
					if(!isset($lezioniCedute[$l['giorno']]))
					{
						$lezioniCedute[$l['giorno']] = array();
					}
				
					if(!isset($lezioniCedute[$l['giorno']][$l['ora']]))
					{
						$lezioniCedute[$l['giorno']][$l['ora']] = array();
					}
				
					$lezioniCedute[$l['giorno']][$l['ora']] = $l;
				}
			}
			else
			{
				foreach($rows as $l)
				{
					if(!isset($lezioniCedute[$l['idLaboratorio']]))
					{
						$lezioniCedute[$l['idLaboratorio']] = array();
					}
					if(!isset($lezioniCedute[$l['idLaboratorio']][$l['giorno']]))
					{
						$lezioniCedute[$l['idLaboratorio']][$l['giorno']] = array();
					}
				
					if(!isset($lezioniCedute[$l['idLaboratorio']][$l['giorno']][$l['ora']]))
					{
						$lezioniCedute[$l['idLaboratorio']][$l['giorno']][$l['ora']] = array();
					}
				
					$lezioniCedute[$l['idLaboratorio']][$l['giorno']][$l['ora']] = $l;
				}
			}
			
			return $lezioniCedute;
		}
	}

	
