<?php
	require_once "config.php";
	require_once "DocentiMgr.php";
	
	$docentiMgr = new DocentiMgr();


class userMgr
{
	private function adLogin($username, $password)
	{
		$ad = ldap_connect(LDAP_server, LDAP_port);
		if(ldap_bind($ad,LDAP_user,LDAP_pass))
		{
		    //la ricerca deve essere fatta a partire dal gruppo Docenti
			$base_dn = "OU=STUDENTI,DC=davinci,DC=jesi,DC=local";

			$risultati = ldap_search($ad,$base_dn,"(cn=$username)");
			$righe = ldap_get_entries($ad,$risultati);
			//print print_r($righe[0]['sn'][0]." ".$righe[0]['givenname'][0], 1);
			//print print_r($righe, 1);

			if($righe['count'] == 1)
			{	
				$user = $username."@davinci";

				if(ldap_bind($ad, $user, $password))
				{
					return $righe[0];
				}

				return false;
			}
		}
	}

	public function login($username, $password)
	{
		global $docentiMgr;
		global $link;
		
		$row = $this->adLogin($username, $password);
		if(!$row)
		{
			return false;
		}
		
		if(!$docentiMgr->esisteDocente($username))
		{
			//return false;
			$docentiMgr->createDocente($row['givenname'][0], $row['sn'][0], 0, $username);
		}

		$sql = "SELECT cognome, nome, IdDocente FROM docenti WHERE username = '".$username."' AND attivo != 0 LIMIT 1";

		$query = mysqli_query($link, $sql);

		$user = mysqli_fetch_all($query, MYSQLI_ASSOC);
		
		return $user;
	}

	public function login_admin($username, $password)
	{
		global $link;

		$sql = "SELECT password FROM adminUsers WHERE username = '$username' LIMIT 1";

		$query = mysqli_query($link, $sql);
		$adminUser = mysqli_fetch_assoc($query);

		if($adminUser['password'] != $password)
		{
			return false;
		}

		$sql = "SELECT cognome, nome, IdAdmin FROM adminUsers WHERE username = '$username' AND password = '$password' LIMIT 1";
		$query = mysqli_query($link, $sql);
		$adminUser = mysqli_fetch_all($query, MYSQLI_ASSOC);

		return $adminUser;
	}

	public function getInfoFromLdapLogin()
	{
		$ad = ldap_connect("10.10.1.26", 389);

		ldap_bind($ad,"","");
		//la ricerca deve essere fatta a partire dal gruppo Docenti
		$base_dn = "OU=DOCENTI,DC=davinci,DC=jesi,DC=local";

		$risultati = ldap_search($ad,$base_dn,"(cn=*)");
		$righe = ldap_get_entries($ad,$risultati);


		//ho bisogno di Nome, Cognome e Username ANCHE BASE DN (in caso)


		//echo "<pre>".print_r($righe, 1)."</pre>";
		return $righe;

		//$sr = ldap_search($ad, 'CN=STUDENTI,DC=local,DC=jesi,DC=davinci');
	}
}
