<?php
session_start();

require 'conn.php';
require 'sendMessageModel.php';

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$link = $protocol . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$link_components = parse_url($link);
parse_str($link_components['query'], $param);

if(isset($_POST['send_message'])){
    $message = $_POST['message'];
    $current_id = $param['current_id'];
    $friend_id = $param['friend_id'];
};

$createMessage = new createMessage($bdd, $message, $current_id, $friend_id);
$statut = $createMessage->addMessageToDatabase();

echo $statut;
?>