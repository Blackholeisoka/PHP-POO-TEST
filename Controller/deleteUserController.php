<?php
session_start();

require 'conn.php';
require 'deleteUserModel.php';

if(isset($_POST['delete_user'])){
    $current_id = $_POST['current_id'];
    $friend_id = $_POST['friend_id'];
    
    $deleteUser = new deleteUser($bdd, $current_id, $friend_id);
    $result = $deleteUser->deleteUserAction();
    
    echo $result === true ? 'Utilisateur supprimer avec succès' : "Erreur lors de la suppréssion de l'utilisateur";
}
?>