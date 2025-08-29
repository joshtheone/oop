<?php
include './App/Models/User.php';

function views($path, $layout = 'app')
{
    ob_start();
    include './views/' . $path . '.php';
    $section = ob_get_clean();
    include  "./layout/" . $layout . ".php";
}

function authUser()
{
    if (!isset($_SESSION['user'])) {
        return new User();
    }

    $userId = $_SESSION['user']['id'];

    // get User Data
    $db = db();
    $sql = "SELECT id, name, email, role FROM users WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute([':id' => $userId]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $user = new User();
    $user->userDataFromArray($users[0]);
    return $user;
}

function isLogin()
{
    if (!isset($_SESSION['user'])) {
        return false;
    }
    return true;
}
