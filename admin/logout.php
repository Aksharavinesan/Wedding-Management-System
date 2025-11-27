<?php
session_start();

// Remove all session variables
$_SESSION=[];
session_unset();
session_destroy();
// Remove session cookie if any
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
// Redirect to login
header("Location: index.php");
exit;
?>
