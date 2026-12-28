<?php
// Returns the reviews of one recipe as JSON: get-reviews.php?id=1
// [{ "userName": "Sara", "rating": 5, "reviewText": "Very tasty!" }]
// The React component reads this list.
require_once "includes/session.php";
require_once "db.php";

header("Content-Type: application/json");

$reviews = [];

// Only logged-in users can see the reviews.
if (!isLoggedIn()) {
    header("HTTP/1.1 401 Unauthorized");
    echo json_encode($reviews);
    exit;
}

if (isset($_GET["id"])) {
    try {
        // JOIN gets the name of the user who wrote each review. Newest first.
        $stmt = $pdo->prepare("SELECT users.name, reviews.rating, reviews.review_text
                               FROM reviews
                               JOIN users ON users.id = reviews.user_id
                               WHERE reviews.recipe_id = :id
                               ORDER BY reviews.review_id DESC");
        $stmt->execute([":id" => $_GET["id"]]);

        // Change the column names to the names that React expects.
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $reviews[] = [
                "userName"   => $row["name"],
                "rating"     => $row["rating"] + 0,     // + 0 makes sure it is a number, not text
                "reviewText" => $row["review_text"]
            ];
        }
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        header("HTTP/1.1 500 Internal Server Error");
        $reviews = [];
    }
}

echo json_encode($reviews);
$pdo = null;
