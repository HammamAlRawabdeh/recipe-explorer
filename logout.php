<?php
require_once "includes/session.php";

$_SESSION = [];         // remove the saved user data
session_destroy();      // delete the session on the server

header("Location: login.php");
exit;
