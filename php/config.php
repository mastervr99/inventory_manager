<?php

$connection = odbc_connect("Driver={IBM i Access ODBC Driver};System=PUB400;Uid=USER;Pwd=PASS;","","");
if (!$connection){
    die("Connexion échouée : " . odbc_errormsg());
}


?>