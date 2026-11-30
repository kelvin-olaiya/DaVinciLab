<?php 
	require_once "config.php";
	
class laboratoriMgr
{	
	public function getLaboratori()
	{
		global $link;
		
		$sql = "SELECT * FROM laboratori WHERE attivo = 1";
		$query = mysqli_query($link, $sql);
		
		$laboratori = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return $laboratori;
	}

	public function createLaboratorio($laboratorio)
	{
		global $link;
		
		$sql = "INSERT INTO laboratori (laboratorio, attivo) VALUES ('$laboratorio', 1)";

		if(mysqli_query($link, $sql))
		{

			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		return false;
	}

	public function updateLaboratorio($idLaboratorio, $laboratorio)
	{
		global $link;
		
		$sql = "UPDATE laboratori SET laboratorio = '$laboratorio' WHERE IdLaboratorio = $idLaboratorio";

		if(mysqli_query($link, $sql))
		{

			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		return false;
	}

	public function deleteLaboratorio($idLaboratorio)
	{
		global $link;
		
		$sql = "UPDATE laboratori SET attivo = 0 WHERE IdLaboratorio = $idLaboratorio";

		if(mysqli_query($link, $sql))
		{

			if(mysqli_affected_rows($link) >= 1)
			{
				return true;
			}
		}
		return false;
	}

	public function getLabNameById($id)
	{
		global $link;
		
		$sql = "SELECT laboratorio FROM laboratori WHERE IdLaboratorio = $id";
		$query = mysqli_query($link, $sql);
		
		$laboratorio = mysqli_fetch_assoc($query);
		
		return $laboratorio['laboratorio'];
	}
}