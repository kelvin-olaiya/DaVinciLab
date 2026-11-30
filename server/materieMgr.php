<?php 
	require_once "config.php";
	
class materieMgr
{
	public function getMaterie()
	{
		global $link;
		$sql = "SELECT * FROM materie";
	
		$query = mysqli_query($link, $sql);
		
		$classi = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return $classi;
	}

	public function createMateria($materia)
	{
		global $link;

		$sql = "INSERT INTO materie (materia) VALUES ('$materia')";
		if(mysqli_query($link, $sql))
		{
			return true;
		}
	}
	
	public function updateMateria($idMateria, $materia)
	{
		global $link;

		$sql = "UPDATE materie SET materia = '$materia' WHERE IdMateria = $idMateria";
		
		if(mysqli_query($link, $sql))
		{
			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		return false;

	}

	
	public function deleteMateria($idMateria)
	{
		global $link;
		$sql = "DELETE FROM materie WHERE IdMateria = $idMateria";
		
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