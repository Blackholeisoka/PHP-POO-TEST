<?php
session_start();

require 'conn.php';
require 'friendRequestModel.php';

$current_id = $_SESSION['id'];

$friendRequest = new FriendRequest($bdd, $current_id);
$showFriendRequest = $friendRequest->showFriendRequest();

echo $showFriendRequest ?? "Erreur lors de l'affichage des requêtes / demandes utilisateurs";
?>