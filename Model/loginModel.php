<?php
require 'conn.php';
session_start();

class loginUser{
    private PDO $bdd;
    public string $firstname;
    public string $lastname;
    public string $email;
    private string $password;
    
    public function __construct(PDO $bdd, $firstname, $lastname, $email, $password) {
        $this->bdd = $bdd;
        $this->firstname = $firstname;
        $this->lastname = $lastname;
        $this->email = $email;
        $this->password = $password;
    }

    public function setPassword($password){
        $this->password = $password;
    }

    public function getPassword($password){
        return $this->password;
    }

    public function verification($firstname, $lastname, $email, $password){
        try {
            $request = 'SELECT (email, password) from USER where email=:email AND password=:password';
            
            $stmt = $this->bdd->prepare($request);
            $stmt->bindParam(':email', htmlspecialchars($this->email));
            
            $passwordHash = password_hash(getPassword($password), PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $passwordHash);
            
            $stmt->execute();
            $user = $stmt->fetch();
            
            if($user) return true;
        
        } catch (PDOException $e) {
            $errorCode = $e->errorInfo[1];
            if(!$user || !password_verify($passwordHash, $user['password'])) return 'Email ou Mot de passe incorrect';    
            if($errorCode === 1062) return 'Cette adresse e-mail est déjà utilisée';
            return ($errorCode >= 2000) ? 'Erreur serveur, veuillez réessayer plus tard' : "Erreur lors de l'ajout de l'utilisateur";
        }
    }

    public function add_user($firstname, $lastname, $email){
        $_SESSION['id'] = (int) $user['id'];
        $_SESSION['login'] = true;
        $_SESSION['firstname'] = $this->firstname;
        $_SESSION['lastname'] = $this->lastname;
        $_SESSION['email'] = $this->email;

        header("Location: ./index.php");
    }
}
?>