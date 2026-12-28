// Recipe Explorer - one script shared by all five pages.
// Each part checks that its elements exist before using them, because
// getElementById() returns null on the pages that don't have them.


// ===== Helpers =====

// Position of value in list, or -1 if it isn't there.
function findInArray(list, value) {
  for (let i = 0; i < list.length; i++) {
    if (list[i] === value) {
      return i;
    }
  }
  return -1;
}

function updateFavButton(button, isFavorite) {
  if (isFavorite) {
    button.textContent = "Remove from Favorites";
  } else {
    button.textContent = "Add to Favorites";
  }
  button.setAttribute("aria-pressed", isFavorite);
}


// ===== Menu button (every page) =====

const menuBtn = document.getElementById("menu-btn");
const mainNav = document.querySelector(".main-nav");

if (menuBtn !== null && mainNav !== null) {
  // Phones and tablets start with the menu closed (768px is the same breakpoint as in style.css).
  if (window.innerWidth <= 768) {
    mainNav.style.display = "none";
    menuBtn.setAttribute("aria-expanded", "false");
  } else {
    menuBtn.setAttribute("aria-expanded", "true");
  }

  menuBtn.addEventListener("click", function () {
    if (mainNav.style.display === "none") {
      mainNav.style.display = "block";
      menuBtn.setAttribute("aria-expanded", "true");
    } else {
      mainNav.style.display = "none";
      menuBtn.setAttribute("aria-expanded", "false");
    }
  });

  // If the menu was closed on a narrow window, bring it back when the window gets wide.
  window.addEventListener("resize", function () {
    if (window.innerWidth > 768) {
      mainNav.style.display = "";
      menuBtn.setAttribute("aria-expanded", "true");
    }
  });
}


// ===== Home page: "What Should I Eat Today?" =====

const randomMealBtn = document.getElementById("random-meal-btn");
const randomMealResult = document.getElementById("random-meal-result");

if (randomMealBtn !== null && randomMealResult !== null) {
  // index.php puts the recipes from the database here: [{ id: 1, name: "..." }, ...]
  const meals = JSON.parse(randomMealBtn.getAttribute("data-meals"));

  randomMealBtn.addEventListener("click", function () {
    // a random whole number from 0 to meals.length - 1
    const index = Math.floor(Math.random() * meals.length);
    if (meals.length === 0) {
      randomMealResult.textContent = "Sorry, there are no recipes right now.";
      return;
    }
    randomMealResult.innerHTML = "Today you should try: <strong>" + meals[index].name +
      "</strong>. <a href=\"recipe-details.php?id=" + meals[index].id + "\">See the recipe</a>";
  });
}


// ===== Favorites (every page that has the favorites button) =====

// The buttons are printed by printFavButton() in includes/favorites.php.
// data-recipe-id is the recipe, and aria-pressed is "true" if it's a favorite now.
const favButtons = document.querySelectorAll(".fav-btn[data-recipe-id]");

// Saves the change in the database, then updates the button.
async function toggleFavorite(button) {
  const isFavorite = button.getAttribute("aria-pressed") === "true";

  const formData = new FormData();
  formData.append("recipe_id", button.getAttribute("data-recipe-id"));
  formData.append("action", isFavorite ? "remove" : "add");

  button.disabled = true;     // no double clicks while saving

  try {
    const res = await fetch("toggle-favorite.php", { method: "POST", body: formData });

    if (res.status === 401) {     // 401 = not logged in
      window.location.href = "login.php";
      return;
    }

    const data = await res.json();
    if (data.success) {
      // The dashboard has two lists and two numbers, so load it again with the new data.
      if (document.getElementById("dashboard") !== null) {
        button.disabled = false;     // Firefox can keep a button disabled after a reload
        window.location.reload();
        return;
      }

      updateFavButton(button, data.isFavorite);
      if (!data.isFavorite) {
        removeFavoriteCard(button);
      }
    } else {
      alert(data.message);
    }
  } catch (err) {
    console.error(err);
    alert("Sorry, your favorite could not be saved. Please try again.");
  }

  button.disabled = false;
}

// On favorites.php a removed recipe also leaves the page. Other pages keep the card.
function removeFavoriteCard(button) {
  const favoritesContainer = document.getElementById("favorites-container");
  if (favoritesContainer === null) {
    return;
  }

  button.closest(".recipe-card").remove();

  if (favoritesContainer.querySelector(".recipe-card") === null) {
    document.getElementById("favorites-empty").hidden = false;
  }
}

for (const button of favButtons) {
  button.addEventListener("click", function () {
    toggleFavorite(button);
  });
}


// ===== Recipes page: search, filter and sort =====

const filterForm = document.getElementById("filter-form");
const recipesContainer = document.getElementById("recipes-container");

if (filterForm !== null && recipesContainer !== null) {
  const searchInput = document.getElementById("search");
  const categorySelect = document.getElementById("category");
  const dietSelect = document.getElementById("diet");
  const maxTimeInput = document.getElementById("max-time");
  const maxCaloriesInput = document.getElementById("max-calories");
  const sortSelect = document.getElementById("sort");

  // the "Showing X of Y recipes" line above the cards
  const resultsMessage = document.createElement("p");
  resultsMessage.setAttribute("aria-live", "polite");   // so screen readers read out the new count
  recipesContainer.parentElement.insertBefore(resultsMessage, recipesContainer);

  function getRecipeName(card) {
    return card.querySelector(".recipe-name").textContent;
  }

  function getRecipeNumber(card, className) {
    return Number(card.querySelector(className).textContent);
  }

  // true if card a should go before card b
  function comesBefore(a, b, sortBy) {
    if (sortBy === "az") {
      return getRecipeName(a).localeCompare(getRecipeName(b)) < 0;
    } else if (sortBy === "za") {
      return getRecipeName(a).localeCompare(getRecipeName(b)) > 0;
    } else if (sortBy === "calories") {
      return getRecipeNumber(a, ".recipe-calories") < getRecipeNumber(b, ".recipe-calories");
    } else {
      return getRecipeNumber(a, ".recipe-time") < getRecipeNumber(b, ".recipe-time");
    }
  }

  function sortRecipes() {
    const sortBy = sortSelect.value;

    // querySelectorAll gives a NodeList, which can't be reordered, so copy the cards into an array
    const cards = [];
    for (const card of recipesContainer.querySelectorAll(".recipe-card")) {
      cards.push(card);
    }

    // Selection sort: for each position, find the card that belongs there and swap it in.
    for (let i = 0; i < cards.length - 1; i++) {
      let best = i;
      for (let j = i + 1; j < cards.length; j++) {
        if (comesBefore(cards[j], cards[best], sortBy)) {
          best = j;
        }
      }
      const temp = cards[i];
      cards[i] = cards[best];
      cards[best] = temp;
    }

    // appendChild moves a card that's already on the page, so appending
    // them one by one in sorted order rearranges the grid.
    for (const card of cards) {
      recipesContainer.appendChild(card);
    }
  }

  function filterRecipes() {
    const searchText = searchInput.value.trim().toLowerCase();
    const category = categorySelect.value;
    const diet = dietSelect.value;
    const maxTime = Number(maxTimeInput.value);          // an empty box gives 0, which means no limit
    const maxCalories = Number(maxCaloriesInput.value);

    const cards = recipesContainer.querySelectorAll(".recipe-card");
    let shownCount = 0;

    for (const card of cards) {
      const name = getRecipeName(card).toLowerCase();
      const cardCategory = card.querySelector(".recipe-category").textContent.toLowerCase();
      const classes = card.className.split(" ");   // e.g. ["card", "recipe-card", "dessert", "vegetarian"]
      const time = getRecipeNumber(card, ".recipe-time");
      const calories = getRecipeNumber(card, ".recipe-calories");

      let visible = true;

      if (searchText !== "" && !name.includes(searchText)) {
        visible = false;
      }
      // Category is read from the "Category: ..." text and not from the classes,
      // because the dessert cards also have the vegetarian class (for the diet filter).
      if (category !== "all" && !cardCategory.includes(category)) {
        visible = false;
      }
      if (diet !== "all" && findInArray(classes, diet) === -1) {
        visible = false;
      }
      if (maxTime > 0 && time > maxTime) {
        visible = false;
      }
      if (maxCalories > 0 && calories > maxCalories) {
        visible = false;
      }

      if (visible) {
        card.style.display = "";       // "" lets the CSS decide again
        shownCount++;
      } else {
        card.style.display = "none";
      }
    }

    if (shownCount === 0) {
      resultsMessage.textContent = "No recipes match your search. Try changing the filters.";
    } else {
      resultsMessage.textContent = "Showing " + shownCount + " of " + cards.length + " recipes.";
    }
  }

  function updateRecipes() {
    sortRecipes();
    filterRecipes();
  }

  // Listening on the form catches typing ("input") and drop-down changes ("change") in every field.
  filterForm.addEventListener("input", updateRecipes);
  filterForm.addEventListener("change", updateRecipes);

  // stop Enter from reloading the page
  filterForm.addEventListener("submit", function (e) {
    e.preventDefault();
  });

  // "reset" fires before the fields are actually cleared, so wait a moment before updating.
  filterForm.addEventListener("reset", function () {
    setTimeout(updateRecipes, 0);
  });

  updateRecipes();   // sort A-Z when the page opens
}


// ===== Recipe details page =====

// Ticking an ingredient crosses it out.
const ingredientsList = document.getElementById("ingredients-list");

if (ingredientsList !== null) {
  const checkboxes = ingredientsList.getElementsByTagName("input");   // every input in this list is a checkbox

  for (const box of checkboxes) {
    box.addEventListener("change", function () {
      const label = box.nextElementSibling;    // the <label> right after the checkbox
      if (box.checked) {
        label.style.textDecoration = "line-through";
        label.style.color = "#B6B0A6";
      } else {
        label.style.textDecoration = "none";
        label.style.color = "";
      }
    });
  }
}

// Servings (1 to 5) and the "Calculate Nutrition" button
const servingsInput = document.getElementById("servings");

if (servingsInput !== null) {
  const servingsCount = document.getElementById("servings-count");
  const calTotal = document.getElementById("cal-total");
  const qtySpans = document.querySelectorAll(".qty");

  // The amounts on the page are for the recipe's own servings. We keep a copy of them,
  // so every change is calculated from the originals.
  const originalServings = Number(servingsInput.value);
  const originalQuantities = [];
  for (const span of qtySpans) {
    originalQuantities.push(Number(span.textContent));
  }

  // parseInt("740 kcal") reads the 740 and ignores the " kcal" part.
  const caloriesPerServing = parseInt(document.getElementById("cal-serving").textContent);

  const servingsError = document.createElement("p");
  servingsError.style.color = "#FF6B6B";
  servingsError.setAttribute("aria-live", "polite");
  servingsInput.parentElement.appendChild(servingsError);

  // returns 0 if the value isn't a whole number from 1 to 5
  function getServings() {
    const value = servingsInput.value;
    if (!/^[1-5]$/.test(value)) {
      return 0;
    }
    return Number(value);
  }

  servingsInput.addEventListener("input", function () {
    const servings = getServings();

    if (servings === 0) {
      servingsError.textContent = "Please choose a whole number from 1 to 5.";
      return;
    }
    servingsError.textContent = "";

    for (let i = 0; i < qtySpans.length; i++) {
      const quantity = originalQuantities[i] * servings / originalServings;
      qtySpans[i].textContent = Math.round(quantity * 100) / 100;   // 0.33 and not 0.3333333
    }
    servingsCount.textContent = servings;
    calTotal.textContent = (caloriesPerServing * servings) + " kcal";
    calcResult.style.display = "none";   // the old totals were for a different number of servings
  });

  const calcBtn = document.getElementById("calc-btn");
  const calcResult = document.getElementById("calc-result");
  calcResult.style.display = "none";     // hidden until the button is clicked

  const nutrientIds = ["cal-serving", "protein", "carbs", "fat", "fiber", "sugar"];
  const nutrientNames = ["Calories", "Protein", "Carbohydrates", "Fat", "Fiber", "Sugar"];
  const nutrientUnits = ["kcal", "g", "g", "g", "g", "g"];

  calcBtn.addEventListener("click", function () {
    const servings = getServings();
    if (servings === 0) {
      servingsError.textContent = "Please choose a whole number from 1 to 5 first.";
      return;
    }

    let html = "<strong>Total nutrition for " + servings + " serving(s):</strong><br>";
    for (let i = 0; i < nutrientIds.length; i++) {
      const perServing = parseInt(document.getElementById(nutrientIds[i]).textContent);
      html += nutrientNames[i] + ": " + (perServing * servings) + " " + nutrientUnits[i] + "<br>";
    }

    calcResult.innerHTML = html;
    calcResult.style.display = "block";
  });
}


// ===== Nutrition page: recipes from TheMealDB =====

const apiContainer = document.getElementById("api-container");

if (apiContainer !== null) {
  const refreshBtn = document.getElementById("refresh-btn");
  const apiStatus = document.getElementById("api-status");
  const API_URL = "https://www.themealdb.com/api/json/v1/1/random.php";
  const NUMBER_OF_RECIPES = 6;

  apiStatus.setAttribute("aria-live", "polite");

  // Turns one meal object from the API into a recipe card.
  function createMealCard(meal) {
    const card = document.createElement("article");
    card.className = "card recipe-card";

    const img = document.createElement("img");
    img.src = meal.strMealThumb;
    img.alt = "Photo of " + meal.strMeal;

    const title = document.createElement("h3");
    title.textContent = meal.strMeal;

    // A few meals have null here, which would show up as "null" on the card.
    let category = meal.strCategory;
    let cuisine = meal.strArea;
    if (!category) {
      category = "Unknown";
    }
    if (!cuisine) {
      cuisine = "Unknown";
    }
    const info = document.createElement("p");
    info.textContent = "Category: " + category + " | Cuisine: " + cuisine;

    const ingredientsTitle = document.createElement("p");
    ingredientsTitle.innerHTML = "<strong>Ingredients:</strong>";

    // Ingredients come in separate keys, strIngredient1 to strIngredient20 (same for strMeasure).
    // The unused ones are empty or null, so they're skipped.
    const list = document.createElement("ul");
    for (let i = 1; i <= 20; i++) {
      const ingredient = meal["strIngredient" + i];
      let measure = meal["strMeasure" + i];

      if (ingredient && ingredient.trim() !== "") {
        if (!measure) {
          measure = "";
        }
        const item = document.createElement("li");
        item.textContent = measure.trim() + " " + ingredient.trim();
        list.appendChild(item);
      }
    }

    const calories = document.createElement("p");
    calories.textContent = "Estimated calories per serving: not provided by this API.";

    card.append(img, title, info, ingredientsTitle, list, calories);

    // not every meal links to its original recipe
    if (meal.strSource) {
      const link = document.createElement("a");
      link.href = meal.strSource;
      link.target = "_blank";
      link.className = "btn";
      link.textContent = "Full Recipe";
      card.appendChild(link);
    }

    return card;
  }

  async function loadRecipes() {
    apiContainer.innerHTML = "";
    refreshBtn.setAttribute("disabled", "");   // no double clicks while loading

    const shownIds = [];
    let attempts = 0;

    try {
      // random.php returns only one meal, so we call it a few times and skip repeats.
      // The 12-try limit stops the loop if the API keeps sending meals we already have.
      while (shownIds.length < NUMBER_OF_RECIPES && attempts < 12) {
        attempts++;
        apiStatus.textContent = "Loading recipe " + (shownIds.length + 1) + " of " + NUMBER_OF_RECIPES + "...";

        const res = await fetch(API_URL);
        const data = await res.json();

        if (data.meals !== null) {
          const meal = data.meals[0];
          if (findInArray(shownIds, meal.idMeal) === -1) {
            shownIds.push(meal.idMeal);
            apiContainer.appendChild(createMealCard(meal));
          }
        }
      }
      apiStatus.textContent = "Showing " + shownIds.length + " random recipes from TheMealDB.";
    } catch (err) {
      console.error(err);
      apiStatus.textContent = "Sorry, the recipes could not be loaded. Check your internet connection and press Refresh.";
    }

    refreshBtn.removeAttribute("disabled");
  }

  refreshBtn.addEventListener("click", loadRecipes);
  loadRecipes();
}


// ===== Contact page: form validation =====

const contactForm = document.getElementById("contact-form");

if (contactForm !== null) {
  // Turn off the browser's own popups so our messages show instead.
  // The required/pattern attributes stay in the HTML as a fallback if JavaScript is off.
  contactForm.setAttribute("novalidate", "");

  const formMessage = document.getElementById("form-message");

  // red error text that screen readers read out
  const errorSpans = document.querySelectorAll(".error");
  for (const span of errorSpans) {
    span.style.color = "#FF6B6B";
    span.setAttribute("aria-live", "polite");
  }

  // Shows the message under a field, or clears it when message is "".
  // The error span's id is the field id + "-error". Returns true if the field is valid.
  function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorSpan = document.getElementById(fieldId + "-error");
    errorSpan.textContent = message;

    if (field !== null) {    // gender has no single input with that id
      if (message === "") {
        field.style.borderColor = "";
        field.setAttribute("aria-invalid", "false");
      } else {
        field.style.borderColor = "#FF6B6B";
        field.setAttribute("aria-invalid", "true");
      }
    }
    return message === "";
  }

  function validateName() {
    const value = document.getElementById("fullname").value.trim();
    const pattern = /^[A-Za-z ]{3,40}$/;
    if (!pattern.test(value)) {
      return showError("fullname", "Name must be 3-40 letters (English letters and spaces only).");
    }
    return showError("fullname", "");
  }

  function validateEmail() {
    const value = document.getElementById("email").value.trim();
    const pattern = /^[\w.-]+@[\w.-]+\.[A-Za-z]{2,}$/;
    if (!pattern.test(value)) {
      return showError("email", "Please enter a valid email, for example name@domain.jo");
    }
    return showError("email", "");
  }

  function validatePhone() {
    const value = document.getElementById("phone").value.trim();
    const pattern = /^07\d{8}$/;      // 07 and then 8 more digits (10 in total)
    if (!pattern.test(value)) {
      return showError("phone", "Phone must be 10 digits and start with 07.");
    }
    return showError("phone", "");
  }

  function validateGender() {
    const male = document.getElementById("male").checked;
    const female = document.getElementById("female").checked;
    if (!male && !female) {
      return showError("gender", "Please choose your gender.");
    }
    return showError("gender", "");
  }

  function validateDob() {
    const value = document.getElementById("dob").value;   // "YYYY-MM-DD", or "" when empty
    const pattern = /^\d{4}-\d{2}-\d{2}$/;
    if (!pattern.test(value)) {
      return showError("dob", "Please enter your date of birth.");
    }
    // Dates written as YYYY-MM-DD compare correctly as plain strings.
    if (value < "1940-01-01" || value > "2015-12-31") {
      return showError("dob", "Date of birth must be between 1940 and 2015.");
    }
    return showError("dob", "");
  }

  // shared by weight and height
  function validateNumber(fieldId, min, max, label) {
    const value = document.getElementById(fieldId).value.trim();
    if (!/^\d+$/.test(value)) {
      return showError(fieldId, label + " must be a whole number.");
    }
    const number = Number(value);
    if (number < min || number > max) {
      return showError(fieldId, label + " must be between " + min + " and " + max + ".");
    }
    return showError(fieldId, "");
  }

  function validateWeight() {
    return validateNumber("weight", 20, 250, "Weight (kg)");
  }

  function validateHeight() {
    return validateNumber("height", 100, 230, "Height (cm)");
  }

  function validateSubject() {
    if (document.getElementById("subject").value === "") {
      return showError("subject", "Please choose a subject.");
    }
    return showError("subject", "");
  }

  function validateMessage() {
    const value = document.getElementById("message").value.trim();
    if (value.length < 10 || value.length > 500) {
      return showError("message", "Message must be 10-500 characters (you wrote " + value.length + ").");
    }
    return showError("message", "");
  }

  // Errors first show up when Send is pressed. After that, a field is checked
  // again while the user types, so its error goes away as soon as it's fixed.
  // (We don't check on blur: the error text pushed the page down and the
  // Send/Clear buttons moved away before the click finished.)
  function recheckOnInput(inputId, errorId, validator) {
    document.getElementById(inputId).addEventListener("input", function () {
      if (document.getElementById(errorId).textContent !== "") {
        validator();
      }
    });
  }

  recheckOnInput("fullname", "fullname-error", validateName);
  recheckOnInput("email", "email-error", validateEmail);
  recheckOnInput("phone", "phone-error", validatePhone);
  recheckOnInput("male", "gender-error", validateGender);
  recheckOnInput("female", "gender-error", validateGender);
  recheckOnInput("dob", "dob-error", validateDob);
  recheckOnInput("weight", "weight-error", validateWeight);
  recheckOnInput("height", "height-error", validateHeight);
  recheckOnInput("subject", "subject-error", validateSubject);
  recheckOnInput("message", "message-error", validateMessage);

  contactForm.addEventListener("submit", function (e) {
    e.preventDefault();    // no server in Phase 1, so the form is never really sent

    // Run every check instead of stopping at the first error, so all the messages show at once.
    const results = [
      validateName(), validateEmail(), validatePhone(), validateGender(), validateDob(),
      validateWeight(), validateHeight(), validateSubject(), validateMessage()
    ];

    let allValid = true;
    for (const result of results) {
      if (!result) {
        allValid = false;
      }
    }

    if (allValid) {
      const name = document.getElementById("fullname").value.trim();
      formMessage.style.color = "#7CD992";
      formMessage.textContent = "Thank you, " + name + "! Your message has been sent.";
    } else {
      formMessage.style.color = "#FF6B6B";
      formMessage.textContent = "Please fix the errors above and try again.";
    }
  });

  // Clear also removes the error messages and red borders.
  contactForm.addEventListener("reset", function () {
    const fieldIds = ["fullname", "email", "phone", "gender", "dob", "weight", "height", "subject", "message"];
    for (const id of fieldIds) {
      showError(id, "");
    }
    formMessage.textContent = "";
  });
}
