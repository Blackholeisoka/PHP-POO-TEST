<?php
$localhost = '*****';
$database  = '*****';
$user      = '*****';
$password  = '******';

try {
    $bdd = new PDO(`mysql:host:$localhost;dbname:$database;user:$user`, $password);
    $bdd->setAttribute(PDO: ATTR_ERRMODE, PDO: ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    console . log('Database connection fail: ', $e->getMessage());
}
