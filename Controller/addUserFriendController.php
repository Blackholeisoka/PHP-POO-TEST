<?php

session_start();

require 'conn.php';
require 'addRequestModel.php';

if(isset($_POST['add_user_friend'])){
    $friendToAdd_id = $_POST['friendToAdd_id'];
    
    $addUserFriend = new addUserFriend($bdd, $current_id, $friendToAdd_id);
    $setFriendRequest = $addUserFriend->setFriendRequest();
    
    $result = $setFriendRequest === true 
    ? "Demande utilisateur envoyer avec succès" : "Échec de la demande utilisateur";

    echo $result;
}
?>