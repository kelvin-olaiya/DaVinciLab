<?php
	require_once "config.php";

class FestivitaMgr
{
	public function createFestivita($nome, $inizio, $fine)
	{
		global $link;
		$sql = "INSERT INTO festivita (nomeFestivita, inizio, fine) VALUES ('$nome', '$inizio', '$fine')";

		if(mysqli_query($link, $sql))
		{
			return true;
		}

		return false;
	}

	public function getFestivita()
	{
		global $link;
		$sql = "SELECT IdFestivita, nomeFestivita, inizio, fine FROM festivita";
		$query = mysqli_query($link, $sql);

		$festivita = mysqli_fetch_all($query, MYSQLI_ASSOC);

		return $festivita;
	}

	public function udpateFestivita($idFestivita, $nomeFestivita, $inizio, $fine)
	{
		global $link;
		$sql = "UPDATE festivita SET nomeFestivita='$nomeFestivita', inizio='$inizio', fine='$fine' WHERE IdFestivita = $idFestivita";

		if(mysqli_query($link, $sql))
		{
			return true;
		}

		return false;
	}

	public function deleteFestivita($idFestivita)
	{
		global $link;
		$sql = "DELETE FROM festivita WHERE IdFestivita = $idFestivita";

		if(mysqli_query($link, $sql))
		{
			return true;
		}

		return false;
	}

}