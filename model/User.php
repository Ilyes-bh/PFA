<?php
class User {
    public $id;
    public $nom;
    public $email;
    public $password;
    public $score;

    public function __construct($nom, $email, $password, $score ) {
        $this->nom = $nom;
        $this->email = $email;
        $this->password = $password;
        $this->score = $score;
    }
}
?>