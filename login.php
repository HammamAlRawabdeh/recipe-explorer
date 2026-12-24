<?php
require_once "includes/session.php";
require_once "db.php";

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        // Find the user with this email.
        $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();      // false if the email does not exist

        // password_verify compares the typed password with the saved hash.
        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);          // new session id after login (safer)
            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["user_name"] = $user["name"];

            header("Location: dashboard.php");
            exit;
        }

        // Same message for both cases, so nobody can discover which emails exist.
        $error = "Wrong email or password.";
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = "Something went wrong. Please try again.";
    }
}

$pageTitle = "Login";
require "includes/header.php";
?>

  <main>
    <section class="page-intro">
      <h2>Log In</h2>
      <p>Welcome back! Log in to see your favorites and reviews.</p>
    </section>

    <section class="contact-form auth-form">
      <?php if (isset($_GET["registered"]) && $error === "") { ?>
        <p class="form-success" role="status">Your account is ready. You can log in now.</p>
      <?php } ?>
      <?php if ($error !== "") { ?>
        <p class="form-errors" role="alert"><?php echo e($error); ?></p>
      <?php } ?>

      <form action="login.php" method="post">
        <fieldset>
          <legend>Your Account</legend>

          <label for="email">Email:</label>
          <input type="email" id="email" name="email" value="<?php echo e($email); ?>"
                 autocomplete="email" required>

          <label for="password">Password:</label>
          <input type="password" id="password" name="password"
                 autocomplete="current-password" required>

          <button type="submit">Log In</button>
        </fieldset>
      </form>
      <p>No account yet? <a href="register.php">Register</a></p>
    </section>
  </main>

<?php require "includes/footer.php"; ?>
