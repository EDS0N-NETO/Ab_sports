<?php

function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}


function isLoggedIn() {
    return isset($_SESSION['user_id']);
}


function redirect($url) {
    header("Location: $url");
    exit;
}

function flashMessage($name) {
    if (isset($_SESSION[$name])) {
        echo '<div class="alert alert-info">'.$_SESSION[$name].'</div>';
        unset($_SESSION[$name]);
    }
}
?>
