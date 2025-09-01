<?php
namespace App\Controller;
use App\Service\AuthService;

class AuthController{
    private AuthService $service;

    public function __construct()
    {
        $this->service = new AuthService();
    }

    public function handLeLogin():void{
        $email = $_POST['email'] ?? ''; //?? SERVE PARA FAZER UMA VERIFICAÇÃO
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)){
            echo "E-mail e senha são obritatórios.";
            return;
        }

        $isAuthenticated = $this -> service->login($email,$password);

        if ($isAuthenticated){
            echo "Login bem-sucedido";
        }else{
            echo "Credenciais invalidas";
        }

    }
}
