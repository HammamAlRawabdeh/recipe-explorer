<?php
// Shared code for the reviews. Used by recipe-details.php, dashboard.php
// and edit-review.php. The page must include session.php and db.php first.

// Reads the review text from the form.
// The browser sends each new line as \r\n. One \n is enough.
function getReviewText() {
    return trim(str_replace("\r\n", "\n", $_POST["review_text"] ?? ""));
}

// Checks the review again in PHP, because HTML checks can be skipped.
// Returns the error message, or "" if everything is correct.
function checkReview($rating, $reviewText) {
    if (!in_array($rating, ["1", "2", "3", "4", "5"])) {
        return "Please choose a rating from 1 to 5.";
    }
    if (strlen($reviewText) < 3) {
        return "Please write your review (at least 3 characters).";
    }
    return "";
}

// INSERT: saves a new review for the logged-in user.
// Call it inside try-catch, because it writes to the database.
function addReview($pdo, $recipeId, $rating, $reviewText) {
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, recipe_id, review_text, rating)
                           VALUES (:user_id, :recipe_id, :review_text, :rating)");
    $stmt->execute([
        ":user_id"     => $_SESSION["user_id"],     // from the session, never from the form
        ":recipe_id"   => $recipeId,
        ":review_text" => $reviewText,
        ":rating"      => $rating
    ]);
}

// Prints the rating list and the text box. The three review forms use it.
function printReviewFields($rating, $reviewText) {
?>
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
<?php
}
