 <?php
	require_once "config.php";
	
class classiMgr
{
	public function getClassi($idIndirizzo=0, $anno=0)
	{
		global $link;
		
		$sql = "SELECT  classi.IdClasse, classi.classe, indirizziDiStudio.indirizzo, indirizziDiStudio.IdIndirizzo, classi.anno FROM classi
		JOIN indirizziDiStudio ON indirizziDiStudio.IdIndirizzo = classi.idIndirizzo ";

		$filters = array();
		
		if($idIndirizzo > 0)
		{
			$filters[] = " classi.idIndirizzo = $idIndirizzo";
		}
		
		if($anno > 0)
		{
			$filters[] = " classi.anno = $anno";
		}

		if(count($filters) > 0)
		{
			$sql .= " WHERE ";
			for($i = 0; $i < count($filters); $i++)
			{
				if($i>0)
				{
					$sql .= " AND ";
				}

				$sql.= $filters[$i];
			}
		}

		$sql .= " ORDER BY classi.anno, classi.idIndirizzo, classi.classe";
		
		$query = mysqli_query($link, $sql);
		
		$classi = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return $classi;
	}
	
	public function getClassiForPrenotazione()
	{
		global $link;
		
		$sql = "SELECT  IdClasse, classe FROM classi ORDER BY anno ASC, idIndirizzo ASC, classe ASC";
		$query = mysqli_query($link, $sql);
		
		$classi = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return $classi;
	}
	
	public function getIndirizziStudio()
	{
		global $link;
		
		$sql = "SELECT * FROM indirizziDiStudio";
		$query = mysqli_query($link, $sql);
		
		$indirizziDiStudio = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return $indirizziDiStudio;
	}
	
	public function createClasse($classe, $idIndirizzo, $anno)
	{
		global $link;
		
		$sql = "INSERT INTO classi (classe, idIndirizzo, anno) VALUES ('$classe', $idIndirizzo, $anno)";
		if(mysqli_query($link, $sql))
		{
			return true;
		}
		
		return false;
	}
	
	public function updateClasse($id, $classe, $idIndirizzo, $anno)
	{
		global $link;
		
		$sql = "UPDATE classi SET classe='$classe', idIndirizzo=$idIndirizzo, anno=$anno WHERE IdClasse = $id";
		if(mysqli_query($link, $sql))
		{
			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		
		return false;
	}
	
	public function deleteClasse($id)
	{
		global $link;
		
		$sql1 = "DELETE FROM lezioni WHERE idClasse = $id";
		$sql2 = "DELETE FROM lezioniRegolari WHERE idClasse = $id";
		
		$sql = array($sql1, $sql2);
		
		foreach($sql as $sq)
		{
			$query = mysqli_query($link, $sq);
		}
		
		$sql = "DELETE FROM classi WHERE IdClasse=$id";
		if(mysqli_query($link, $sql))
		{
			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		
		return false;
	}
	public function getNumOfClass()
	{
		global $link;
		
		$sql = "SELECT COUNT(*) as num FROM classi";
		$query = mysqli_query($link, $sql);
		$num = mysqli_fetch_assoc($query);
		
		return $num['num'];
	}	
}