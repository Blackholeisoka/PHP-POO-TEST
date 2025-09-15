<?php
require 'conn.php';
session_start();

class seeMessage{
    private PDO $bdd;
    public int $current_id;
    public int $friend_id;
    private string $data;

    public function __construct(PDO $bdd, $current_id, $friend_id) {
        $this->bdd = $bdd;
        $this->current_id = $current_id;
        $this->friend_id = $friend_id;
    }

    public function getMessageInDatabase($current_id, $friend_id): array|false {
        $request = 'SELECT m.sender_id, m.receiver_id, m.content, m.created_at,
        u.firstname AS sender_firstname, u.lastname AS sender_lastname, FROM messages m
        JOIN user u ON m.sender_id = u.id WHERE (m.sender_id = :sender_id AND m.receiver_id = :receiver_id)
        OR (m.sender_id = :receiver_id AND m.receiver_id = :sender_id) ORDER BY m.created_at ASC';
            
        $stmt = $this->bdd->prepare($request);
        $stmt->bindParam(':current_id', $this->current_id, PDO::PARAM_INT);
        $stmt->bindParam(':friend_id', $this->friend_id, PDO::PARAM_INT);
            
        $stmt->execute();
        $message = $stmt->fetch(PDO:FETCH_ASSOC);
            
        return $message ? $message : false;
    }

    public function showAllConversation($data): string|false {
        $this->message = $data;
        $output = '';
        foreach ($this->message as $msg) {
            $output = '<div class="message ' . (($msg['sender_id'] === $this->current_id) ? "you" : "friend") . '">
            <img src="https://earlylearningnetwork.unl.edu/wp-content/uploads/2018/08/no-pic.jpeg" alt="">
            <p>' . ($msg['sender_id'] === $this->current_id) ? 'you' : $msg['sender_firstname'] . $msg['sender_lastname'] . '</p>
            <div class="text">
                <p>' . $msg['content'] . '</p>
                <small>' . $msg['created_at'] . '</small>
            </div>
        </div>';
        };

        return !empty($output) ? $output : false;
    }
}
?>