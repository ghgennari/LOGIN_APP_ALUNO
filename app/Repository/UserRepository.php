<?php
namespace App\Repository;

use App\Database\Database;
use App\Model\User;
use PDO;

class UserRepository{
    private PDO $db;

    public function __construct()
    {
        $this -> db = Database::connect();
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM user WHERE email = :email"); 
        //usar os :email em vez de $email, faz com que crie um marcador no email
        $stmt -> execute (['email' => $email]);
        $data = $stmt->fetch();
        if(!$data){
            return null;
        }

        return new User($data['id'],$data['email'],$data['password']);
    }


}