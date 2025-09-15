<?php

class deleteUser{
    private PDO $bdd;
    public int $current_id;
    public int $friend_id;

    public function __construct(PDO $bdd, $current_id, $friend_id) {
        $this->bdd = $bdd;
        $this->current_id = $current_id;
        $this->friend_id = $friend_id;
    }

    public function deleteUserAction(): bool {
        $query = 'UPDATE friendships 
        SET status="pending" 
        WHERE (f.sender_id=:sender_id AND f.receiver_id=:receiver_id)
        OR (f.sender_id=:receiver_id AND f.receiver_id=:sender_id)';
        
        $stmt = $this->bdd->prepare($query);
        $stmt->bindParam(':sender_id', $this->current_id, PDO::PARAM_INT);
        $stmt->bindParam(':receiver_id', $this->friend_id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
?>