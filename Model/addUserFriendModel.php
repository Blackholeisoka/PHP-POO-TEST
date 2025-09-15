<?php
session_start();

class addUserFriend{
    private PDO $bdd;
    public int $current_id;
    public int $friendToAdd_id;

    public function __construct(PDO $bdd, $current_id, $friendToAdd_id) {
        $this->bdd = $bdd;
        $this->current_id = $current_id;
        $this->friendToAdd_id = $friendToAdd_id;
    }

    function setFriendRequest(): bool{
        $query = 'UPDATE friendships 
        SET status="request" 
        WHERE (f.sender_id=:sender_id AND f.receiver_id=:receiver_id)
        OR (f.sender_id=:receiver_id AND f.receiver_id=:sender_id)';
        
        $stmt = $this->bdd->prepare($query);
        $stmt->bindParam(':sender_id', $this->current_id, PDO::PARAM_INT);
        $stmt->bindParam(':receiver_id', $this->friendToAdd_id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
?>