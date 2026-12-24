<?php
// Shared code for the favorites. Used by recipes.php, favorites.php and any
// other page that needs the "Add to Favorites" button.
// The page must include session.php and db.php first.

// Returns the recipe ids the logged-in user saved, e.g. [3, 8].
// A visitor who is not logged in gets an empty list.
// Call it inside try-catch, because it reads from the database.
function getFavoriteIds($pdo) {
    if (!isLoggedIn()) {
        return [];
    }
    $stmt = $pdo->prepare("SELECT recipe_id FROM favorites WHERE user_id = ?");
    $stmt->execute([$_SESSION["user_id"]]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Prints the button for one recipe. js/main.js makes it work:
// data-recipe-id says which recipe it is, aria-pressed says if it is a favorite now.
function printFavButton($recipeId, $favoriteIds) {
    $isFavorite = in_array($recipeId, $favoriteIds);
    $pressed    = $isFavorite ? "true" : "false";
    $text       = $isFavorite ? "Remove from Favorites" : "Add to Favorites";

    echo '<button type="button" class="btn fav-btn" data-recipe-id="' . e($recipeId) . '"'
       . ' aria-pressed="' . $pressed . '">' . $text . '</button>';
}
