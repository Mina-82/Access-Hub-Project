<?php
require_once 'config.php'; 


if (isset($_SESSION['user_id'])) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO logs (user_id, action) VALUES (?, 'خروج از سیستم')");
    $stmt->execute([$_SESSION['user_id']]);
}


$_SESSION = array();


if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}


session_destroy();


header('Location: login.php');
exit;
?>