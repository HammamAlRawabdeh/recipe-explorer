<?php
require_once "includes/session.php";
require_once "db.php";

// A logged-in user does not need this page.
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$errors = [];
$name = "";
$email = "";
$mobile = "";

// This part runs only when the form is sent.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $mobile   = trim($_POST["mobile"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    // 1. Check the data again in PHP, because HTML checks can be skipped.
    if (!preg_match("/^[A-Za-z ]{3,40}$/", $name)) {
        $errors[] = "Name must be 3-40 letters (English letters and spaces only).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = "Please enter a valid email.";
    }
    if (!preg_match("/^07[0-9]{8}$/", $mobile)) {
        $errors[] = "Mobile must be 10 digits and start with 07.";
    }
    if (strlen($password) < 8 || strlen($password) > 72) {
        $errors[] = "Password must be 8-72 characters.";
    }
    if ($password !== $confirm) {
        $errors[] = "The two passwords do not match.";
    }

    // 2. Save the user only if there are no errors.
    if (count($errors) === 0) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // The ? marks keep user input separate from the SQL (stops SQL injection).
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, mobile) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hash, $mobile]);

            header("Location: login.php?registered=1");
            exit;
        } catch (PDOException $ex) {
            // 23000 = a rule of the table was broken. Here: the email is UNIQUE.
            if ($ex->getCode() === "23000") {
                $errors[] = "This email is already registered. Please log in.";
            } else {
                error_log($ex->getMessage());
                $errors[] = "Something went wrong. Please try again.";
            }
        }
    }
}

$pageTitle = "Register";
require "includes/header.php";
?>

  <main>
    <section class="page-intro">
      <h2>Create an Account</h2>
      <p>Register to save your favorite recipes and write reviews.</p>
    </section>

    <section class="contact-form auth-form">
      <?php if (count($errors) > 0) { ?>
        <ul class="form-errors" role="alert">
          <?php foreach ($errors as $error) { ?>
            <li><?php echo e($error); ?></li>
          <?php } ?>
        </ul>
      <?php } ?>

      <form action="register.php" method="post">
        <fieldset>
          <legend>Your Information</legend>

          <label for="name">Full Name:</label>
          <input type="text" id="name" name="name" value="<?php echo e($name); ?>"
                 minlength="3" maxlength="40" pattern="[A-Za-z ]+"
                 title="English letters and spaces only" autocomplete="name" required>

          <label for="email">Email:</label>
          <input type="email" id="email" name="email" value="<?php echo e($email); ?>"
                 maxlength="100" autocomplete="email" required>

          <label for="mobile">Mobile (10 digits):</label>
          <input type="text" id="mobile" name="mobile" value="<?php echo e($mobile); ?>"
                 placeholder="07XXXXXXXX" maxlength="10" pattern="07[0-9]{8}"
                 title="10 digits, starting with 07" autocomplete="tel" required>

          <label for="password">Password (at least 8 characters):</label>
          <input type="password" id="password" name="password"
                 minlength="8" maxlength="72" autocomplete="new-password" required>

          <label for="confirm">Confirm Password:</label>
          <input type="password" id="confirm" name="confirm"
                 minlength="8" maxlength="72" autocomplete="new-password" required>

          <button type="submit">Register</button>
        </fieldset>
      </form>
      <p>Already have an account? <a href="login.php">Log in</a></p>
    </section>
  </main>

<?php require "includes/footer.php"; ?>
