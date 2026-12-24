<?php
// Starts the session on every page that includes this file.
// It must be included BEFORE any HTML is printed.
session_start();

// true if a user is logged in
function isLoggedIn() {
    return isset($_SESSION["user_id"]);
}

// Put this at the top of private pages: visitors are sent to the login page.
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

// Makes text safe to print inside HTML (stops XSS attacks).
function e($text) {
    return htmlspecialchars($text ?? "", ENT_QUOTES, "UTF-8");
}
