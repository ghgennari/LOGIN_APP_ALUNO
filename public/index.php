<?php
require_once __DIR__.'/../vendor/autoload.php';

use app\Controller\AuthController;

if ($_SERVER['REQUEST_METHOD']==='POST'){
    $controller = new AuthController();
    $controller -> handLeLogin();
}else{
?>
    <form method="POST" action="">
        <label for="email">Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label for="password">senha</label><br>
        <input type="passord" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
<?php
}