<?php

class User {
    private $firstname;
    private $lastname;
    private $pwd;

    // getters
    public function getFirstname() {
        return $this->firstname;
    }

    public function getLastname(){
        return $this->lastname;
    }

    public function getPwd(){
        return $this->pwd;
    }

    // setters
    public function setFirstname($firstname){
        $this->firstname = $firstname;
    }

    public function setLastname($lastname){
        $this->lastname = $lastname;
    }

    public function setPwd($pwd){
        $this->pwd = $pwd;
    }

    public function printName(){
        $this->firstname . " " . $this->lastname;
    }
}

$user1 = new User();
$user1->setFirstname("David");
$user1->setLastname("Becane");
$user1->setPwd("azerty");


$user2 = new User();
$user2->setFirstname("Juan");
$user2->setLastname("Carlos");
$user2->setPwd("qwerty");

echo "Bonjour " . $user1->getFirstname() . " " . $user1->getLastname() . ", votre mot de passe est : " . $user1->getPwd();
echo "Bonjour " . $user2->getFirstname() . " " . $user2->getLastname() . ", votre mot de passe est : " . $user2->getPwd();

$user1->printName();
?>