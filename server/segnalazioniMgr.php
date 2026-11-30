<?php
	require_once "config.php";
	
class segnalazioniMgr
{
	public function inserisciSegnalazione($email, $problema)
	{
		global $link;
		
		$sql = "INSERT INTO segnalazioni (email, problema) VALUES ('$email', '$problema')";
		$query = mysqli_query($link, $sql);
		
		if(mysqli_affected_rows($link) >= 1)
		{
			return true;
		}
		return false;
	}
}