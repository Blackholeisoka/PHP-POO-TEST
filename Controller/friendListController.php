<?php
session_start();

require 'conn.php';
require 'friendListModel.php';

$current_id = $_SESSION['id'];

$getUserFriendList = new getUserFriendList($bdd, $current_id);
$getUserFriendMessage = $getUserFriendList->getUserFriendMessage();

if($getUserFriendMessage){
    $getFriendMessageStructure = $getUserFriendList->getFriendMessageStructure();
    $result = $getFriendMessageStructure ?? "Erreur lors de l'affichage de votre liste d'amis";

    echo $result;
} else{
    echo 'Erreur lors de la récupérations des utilisateurs dans la base de données';
    exit();
}
?>