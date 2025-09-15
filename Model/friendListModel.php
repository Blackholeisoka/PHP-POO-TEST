<?php
session_start();

class friendList{
    public int $current_id;
    public array $userList; 
    private PDO $bdd;

    public function __construct(PDO $bdd, $current_id) {
        $this->current_id = $current_id;
        $this->bdd = $bdd;
    }   

    public function getUserFriendList(): array|false {
        $query = "SELECT u.firstname, u.lastname, u.id 
                FROM friendships f 
                JOIN user u ON f.friends_id = u.id 
                WHERE f.status = 'accepter' AND f.user_id = :current_id";
        
        $stmt = $this->bdd->prepare($query);
        $stmt->bindParam(':current_id', $this->current_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $userList = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if ($userList) {
            $this->userList = $userList;
            return $userList;
        }
        return false;
    }


    public function getUserFriendMessage(array $friend_ids): array|false {
        $content = [];
        
        foreach($friend_ids as $fid) {
            $query = "SELECT m.content 
                    FROM messages m 
                    WHERE m.user_id = :friend_id 
                    ORDER BY m.id DESC 
                    LIMIT 1"; 
            $stmt = $this->bdd->prepare($query);
            $stmt->bindParam(':friend_id', $fid, PDO::PARAM_INT);
            $stmt->execute();
            
            $friend_content = $stmt->fetch(PDO::FETCH_ASSOC);
            $content[$fid] = $friend_content ? $friend_content['content'] : 'Envoyer votre premier message pour discuter'; 
        }

        return !empty($content) ? $content : false;
    }


    public function getFriendMessageStructure(): string|false {
        if (empty($this->userList)) return false;

        $friendList = '';
        foreach($this->userList as $friend) {
            $friendList .= '<div class="container_friends">
                <div class="container_friends-profil">
                    <button data-id_to_delete="'. $friend['id'] .'">Supprimer</button>
                    <div class="picture">
                        <img src="https://earlylearningnetwork.unl.edu/wp-content/uploads/2018/08/no-pic.jpeg" alt="">
                    </div>
                    <div>
                        <div class="name">'. htmlspecialchars($friend['firstname'] . ' ' . $friend['lastname']) .'</div>
                        <div class="last_message" style="color: #2a2a2a;">Tu as révisé ton contrôle de maths ?</div>
                    </div>
                    <button>
                        <a style="text-decoration: none; color: black;" href="./chat.html?sender_id='. $friend['id'] .'&receiver_id='. $this->current_id .'">Discussion</a>
                    </button>
                </div>
            </div>';
        }

        return $friendList;
    }
}
?>