<?php
require_once "includes/session.php";
requireLogin();         // visitors who are not logged in stop here

require_once "db.php";
require_once "includes/favorites.php";

$favoriteIds = [];
$favoriteRecipes = [];
$availableRecipes = [];
$reviewCount = 0;
$error = "";

try {
    $favoriteIds = getFavoriteIds($pdo);

    // How many reviews this user wrote.
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reviews WHERE user_id = ?");
    $stmt->execute([$_SESSION["user_id"]]);
    $reviewCount = $stmt->fetchColumn();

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
    foreach ($stmt->fetchAll() as $recipe) {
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

    <!-- ===== REVIEWS (part 2): the review form and the React reviews list go here ===== -->
    <section id="dashboard-reviews"></section>
    <?php } ?>
  </main>

<?php require "includes/footer.php"; ?>
