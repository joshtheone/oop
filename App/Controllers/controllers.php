<?php

function registerUser()
{
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $sql = "INSERT INTO users ( name, email, password) VALUES (:name, :email, :hash)";
    $stmt = db()->prepare($sql);
    try {
        $exc = $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':hash' => $hash
        ]);

        $newUser = db()->prepare('SELECT id FROM users WHERE email = :email');
        $newUser->execute([':email' => $email]);
        $newUser = $newUser->fetch(PDO::FETCH_ASSOC);
        $_SESSION['user'] = $newUser;
        header('Location: ?action=dashboard');
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function logout() {
    session_destroy();
    header('Location: ?action=login');
}
