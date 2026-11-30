<?php
	require_once "config.php";
	
class notizieMgr
{
	public function getNotizie()
	{
		global $link;
		
		$sql = "SELECT * FROM notizie";
		$query = mysqli_query($link, $sql);
		$notizie = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return $notizie;
	}
}