<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recipe Explorer | <?php echo e($pageTitle); ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <a href="index.html" class="logo">
      <img src="images/logo.png" alt="Recipe Explorer logo" width="60">
    </a>
    <h1 class="site-title">Recipe Explorer</h1>
    <button type="button" id="menu-btn" class="burger">&#9776; Menu</button>
    <nav class="main-nav">
      <ul class="menu">
        <li><a href="index.html">Home</a></li>
        <li><a href="recipes.php">Recipes</a></li>
        <li><a href="nutrition.html">Nutrition</a></li>
        <li><a href="contact.html">Contact</a></li>
        <?php if (isLoggedIn()) { ?>
          <li><a href="dashboard.php">Dashboard</a></li>
          <li><a href="favorites.php">Favorites</a></li>
          <li><a href="logout.php">Logout</a></li>
        <?php } else { ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php } ?>
      </ul>
    </nav>
  </header>
