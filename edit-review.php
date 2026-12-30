<?php
// Lets the user change a review that they wrote: edit-review.php?id=5
// The form sends its data back to this same page.
require_once "includes/session.php";
requireLogin();         // visitors who are not logged in stop here

require_once "db.php";
require_once "includes/reviews.php";

$review = false;
$rating = "";
$reviewText = "";
$error = "";
$reviewError = "";

// 1. SELECT the review. "AND user_id" means a user can only open their own reviews.
if (isset($_GET["id"])) {
    try {
        $stmt = $pdo->prepare("SELECT reviews.review_id, reviews.rating, reviews.review_text, recipes.recipe_name
                               FROM reviews
                               JOIN recipes ON recipes.recipe_id = reviews.recipe_id
                               WHERE reviews.review_id = :review_id AND reviews.user_id = :user_id");
        $stmt->execute([
            ":review_id" => $_GET["id"],
            ":user_id"   => $_SESSION["user_id"]
        ]);
        $review = $stmt->fetch(PDO::FETCH_ASSOC);     // false if it is not found
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = "Sorry, the review could not be loaded. Please try again.";
    }
}

if ($review) {
    // The form starts with the old rating and text.
    $rating = $review["rating"];
    $reviewText = $review["review_text"];
} elseif ($error === "") {
    $error = "Sorry, this review was not found.";
}

// 2. UPDATE the review, only when the form is sent.
if ($review && $_SERVER["REQUEST_METHOD"] === "POST") {
    $rating = $_POST["rating"] ?? "";
    $reviewText = getReviewText();
    $reviewError = checkReview($rating, $reviewText);

    if ($reviewError === "") {
        try {
            $stmt = $pdo->prepare("UPDATE reviews SET review_text = :review_text, rating = :rating
                                   WHERE review_id = :review_id AND user_id = :user_id");
            $stmt->execute([
                ":review_text" => $reviewText,
                ":rating"      => $rating,
                ":review_id"   => $review["review_id"],
                ":user_id"     => $_SESSION["user_id"]
            ]);

            header("Location: dashboard.php?updated=1#my-reviews");
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $reviewError = "Sorry, your review could not be updated. Please try again.";
        }
    }
}

$pageTitle = "Edit Review";
require "includes/header.php";
?>

  <main>
    <section class="contact-form auth-form">
      <h2>Edit Review</h2>

      <?php if ($error !== "") { ?>
        <p class="form-errors" role="alert"><?php echo e($error); ?></p>
      <?php } else { ?>
        <?php if ($reviewError !== "") { ?>
          <p class="form-errors" role="alert"><?php echo e($reviewError); ?></p>
        <?php } ?>

        <form action="edit-review.php?id=<?php echo e($review["review_id"]); ?>" method="post">
          <fieldset>
            <legend><?php echo e($review["recipe_name"]); ?></legend>
            <?php printReviewFields($rating, $reviewText); ?>
            <button type="submit">Update Review</button>
          </fieldset>
        </form>
      <?php } ?>

      <p><a href="dashboard.php#my-reviews">Back to Dashboard</a></p>
    </section>
  </main>

<?php require "includes/footer.php"; ?>
