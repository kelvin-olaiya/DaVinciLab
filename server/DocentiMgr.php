<?php
	require_once "config.php";

class DocentiMgr
{
	public function esisteDocente($username)
	{
		global $link;

		$sql = "SELECT * FROM docenti WHERE username = '$username'";
		$query = mysqli_query($link, $sql);
		
		return mysqli_num_rows($query);
	}
	
	public function getDocenti($idDocente = 0, $nome = "", $cognome = "", $idMateria = 0, $username = "")
	{
		global $link;

		$sql = "SELECT docenti.IdDocente, CONCAT(docenti.cognome,' ', docenti.nome) as docente, docenti.nome, docenti.cognome, materie.materia, docenti.idMateria, docenti.username, docenti.email FROM docenti

			JOIN materie ON docenti.idMateria = materie.IdMateria ";

		$filters = array();

		if($idDocente > 0)
		{
			$filters[] = " docenti.IdDocente = $idDocente ";
		}

		if($nome > "")
		{
			$filters[] = " docenti.nome = '$nome' ";
		}

		if($cognome > "")
		{
			$filters[] = " docenti.cognome = '$cognome' ";
		}

		if($idMateria > 0)
		{
			$filters[] = " docenti.idMateria = $idMateria ";
		}

		if($username > "")
		{
			$filters[] = " docenti.username = '$username' ";
		}

		if(count($filters) > 0)
		{
			$sql.= " WHERE ";
		}

		for($i = 0; $i < count($filters); $i++)
		{
			if($i != 0)
			{
				$sql.= " AND ";
			}

			$sql.= $filters[$i];
		}

		$sql .= " AND attivo = 1 ";

		$sql.= " ORDER BY docenti.cognome ASC, docenti.nome DESC";

		$query = mysqli_query($link, $sql);
	
		$docenti = mysqli_fetch_all($query, MYSQLI_ASSOC);
	
		return $docenti;
	}

	public function createDocente($nome, $cognome, $idMateria, $username = "")
	{
		global $link;
		
		$Nome = str_split($nome);
		$iniziale = $Nome[0];
		
		if(!$username > "")
		{
			$username ="doc.". str_replace(" ", "", strtolower($cognome)).".".strtolower($iniziale);
		}
		
		$nome = ucwords(strtolower($nome));
		$cognome = ucwords(strtolower($cognome));
		
		$sql = "INSERT INTO docenti (cognome, nome, idMateria, username, attivo) 
				VALUES ('$cognome', '$nome', $idMateria, '$username', 1)";
				
		if(mysqli_query($link, $sql))
		{
			return true;
		}
		
		return false;
	}
	
	public function updateDocente($idDocente, $nome, $cognome, $idMateria, $username, $email)
	{
		global $link;
		
		$sql = "UPDATE docenti SET cognome='$cognome', nome='$nome', idMateria=$idMateria, username='$username', email='$email' WHERE IdDocente = $idDocente";

		if(mysqli_query($link, $sql))
		{

			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		return false;
	}

	public function deleteDocente($idDocente)
	{
		global $link;
		
		
		$sql = array();

		$sql[] = "DELETE FROM lezioniRegolari WHERE idDocente = $idDocente";
		
		foreach($sql as $sq)
		{
			$query = mysqli_query($link, $sq);
		}
		
		$sql = "UPDATE docenti SET attivo=0 WHERE IdDocente = $idDocente";
				
		if(mysqli_query($link, $sql))
		{
			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}

		return false;
	}
	
	public function getNumOfDoc()
	{
		global $link;
		
		$sql = "SELECT COUNT(*) as num FROM docenti WHERE attivo = 1";
		$query = mysqli_query($link, $sql);
		$num = mysqli_fetch_assoc($query);
		
		return $num['num'];
	}
	
	
}