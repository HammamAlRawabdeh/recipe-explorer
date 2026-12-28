<?php
require_once "includes/session.php";

$pageTitle = "Nutrition";
require "includes/header.php";
?>

  <main>
    <section class="page-intro">
      <h2>Nutrition Explorer</h2>
      <p>
        On this page recipes are loaded live from a public recipe API using JavaScript.
        For each recipe you can see its name, image, ingredients and estimated calories.
        Press "Refresh" to load new recipes.
      </p>
    </section>

    <section class="api-section">
      <h2>Recipes from the API</h2>
      <button type="button" id="refresh-btn" class="btn">Refresh</button>
      <p id="api-status">Loading recipes&hellip;</p>

      <!-- empty on purpose: main.js fills it with recipe cards from TheMealDB -->
      <div class="cards" id="api-container"></div>
    </section>
  </main>

<?php require "includes/footer.php"; ?>
