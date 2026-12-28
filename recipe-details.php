<?php
// Shows one recipe from the database: recipe-details.php?id=1
// The review form at the bottom sends its data back to this same page.
require_once "includes/session.php";
require_once "db.php";
require_once "includes/favorites.php";

$recipe = false;
$ingredients = [];
$steps = [];
$favoriteIds = [];
$error = "";
$reviewError = "";
$rating = "";
$reviewText = "";

// 1. Get the recipe.
if (isset($_GET["id"])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM recipes WHERE recipe_id = :id");
        $stmt->execute([":id" => $_GET["id"]]);
        $recipe = $stmt->fetch(PDO::FETCH_ASSOC);     // false if there is no such recipe

        $favoriteIds = getFavoriteIds($pdo);
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = "Sorry, the recipe could not be loaded. Please try again.";
    }
}

if (!$recipe && $error === "") {
    $error = "Sorry, this recipe was not found.";
}

// 2. Save the review, only when the form is sent.
if ($recipe && $_SERVER["REQUEST_METHOD"] === "POST") {
    requireLogin();

    $rating = $_POST["rating"] ?? "";
    // The browser sends each new line as \r\n. One \n is enough.
    $reviewText = trim(str_replace("\r\n", "\n", $_POST["review_text"] ?? ""));

    // Check the data again in PHP, because HTML checks can be skipped.
    if (!in_array($rating, ["1", "2", "3", "4", "5"])) {
        $reviewError = "Please choose a rating from 1 to 5.";
    } elseif (strlen($reviewText) < 3) {
        $reviewError = "Please write your review (at least 3 characters).";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO reviews (user_id, recipe_id, review_text, rating)
                                   VALUES (:user_id, :recipe_id, :review_text, :rating)");
            $stmt->execute([
                ":user_id"     => $_SESSION["user_id"],     // from the session, never from the form
                ":recipe_id"   => $recipe["recipe_id"],
                ":review_text" => $reviewText,
                ":rating"      => $rating
            ]);

            // Open the page again, so Refresh does not send the same review twice.
            header("Location: recipe-details.php?id=" . $recipe["recipe_id"] . "&reviewed=1#reviews");
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $reviewError = "Sorry, your review could not be saved. Please try again.";
        }
    }
}

// 3. Turn the long texts into lists. In the database each line is one ingredient or one step.
if ($recipe) {
    foreach (explode("\n", $recipe["ingredients"]) as $line) {
        $ingredients[] = explode("|", trim($line));     // "400|g chicken" becomes ["400", "g chicken"]
    }
    $steps = explode("\n", $recipe["instructions"]);
}

$pageTitle = $recipe ? $recipe["recipe_name"] : "Recipe Details";
require "includes/header.php";
?>

  <main>
    <?php if ($error !== "") { ?>
    <section class="page-intro">
      <h2>Recipe Details</h2>
      <p class="form-errors" role="alert"><?php echo e($error); ?></p>
      <p><a href="recipes.php">Back to Recipes</a></p>
    </section>
    <?php } else { ?>

    <article class="recipe-details">
      <section class="recipe-title">
        <h2 id="recipe-name"><?php echo e($recipe["recipe_name"]); ?></h2>
        <p>Category: <strong><?php echo e($recipe["category"]); ?></strong></p>
      </section>

      <section class="gallery">
        <h3>Gallery</h3>
        <figure>
          <img src="<?php echo e($recipe["image"]); ?>" alt="<?php echo e($recipe["recipe_name"]); ?>">
        </figure>
      </section>

      <section class="description">
        <h3>Description</h3>
        <p><?php echo e($recipe["short_description"]); ?></p>
      </section>

      <section class="recipe-info">
        <h3>Recipe Information</h3>
        <ul>
          <li>Preparation time: <strong><?php echo e($recipe["prep_time"]); ?> min</strong></li>
          <li>Cooking time: <strong><?php echo e($recipe["cook_time"]); ?> min</strong></li>
          <li>Servings: <strong><span id="servings-count"><?php echo e($recipe["servings"]); ?></span></strong></li>
          <li>Cuisine: <strong><?php echo e($recipe["cuisine"]); ?></strong></li>
        </ul>
      </section>

      <section class="servings">
        <h3>Adjust Servings</h3>
        <label for="servings">Number of servings (1&ndash;5):</label>
        <input type="number" id="servings" name="servings" value="<?php echo e($recipe["servings"]); ?>" min="1" max="5" step="1">
      </section>

      <section class="ingredients">
        <h3>Ingredients</h3>
        <p>Check each ingredient when it is ready.</p>
        <ul id="ingredients-list">
          <?php foreach ($ingredients as $i => $ingredient) { ?>
          <li>
            <input type="checkbox" id="ing<?php echo $i; ?>">
            <label for="ing<?php echo $i; ?>"><span class="qty"><?php echo e($ingredient[0]); ?></span> <?php echo e($ingredient[1]); ?></label>
          </li>
          <?php } ?>
        </ul>
      </section>

      <section class="instructions">
        <h3>Cooking Instructions</h3>
        <ol>
          <?php foreach ($steps as $step) { ?>
          <li><?php echo e($step); ?></li>
          <?php } ?>
        </ol>
      </section>

      <section class="nutrition-info">
        <h3>Nutrition Information</h3>
        <table border="1">
          <caption>Estimated values</caption>
          <thead>
            <tr>
              <th>Nutrient</th>
              <th>Per Serving</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Calories</td>
              <td id="cal-serving"><?php echo e($recipe["calories_per_serving"]); ?> kcal</td>
            </tr>
            <tr>
              <td>Protein</td>
              <td id="protein"><?php echo e($recipe["protein"]); ?> g</td>
            </tr>
            <tr>
              <td>Carbohydrates</td>
              <td id="carbs"><?php echo e($recipe["carbs"]); ?> g</td>
            </tr>
            <tr>
              <td>Fat</td>
              <td id="fat"><?php echo e($recipe["fat"]); ?> g</td>
            </tr>
            <tr>
              <td>Fiber</td>
              <td id="fiber"><?php echo e($recipe["fiber"]); ?> g</td>
            </tr>
            <tr>
              <td>Sugar</td>
              <td id="sugar"><?php echo e($recipe["sugar"]); ?> g</td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td>Total Calories (whole recipe)</td>
              <td id="cal-total"><?php echo e($recipe["calories_per_serving"] * $recipe["servings"]); ?> kcal</td>
            </tr>
          </tfoot>
        </table>
      </section>

      <section class="recipe-actions">
        <?php printFavButton($recipe["recipe_id"], $favoriteIds); ?>
        <button type="button" id="calc-btn" class="btn">Calculate Nutrition</button>
        <a href="recipes.php" class="btn">Back to Recipes</a>
        <p id="calc-result"></p>
      </section>
    </article>

    <section class="contact-form auth-form" id="reviews">
      <h2>Reviews</h2>

      <?php if (isLoggedIn()) { ?>
        <?php if (isset($_GET["reviewed"]) && $reviewError === "") { ?>
          <p class="form-success" role="status">Thank you! Your review was saved.</p>
        <?php } ?>
        <?php if ($reviewError !== "") { ?>
          <p class="form-errors" role="alert"><?php echo e($reviewError); ?></p>
        <?php } ?>

        <form action="recipe-details.php?id=<?php echo e($recipe["recipe_id"]); ?>#reviews" method="post">
          <fieldset>
            <legend>Write a Review</legend>

            <label for="rating">Rating:</label>
            <select id="rating" name="rating" required>
              <option value="">-- Choose a rating --</option>
              <?php for ($i = 5; $i >= 1; $i--) { ?>
                <option value="<?php echo $i; ?>" <?php if ($rating == $i) { echo "selected"; } ?>><?php echo $i; ?> / 5</option>
              <?php } ?>
            </select>

            <label for="review-text">Your Review:</label>
            <textarea id="review-text" name="review_text" rows="4" minlength="3" maxlength="500"
                      placeholder="What did you think of this recipe?" required><?php echo e($reviewText); ?></textarea>
            <br>

            <button type="submit">Send Review</button>
          </fieldset>
        </form>

        <!-- Abdullah: the React reviews list goes inside this div. It reads get-reviews.php?id=(data-recipe-id) -->
        <div id="reviews-list" data-recipe-id="<?php echo e($recipe["recipe_id"]); ?>"></div>
      <?php } else { ?>
        <p>Please <a href="login.php">log in</a> to write a review and see what others said.</p>
      <?php } ?>
    </section>
    <?php } ?>
  </main>

<?php require "includes/footer.php"; ?>
