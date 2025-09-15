<?php

session_start();

require 'conn.php';
require 'addRequestModel.php';

if(isset($_POST['friend_to_add_id'])){
    $friend_to_add_id = $_POST['friend_to_add_id'];
    
    $addFriendRequest = new addFriendRequest();
    $addFriendRequest->bdd = $bdd;
    $addFriendRequest->current_id = $_SESSION['id'];
    $addFriendRequest->friend_to_add_id = $friend_to_add_id;
    
    $resultText = $addFriendRequest->addThisFriendRequest() === true 
    ? 'Utilisateur ajouté avec succès' : 'Échec de l’ajout de l’utilisateur';
    
    echo $resultText;
}
?>