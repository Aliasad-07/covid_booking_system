<?php
session_start();

// ----------------------------------------------------------------------
// NEW: Check and transfer Deactivation Message
// ----------------------------------------------------------------------
// Agar session mein deactivation ka message hai
if (isset($_SESSION['deactivation_message'])) {
    // Is message ko 'login_message' mein move kar do, jo login page par display hoga
    $_SESSION['login_message'] = $_SESSION['deactivation_message'];
    unset($_SESSION['deactivation_message']);
}
// ----------------------------------------------------------------------

// Saare session variables ko un-set karein
$_SESSION = array();

// Agar session destroy ho jaye toh session cookie bhi delete kar do
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Session destroy karein
session_destroy();

// Login page (ya home page) par redirect kar do. Hum yahan login page par redirect karenge
// taaki user ko 'login_message' dikh sake.
header("Location: login.php");
exit;
?>