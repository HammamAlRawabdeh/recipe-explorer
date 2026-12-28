<?php
require_once "includes/session.php";
require_once "db.php";

$featuredIds = [1, 5, 9];     // the recipes shown under "Featured Recipes"
$recipeOfDayId = 1;           // the video on this page is for this recipe

$featuredRecipes = [];
$recipeOfDay = null;
$meals = [];                  // for the "What Should I Eat Today?" button
$error = "";

try {
    $stmt = $pdo->prepare("SELECT recipe_id, recipe_name, image, short_description
                           FROM recipes ORDER BY recipe_id");
    $stmt->execute();

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $recipe) {
        $meals[] = ["id" => $recipe["recipe_id"], "name" => $recipe["recipe_name"]];

        if (in_array($recipe["recipe_id"], $featuredIds)) {
            $featuredRecipes[] = $recipe;
        }
        if ($recipe["recipe_id"] == $recipeOfDayId) {
            $recipeOfDay = $recipe;
        }
    }
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $error = "Sorry, the recipes could not be loaded. Please try again.";
}

$pageTitle = "Home";
require "includes/header.php";
?>

  <main>
    <section class="hero">
      <img src="images/hero.jpg" alt="Colorful Mediterranean pasta salad" class="hero-img">
      <div class="hero-text">
        <h2>Discover. Cook. Eat Better.</h2>
        <p>
          Recipe Explorer helps you find new meals, explore different cuisines and
          choose dishes that match your diet. Browse recipes, check their nutrition
          and plan what to cook today.
        </p>
        <a href="recipes.php" class="btn">Explore Recipes</a>
        <button type="button" id="random-meal-btn" class="btn"
                data-meals="<?php echo e(json_encode($meals)); ?>">What Should I Eat Today?</button>
        <p id="random-meal-result"></p>
      </div>
    </section>

    <section class="categories">
      <h2>Featured Categories</h2>
      <div class="cards">
        <article class="card category-card">
          <img src="images/cat-vegetarian.png" alt="Vegetarian dish">
          <h3>Vegetarian</h3>
          <p>Meat-free meals full of vegetables, grains and flavor.</p>
        </article>
        <article class="card category-card">
          <img src="images/cat-vegan.png" alt="Vegan dish">
          <h3>Vegan</h3>
          <p>Plant-based dishes with no animal products at all.</p>
        </article>
        <article class="card category-card">
          <img src="images/cat-seafood.png" alt="Seafood dish">
          <h3>Seafood</h3>
          <p>Fresh fish and shrimp recipes, light and rich in protein.</p>
        </article>
        <article class="card category-card">
          <img src="images/cat-dessert.png" alt="Dessert dish">
          <h3>Desserts</h3>
          <p>Sweet treats and cakes for every special moment.</p>
        </article>
      </div>
    </section>

    <?php if ($error !== "") { ?>
      <p class="form-errors" role="alert"><?php echo e($error); ?></p>
    <?php } ?>

    <section class="featured">
      <h2>Featured Recipes</h2>
      <div class="cards">
        <?php foreach ($featuredRecipes as $recipe) { ?>
        <article class="card recipe-card">
          <img src="<?php echo e($recipe["image"]); ?>" alt="<?php echo e($recipe["recipe_name"]); ?>">
          <h3><?php echo e($recipe["recipe_name"]); ?></h3>
          <p><?php echo e($recipe["short_description"]); ?></p>
          <a href="recipe-details.php?id=<?php echo e($recipe["recipe_id"]); ?>" class="btn">View Recipe</a>
        </article>
        <?php } ?>
      </div>
    </section>

    <?php if ($recipeOfDay) { ?>
    <section class="recipe-of-day">
      <h2>Recipe of the Day</h2>
      <article class="card">
        <img src="<?php echo e($recipeOfDay["image"]); ?>" alt="<?php echo e($recipeOfDay["recipe_name"]); ?>, recipe of the day">
        <h3><?php echo e($recipeOfDay["recipe_name"]); ?></h3>
        <p>Watch how the final dish looks, then try it yourself!</p>
        <video width="270" height="480" controls muted loop>
          <source src="videos/recipe-of-the-day.mp4">
          <p>This browser does not support HTML5 video</p>
        </video>
        <p><a href="recipe-details.php?id=<?php echo e($recipeOfDay["recipe_id"]); ?>" class="btn">View Details</a></p>
      </article>
    </section>
    <?php } ?>
  </main>

<?php require "includes/footer.php"; ?>
