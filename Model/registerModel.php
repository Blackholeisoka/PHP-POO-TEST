<?php
require 'conn.php';
session_start();

class registerNewUser
{
    private PDO $bdd;
    public string $firstname;
    public string $lastname;
    public string $email;
    private string $password;

    public function __construct(PDO $bdd, $firstname, $lastname, $email, $password)
    {
        $this->bdd       = $bdd;
        $this->firstname = $firstname;
        $this->lastname  = $lastname;
        $this->email     = $email;
        $this->password  = $password;
    }

    public function setPassword($password)
    {
        $this->password = $password;
    }

    public function getPassword($password)
    {
        return $this->password;
    }

    public function verification($firstname, $lastname, $email, $password): bool
    {
        try {
            $request = 'INSERT INTO USERS (firstname, lastname, email, password) VALUE(:firstname, :lastname, :email, :password)';

            $stmt = $this->bdd->prepare($request);
            $stmt->bindParam(':firstname', htmlspecialchars($this->firstname));
            $stmt->bindParam(':lastname', htmlspecialchars($this->lastname));
            $stmt->bindParam(':email', htmlspecialchars($this->email));

            $passwordHash = password_hash(getPassword($password), PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $passwordHash);

            if ($stmt->execute()) {
                return true;
            }

        } catch (PDOException $e) {
            $errorCode = $e->errorInfo[1];

            if ($errorCode === 1062) {
                return 'Cette adresse e-mail est déjà utilisée';
            }

            return ($errorCode >= 2000) ? 'Erreur serveur, veuillez réessayer plus tard' : "Erreur lors de l'ajout de l'utilisateur";
        }
    }

    public function add_user($firstname, $lastname, $email)
    {
        $_SESSION['id']        = (int) $user['id'];
        $_SESSION['login']     = true;
        $_SESSION['firstname'] = $this->firstname;
        $_SESSION['lastname']  = $this->lastname;
        $_SESSION['email']     = $this->email;

        header("Location: ./index.php");
    }
}
