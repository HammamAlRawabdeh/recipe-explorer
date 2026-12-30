<?php
require_once "includes/session.php";
requireLogin();         // visitors who are not logged in stop here

require_once "db.php";
require_once "includes/favorites.php";
require_once "includes/reviews.php";

$favoriteIds = [];
$favoriteRecipes = [];
$availableRecipes = [];
$reviewCount = 0;
$myReviews = [];
$allRecipes = [];
$selectedRecipe = null;     // the recipe chosen in the reviews section
$rating = "";
$reviewText = "";
$reviewError = "";
$error = "";

try {
    $favoriteIds = getFavoriteIds($pdo);

    // How many reviews this user wrote.
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reviews WHERE user_id = ?");
    $stmt->execute([$_SESSION["user_id"]]);
    $reviewCount = $stmt->fetchColumn();

    // The reviews this user wrote, newest first. JOIN gets the recipe names.
    $stmt = $pdo->prepare("SELECT reviews.review_id, reviews.rating, reviews.review_text, recipes.recipe_name
                           FROM reviews
                           JOIN recipes ON recipes.recipe_id = reviews.recipe_id
                           WHERE reviews.user_id = :user_id
                           ORDER BY reviews.review_id DESC");
    $stmt->execute([":user_id" => $_SESSION["user_id"]]);
    $myReviews = $stmt->fetchAll();

    // One query for all recipes with their ratings (from all users).
    // LEFT JOIN also keeps the recipes that have no reviews.
    // GROUP BY makes one row per recipe, so AVG and COUNT work on each recipe alone.
    $stmt = $pdo->query("SELECT recipes.recipe_id, recipe_name, category, image, short_description,
                                prep_time + cook_time AS total_time, calories_per_serving,
                                AVG(reviews.rating) AS average_rating,
                                COUNT(reviews.review_id) AS review_count
                         FROM recipes
                         LEFT JOIN reviews ON reviews.recipe_id = recipes.recipe_id
                         GROUP BY recipes.recipe_id
                         ORDER BY recipe_name");

    // Put each recipe in one of the two lists.
    $allRecipes = $stmt->fetchAll();
    foreach ($allRecipes as $recipe) {
        if (in_array($recipe["recipe_id"], $favoriteIds)) {
            $favoriteRecipes[] = $recipe;
        } else {
            $availableRecipes[] = $recipe;
        }
    }
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $error = "Sorry, your dashboard could not be loaded. Please try again.";
}

// The recipe for the reviews section: dashboard.php?recipe_id=3
if (isset($_GET["recipe_id"])) {
    foreach ($allRecipes as $recipe) {
        if ($recipe["recipe_id"] == $_GET["recipe_id"]) {
            $selectedRecipe = $recipe;
        }
    }
}

// Save the review, only when the review form is sent.
if ($selectedRecipe && $_SERVER["REQUEST_METHOD"] === "POST") {
    $rating = $_POST["rating"] ?? "";
    $reviewText = getReviewText();
    $reviewError = checkReview($rating, $reviewText);

    if ($reviewError === "") {
        try {
            addReview($pdo, $selectedRecipe["recipe_id"], $rating, $reviewText);

            // Open the page again, so Refresh does not send the same review twice.
            header("Location: dashboard.php?recipe_id=" . $selectedRecipe["recipe_id"] . "&reviewed=1#dashboard-reviews");
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $reviewError = "Sorry, your review could not be saved. Please try again.";
        }
    }
}

// Returns e.g. "Rating: 4.5 / 5 (2 reviews)", or "No reviews yet".
function getRatingText($recipe) {
    $count = $recipe["review_count"];
    if ($count == 0) {
        return "No reviews yet";
    }
    $word = $count == 1 ? "review" : "reviews";
    return "Rating: " . number_format($recipe["average_rating"], 1) . " / 5 ($count $word)";
}

// Prints one recipe card. Both lists use it.
function printRecipeCard($recipe, $favoriteIds) {
?>
        <article class="card recipe-card">
          <img src="<?php echo e($recipe["image"]); ?>" alt="<?php echo e($recipe["recipe_name"]); ?>">
          <h3 class="recipe-name"><?php echo e($recipe["recipe_name"]); ?></h3>
          <p class="recipe-category">Category: <?php echo e($recipe["category"]); ?></p>
          <p><?php echo e($recipe["short_description"]); ?></p>
          <p>Time: <?php echo e($recipe["total_time"]); ?> min</p>
          <p>Calories: <?php echo e($recipe["calories_per_serving"]); ?> kcal / serving</p>
          <p><?php echo e(getRatingText($recipe)); ?></p>
          <a href="recipe-details.php?id=<?php echo e($recipe["recipe_id"]); ?>" class="btn">View Details</a>
          <?php printFavButton($recipe["recipe_id"], $favoriteIds); ?>
        </article>
<?php
}

$pageTitle = "Dashboard";
require "includes/header.php";
?>

  <!-- js/main.js looks for id="dashboard" to reload the page after a favorite changes -->
  <main id="dashboard">
    <section class="page-intro">
      <h2>Welcome, <?php echo e($_SESSION["user_name"]); ?>!</h2>
      <p>This is your dashboard. See your favorites and find new recipes to try.</p>
      <?php if ($error !== "") { ?>
        <p class="form-errors" role="alert"><?php echo e($error); ?></p>
      <?php } ?>
    </section>

    <?php if ($error === "") { ?>
    <section class="categories">
      <h2>My Activity</h2>
      <div class="cards">
        <article class="category-card">
          <h3>Favorite Recipes</h3>
          <p id="favorites-count"><?php echo count($favoriteRecipes); ?></p>
        </article>
        <article class="category-card">
          <h3>Reviews Written</h3>
          <p id="reviews-count"><?php echo e($reviewCount); ?></p>
        </article>
      </div>
    </section>

    <section class="featured" id="my-favorites">
      <h2>My Favorites</h2>
      <?php if (count($favoriteRecipes) === 0) { ?>
        <p class="page-intro">You have no favorite recipes yet. Add one from the list below.</p>
      <?php } ?>
      <div class="cards">
        <?php foreach ($favoriteRecipes as $recipe) { printRecipeCard($recipe, $favoriteIds); } ?>
      </div>
    </section>

    <section class="featured" id="available-recipes">
      <h2>Available Recipes</h2>
      <?php if (count($availableRecipes) === 0) { ?>
        <p class="page-intro">All the recipes are already in your favorites.</p>
      <?php } ?>
      <div class="cards">
        <?php foreach ($availableRecipes as $recipe) { printRecipeCard($recipe, $favoriteIds); } ?>
      </div>
    </section>

    <section class="contact-form auth-form" id="dashboard-reviews">
      <h2>Recipe Reviews</h2>

      <!-- Step 1: choose a recipe. method="get" puts it in the link: dashboard.php?recipe_id=3 -->
      <form action="dashboard.php#dashboard-reviews" method="get">
        <label for="recipe-id">Choose a recipe:</label>
        <select id="recipe-id" name="recipe_id" required>
          <option value="">-- Choose a recipe --</option>
          <?php foreach ($allRecipes as $recipe) { ?>
            <option value="<?php echo e($recipe["recipe_id"]); ?>" <?php if ($selectedRecipe && $selectedRecipe["recipe_id"] == $recipe["recipe_id"]) { echo "selected"; } ?>><?php echo e($recipe["recipe_name"]); ?></option>
          <?php } ?>
        </select>
        <button type="submit">Show Reviews</button>
      </form>

      <!-- Step 2: write a review for this recipe and see its reviews -->
      <?php if ($selectedRecipe) { ?>
        <h3><?php echo e($selectedRecipe["recipe_name"]); ?></h3>
        <p><?php echo e(getRatingText($selectedRecipe)); ?></p>

        <?php if (isset($_GET["reviewed"]) && $reviewError === "") { ?>
          <p class="form-success" role="status">Thank you! Your review was saved.</p>
        <?php } ?>
        <?php if ($reviewError !== "") { ?>
          <p class="form-errors" role="alert"><?php echo e($reviewError); ?></p>
        <?php } ?>

        <form action="dashboard.php?recipe_id=<?php echo e($selectedRecipe["recipe_id"]); ?>#dashboard-reviews" method="post">
          <fieldset>
            <legend>Write a Review</legend>
            <?php printReviewFields($rating, $reviewText); ?>
            <button type="submit">Send Review</button>
          </fieldset>
        </form>

        <!-- Abdullah: the same React reviews list as in recipe-details.php goes inside this div -->
        <div id="reviews-list" data-recipe-id="<?php echo e($selectedRecipe["recipe_id"]); ?>"></div>
      <?php } ?>
    </section>

    <section class="featured" id="my-reviews">
      <h2>My Reviews</h2>
      <?php if (isset($_GET["updated"])) { ?>
        <p class="page-intro form-success" role="status">Your review was updated.</p>
      <?php } ?>
      <?php if (count($myReviews) === 0) { ?>
        <p class="page-intro">You have not written any reviews yet.</p>
      <?php } ?>
      <div class="cards">
        <?php foreach ($myReviews as $review) { ?>
        <article class="card recipe-card">
          <h3><?php echo e($review["recipe_name"]); ?></h3>
          <p>Your rating: <?php echo e($review["rating"]); ?> / 5</p>
          <p><?php echo e($review["review_text"]); ?></p>
          <a href="edit-review.php?id=<?php echo e($review["review_id"]); ?>" class="btn">Edit Review</a>
        </article>
        <?php } ?>
      </div>
    </section>
    <?php } ?>
  </main>

<?php require "includes/footer.php"; ?>
