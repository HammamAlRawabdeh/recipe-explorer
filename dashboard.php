<?php
require_once "includes/session.php";
requireLogin();         // visitors who are not logged in stop here

$pageTitle = "Dashboard";
require "includes/header.php";
?>

  <main>
    <section class="page-intro">
      <h2>Welcome, <?php echo e($_SESSION["user_name"]); ?>!</h2>
      <p>This is your dashboard. Your favorite recipes will appear here.</p>
    </section>
  </main>

<?php require "includes/footer.php"; ?>
