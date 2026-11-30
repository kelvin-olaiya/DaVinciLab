<?php

$ad = ldap_connect("ip", 23389);
if(ldap_bind($ad,"",""))
{
    echo "Connesso!!";
}

//la ricerca deve essere fatta a partire dal gruppo Docenti
$base_dn = "OU=DOCENTI,DC=davinci,DC=jesi,DC=local";

$risultati = ldap_search($ad,$base_dn,"(cn=*)");
$righe = ldap_get_entries($ad,$risultati);

//ho bisogno di Nome, Cognome e Username ANCHE BASE DN (in caso)



print("<pre>".print_r($righe, true)."</pre>");

$sr = ldap_search($ad, 'CN=STUDENTI,DC=local,DC=jesi,DC=davinci');
?>
