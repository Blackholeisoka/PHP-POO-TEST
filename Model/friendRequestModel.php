<?php
session_start();

class FriendRequest{
    private PDO $bdd;
    public string $current_id;

    public function __construct(PDO $bdd, $current_id) {
        $this->bdd = $bdd;
        $this->current_id = $current_id;
    }

    function showFriendRequest(): string|bool{
        $query = 'SELECT * FROM users INNER JOIN friendships WHERE receiver_id=:receiver_id AND status="request"';
        
        $stmt = $this->bdd->prepare($query);
        $stmt->bindParam(':receiver_id', $this->current_id);

        $stmt->execute();
        $results = $stmt->fetch(PDO:FETCH_ASSOC);
        
        $output = '';
        foreach($results as $result){
            $output = '<div class="container_user-request">
                <p data-id="'. $result['id']  .'">' . $msg['sender_firstname'] . $msg['sender_lastname'] . ' vous à envoyer une demande <button>Accepter</button></p>
            </div>';
        }

        return !empty($output) ? $output : false;
    }
}
?>