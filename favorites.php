<?php
require_once "includes/session.php";
requireLogin();         // visitors who are not logged in stop here

require_once "db.php";
require_once "includes/favorites.php";

$recipes = [];
$favoriteIds = [];
$error = "";

try {
    $favoriteIds = getFavoriteIds($pdo);

    // JOIN connects each favorite to its recipe. WHERE keeps only this user's rows.
    $stmt = $pdo->prepare("SELECT recipes.recipe_id, recipe_name, category, image, short_description,
                                  prep_time + cook_time AS total_time, calories_per_serving
                           FROM favorites
                           JOIN recipes ON recipes.recipe_id = favorites.recipe_id
                           WHERE favorites.user_id = ?
                           ORDER BY recipe_name");
    $stmt->execute([$_SESSION["user_id"]]);
    $recipes = $stmt->fetchAll();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $error = "Sorry, your favorites could not be loaded. Please try again.";
}

$pageTitle = "Favorites";
require "includes/header.php";
?>

  <main>
    <section class="page-intro">
      <h2>My Favorites</h2>
      <p>The recipes you saved, all in one place.</p>
      <?php if ($error !== "") { ?>
        <p class="form-errors" role="alert"><?php echo e($error); ?></p>
      <?php } else { ?>
        <!-- js/main.js shows this message when the last favorite is removed -->
        <p id="favorites-empty" role="status" <?php if (count($recipes) > 0) { echo "hidden"; } ?>>
          You have no favorite recipes yet. <a href="recipes.php">Browse the recipes</a>
        </p>
      <?php } ?>
    </section>

    <section class="featured">
      <div class="cards" id="favorites-container">
        <?php foreach ($recipes as $recipe) { ?>
        <article class="card recipe-card">
          <img src="<?php echo e($recipe["image"]); ?>" alt="<?php echo e($recipe["recipe_name"]); ?>">
          <h3 class="recipe-name"><?php echo e($recipe["recipe_name"]); ?></h3>
          <p class="recipe-category">Category: <?php echo e($recipe["category"]); ?></p>
          <p><?php echo e($recipe["short_description"]); ?></p>
          <p>Time: <?php echo e($recipe["total_time"]); ?> min</p>
          <p>Calories: <?php echo e($recipe["calories_per_serving"]); ?> kcal / serving</p>
          <a href="recipe-details.php?id=<?php echo e($recipe["recipe_id"]); ?>" class="btn">View Details</a>
          <?php printFavButton($recipe["recipe_id"], $favoriteIds); ?>
        </article>
        <?php } ?>
      </div>
    </section>
  </main>

<?php require "includes/footer.php"; ?>
