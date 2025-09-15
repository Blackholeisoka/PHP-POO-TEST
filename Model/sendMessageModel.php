<?php
require 'conn.php';
session_start();

class createMessage{
    private string $message;
    public int $current_id;
    public int $friend_id;

    public function __construct($current_id, $friend_id) {
        $this->current_id = $current_id;
        $this->friend_id = $friend_id;
    }

    public function setMessage($message){
        return $this->message = $message;
    }

    public function getMessage($message){
        return $this->message;
    }

    public function addMessageToDatabase($message, $current_id, $friend_id){
        $query = 'INSERT INTO TABLES MESSAGES (sender_id, receiver_id, content) VALUES (:sender_id, :receiver_id, :content)';
        $bdd->prepare($query);
        
        $bdd->bindParam(':sender_id', $this->current_id, PDO::PARAM_INT);
        $bdd->bindParam(':receiver_id', $this->friend_id, PDO::PARAM_INT);
        $bdd->bindParam(':content', getMessage());
        
        return $bdd->execute() ? true : "Erreur lors de l’envoi du message";
    }
}
?>