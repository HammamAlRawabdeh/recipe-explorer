<?php
// Adds or removes one favorite for the logged-in user. js/main.js calls it with fetch().
// It receives: recipe_id, and action ("add" or "remove"). It answers with JSON.
require_once "includes/session.php";

// Sends the answer as JSON with an HTTP status code, then stops.
function sendJson($status, $data) {
    http_response_code($status);
    header("Content-Type: application/json");
    echo json_encode($data);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    sendJson(405, ["success" => false, "message" => "Only POST is allowed."]);
}

if (!isLoggedIn()) {
    sendJson(401, ["success" => false, "message" => "Please log in first."]);
}

$userId   = $_SESSION["user_id"];      // from the session, never from the browser
$recipeId = filter_input(INPUT_POST, "recipe_id", FILTER_VALIDATE_INT);
$action   = $_POST["action"] ?? "";

if (!$recipeId || ($action !== "add" && $action !== "remove")) {
    sendJson(400, ["success" => false, "message" => "Wrong recipe or action."]);
}

require_once "db.php";

try {
    if ($action === "add") {
        $stmt = $pdo->prepare("SELECT recipe_id FROM recipes WHERE recipe_id = ?");
        $stmt->execute([$recipeId]);
        if (!$stmt->fetch()) {
            sendJson(404, ["success" => false, "message" => "This recipe does not exist."]);
        }

        // If it is already a favorite, the last part changes nothing, so there is no error.
        $stmt = $pdo->prepare("INSERT INTO favorites (user_id, recipe_id) VALUES (?, ?)
                               ON DUPLICATE KEY UPDATE recipe_id = VALUES(recipe_id)");
    } else {
        $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND recipe_id = ?");
    }
    $stmt->execute([$userId, $recipeId]);

    sendJson(200, ["success" => true, "isFavorite" => $action === "add"]);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    sendJson(500, ["success" => false, "message" => "Something went wrong. Please try again."]);
}
