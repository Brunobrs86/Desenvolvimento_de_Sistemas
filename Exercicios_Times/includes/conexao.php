<?php

    $host = "127.0.0.1";
    $user = "root";
    $porta = "3306";
    $password = "Bruno141608";
    $db = "time";


    $conexao = new PDO(
        'mysql:host='.$host.';
        port='.$porta.';
        dbname='.$db,
        $user,
        $password);

?>