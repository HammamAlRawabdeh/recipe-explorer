<?php
// Database connection. Other pages use it with: require_once "db.php";
// After that, the variable $pdo is ready for queries.

$host     = "localhost";
$dbname   = "recipe_explorer";
$username = "root";
$password = "";          // XAMPP's default password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

    // If a query fails, throw an exception so try-catch can handle it.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Return rows as arrays with column names, e.g. $row["recipe_name"]
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());     // the real error goes to the server log
    die("Sorry, we could not connect to the database.");
}
