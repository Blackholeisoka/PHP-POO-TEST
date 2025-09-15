<?php
class addFriendRequest {
    private PDO $bdd;
    public int $current_id;
    public int $friend_to_add_id;

    public function __construct(PDO $bdd, int $current_id, int $friend_to_add_id) {
        $this->bdd = $bdd;
        $this->current_id = $current_id;
        $this->friend_to_add_id = $friend_to_add_id;
    }

    public function addThisFriendRequest(): bool {
        $query = 'UPDATE friendships SET status = "add" 
        WHERE (sender_id = :sender_id AND receiver_id = :receiver_id)
        OR (sender_id = :receiver_id AND receiver_id = :sender_id)';
        
        $stmt = $this->bdd->prepare($query);
        $stmt->bindParam(':sender_id', $this->current_id, PDO::PARAM_INT);
        $stmt->bindParam(':receiver_id', $this->friend_to_add_id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
?>