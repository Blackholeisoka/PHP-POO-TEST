<?php
session_start();

require 'conn.php';
require 'seeMessageModel.php';

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$link = $protocol . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$link_components = parse_url($link);
parse_str($link_components['query'], $param);

$current_id = $_SESSION['id'];
$friend_id = $param['receiver_id'];

$seeMessage = new seeMessage($bdd, $current_id, $friend_id);
$getMessageInDatabase = $seeMessage->getMessageInDatabase();

if($getMessageInDatabase){
    $showAllConversation = $seeMessage->showAllConversation();
    echo $showAllConversation ?? "Erreur lors de l'affichage de votre conversation";
} else{
    echo 'Erreur lors de la récupération des messages dans la base de données';
    exit(); 
}

?>