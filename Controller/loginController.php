<?php
session_start();

require 'conn.php';
require 'loginModel.php';

if(isset($_SESSION['login'])){
    header('Location: ./index.php');
    exit();
}

if(isset($_POST['login_user'])){
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $login = new registerNewUser($bdd, $firstname, $lastname, $email, $password);
    $verification = $login->verification();
    $result = $verification === true ? $login->add_user() : $verification;
    
    echo $result;
}
?>