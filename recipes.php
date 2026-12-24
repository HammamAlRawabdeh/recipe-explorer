<?php
require_once "includes/session.php";
require_once "db.php";
require_once "includes/favorites.php";

$recipes = [];
$categories = [];
$favoriteIds = [];
$error = "";

try {
    // DISTINCT gives each category one time only, for the filter drop-down.
    $stmt = $pdo->query("SELECT DISTINCT category FROM recipes ORDER BY category");
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);     // a simple list: ["Beef", "Chicken", ...]

    // The time on the card is preparation + cooking, the same as in Phase 1.
    $stmt = $pdo->query("SELECT recipe_id, recipe_name, category, diet, image, short_description,
                                prep_time + cook_time AS total_time, calories_per_serving
                         FROM recipes
                         ORDER BY recipe_name");
    $recipes = $stmt->fetchAll();

    // So each button can start with the right text.
    $favoriteIds = getFavoriteIds($pdo);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $error = "Sorry, the recipes could not be loaded. Please try again.";
}

// Builds the class names of one card. The diet filter in js/main.js reads them.
function getCardClasses($recipe) {
    $classes = "card recipe-card " . strtolower($recipe["category"]);

    if ($recipe["diet"] === "vegan") {
        $classes .= " vegetarian vegan";      // vegan food is also vegetarian
    } elseif ($recipe["diet"] === "vegetarian") {
        $classes .= " vegetarian";
    }
    return $classes;
}

$pageTitle = "Recipes";
require "includes/header.php";
?>

  <main>
    <section class="page-intro">
      <h2>All Recipes</h2>
      <p>Search, filter and sort our recipes to find the perfect meal for you.</p>
      <?php if ($error !== "") { ?>
        <p class="form-errors" role="alert"><?php echo e($error); ?></p>
      <?php } ?>
    </section>

    <?php if ($error === "") { ?>
    <section class="recipe-tools">
      <form id="filter-form">
        <fieldset>
          <legend>Search &amp; Filter</legend>

          <label for="search">Search by name:</label>
          <input type="text" id="search" name="search" placeholder="e.g. Chicken">
          <br>

          <label for="category">Category:</label>
          <select id="category" name="category">
            <option value="all" selected>All</option>
            <?php foreach ($categories as $category) { ?>
              <option value="<?php echo e(strtolower($category)); ?>"><?php echo e($category); ?></option>
            <?php } ?>
          </select>
          <br>

          <label for="diet">Dietary preference:</label>
          <select id="diet" name="diet">
            <option value="all" selected>All</option>
            <option value="vegetarian">Vegetarian</option>
            <option value="vegan">Vegan</option>
          </select>
          <br>

          <label for="max-time">Max preparation time (min):</label>
          <input type="number" id="max-time" name="max-time" min="5" max="180" step="5" placeholder="e.g. 30">
          <br>

          <label for="max-calories">Max calories per serving:</label>
          <input type="number" id="max-calories" name="max-calories" min="50" max="1500" step="50" placeholder="e.g. 500">
          <br>

          <label for="sort">Sort by:</label>
          <select id="sort" name="sort">
            <option value="az" selected>Name (A&ndash;Z)</option>
            <option value="za">Name (Z&ndash;A)</option>
            <option value="calories">Calories (low to high)</option>
            <option value="time">Preparation time (short to long)</option>
          </select>
          <br>

          <button type="reset" id="reset-btn">Clear</button>
        </fieldset>
      </form>
    </section>

    <section class="recipes-list">
      <h2>Recipes</h2>
      <div class="cards" id="recipes-container">
        <?php foreach ($recipes as $recipe) { ?>
        <article class="<?php echo e(getCardClasses($recipe)); ?>">
          <img src="<?php echo e($recipe["image"]); ?>" alt="<?php echo e($recipe["recipe_name"]); ?>">
          <h3 class="recipe-name"><?php echo e($recipe["recipe_name"]); ?></h3>
          <p class="recipe-category">Category: <?php echo e($recipe["category"]); ?></p>
          <p><?php echo e($recipe["short_description"]); ?></p>
          <p>Time: <span class="recipe-time"><?php echo e($recipe["total_time"]); ?></span> min</p>
          <p>Calories: <span class="recipe-calories"><?php echo e($recipe["calories_per_serving"]); ?></span> kcal / serving</p>
          <a href="recipe-details.php?id=<?php echo e($recipe["recipe_id"]); ?>" class="btn">View Details</a>
          <?php printFavButton($recipe["recipe_id"], $favoriteIds); ?>
        </article>
        <?php } ?>
      </div>
    </section>
    <?php } ?>
  </main>

<?php require "includes/footer.php"; ?>
