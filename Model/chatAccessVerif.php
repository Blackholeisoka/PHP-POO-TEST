<?php
require 'conn.php';
session_start();

function chatAccessVerif(){
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
    $link = $protocol . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    $link_components = parse_url($link);
    parse_str($link_components['query'], $param);
    
    $query = 'SELECT f.status 
              FROM friendships f 
              WHERE (f.sender_id=:sender_id AND f.receiver_id=:receiver_id)
                 OR (f.sender_id=:receiver_id AND f.receiver_id=:sender_id)';
    
    $stmt = $bdd->prepare($query);
    $stmt->bindParam(':sender_id', $param['current_id'], PDO::PARAM_INT);
    $stmt->bindParam(':receiver_id', $param['receiver_id'], PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $status = $result !== false;

    if($param['current_id'] !== $_SESSION['id'] || !$status){
        header('Location: ./index.html');
        exit();
    }
}
?>