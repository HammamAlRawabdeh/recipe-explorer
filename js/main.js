/* =========================================================
   Recipe Explorer - main.js
   One script file shared by all 5 pages.
   Each section first checks that its elements exist,
   because getElementById() returns null on the other pages.
   ========================================================= */


/* ---------------------------------------------------------
   0. HELPER FUNCTIONS (used by more than one section)
   --------------------------------------------------------- */

// Returns the position of value inside list, or -1 if it is not there.
function findInArray(list, value) {
  for (let i = 0; i < list.length; i++) {
    if (list[i] === value) {
      return i;
    }
  }
  return -1;
}

// Reads the favorites array from localStorage.
// localStorage only stores strings, so we use JSON.parse to get the array back.
function getFavorites() {
  const saved = localStorage.getItem("favorites");
  if (saved === null) {
    return [];
  }
  return JSON.parse(saved);
}

// Saves the favorites array into localStorage as a JSON string.
function saveFavorites(list) {
  localStorage.setItem("favorites", JSON.stringify(list));
}

// Changes the text of a favorite button to match its state.
function updateFavButton(button, isFavorite) {
  if (isFavorite) {
    button.textContent = "Remove from Favorites";
  } else {
    button.textContent = "Add to Favorites";
  }
  button.setAttribute("aria-pressed", isFavorite);
}


/* ---------------------------------------------------------
   1. BURGER MENU - show / hide the navigation (all pages)
   --------------------------------------------------------- */

const menuBtn = document.getElementById("menu-btn");
const mainNav = document.querySelector(".main-nav");

if (menuBtn !== null && mainNav !== null) {
  // On small screens start with the menu closed.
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

  // If the window becomes wide again, always show the menu.
  window.addEventListener("resize", function () {
    if (window.innerWidth > 768) {
      mainNav.style.display = "";
      menuBtn.setAttribute("aria-expanded", "true");
    }
  });
}


/* ---------------------------------------------------------
   2. HOME PAGE - "What Should I Eat Today?" button
   --------------------------------------------------------- */

const randomMealBtn = document.getElementById("random-meal-btn");
const randomMealResult = document.getElementById("random-meal-result");

if (randomMealBtn !== null && randomMealResult !== null) {
  const meals = [
    "Chicken Shawarma Sandwich",
    "Lemon Garlic Chicken Wings",
    "Beef Burger",
    "Kofta Burgers",
    "Baked Salmon",
    "Prawn Stir-Fry",
    "Vegetable Shepherd's Pie",
    "Falafel Pita Sandwich",
    "Chocolate Gateau",
    "Passion Fruit Mousse"
  ];

  randomMealBtn.addEventListener("click", function () {
    // Math.random() gives a number from 0 up to (not including) 1.
    // Multiplying by meals.length and rounding down gives an index 0..9.
    const index = Math.floor(Math.random() * meals.length);
    randomMealResult.innerHTML = "Today you should try: <strong>" + meals[index] +
      "</strong>. <a href=\"recipes.html\">Find it in our recipes</a>";
  });
}


/* ---------------------------------------------------------
   3. FAVORITES - "Add to Favorites" buttons (recipes + details)
   --------------------------------------------------------- */

const favButtons = document.querySelectorAll(".fav-btn");

for (const button of favButtons) {
  // Find the recipe name for this button.
  // On recipes.html the name is inside the same card (the button's parent).
  // On recipe-details.html the name is the heading with id="recipe-name".
  let nameElement = button.parentElement.querySelector(".recipe-name");
  if (nameElement === null) {
    nameElement = document.getElementById("recipe-name");
  }
  const recipeName = nameElement.textContent;

  // When the page loads, show the correct text for recipes saved before.
  updateFavButton(button, findInArray(getFavorites(), recipeName) !== -1);

  button.addEventListener("click", function () {
    const favorites = getFavorites();
    const index = findInArray(favorites, recipeName);

    if (index === -1) {
      favorites.push(recipeName);      // not saved yet -> add it
    } else {
      favorites.splice(index, 1);      // already saved -> remove it
    }

    saveFavorites(favorites);
    updateFavButton(button, index === -1);
  });
}


/* ---------------------------------------------------------
   4. RECIPES PAGE - search, filter and sort
   --------------------------------------------------------- */

const filterForm = document.getElementById("filter-form");
const recipesContainer = document.getElementById("recipes-container");

if (filterForm !== null && recipesContainer !== null) {
  const searchInput = document.getElementById("search");
  const categorySelect = document.getElementById("category");
  const dietSelect = document.getElementById("diet");
  const maxTimeInput = document.getElementById("max-time");
  const maxCaloriesInput = document.getElementById("max-calories");
  const sortSelect = document.getElementById("sort");

  // A paragraph created with JS to tell the user how many recipes are shown.
  const resultsMessage = document.createElement("p");
  resultsMessage.setAttribute("aria-live", "polite");   // screen readers announce changes
  recipesContainer.parentElement.insertBefore(resultsMessage, recipesContainer);

  // Small helpers that read data from a card.
  function getRecipeName(card) {
    return card.querySelector(".recipe-name").textContent;
  }

  function getRecipeNumber(card, className) {
    return Number(card.querySelector(className).textContent);
  }

  // true if card "a" should come before card "b" for the chosen sort.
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

    // Copy the cards into a normal array so we can reorder them.
    const cards = [];
    for (const card of recipesContainer.querySelectorAll(".recipe-card")) {
      cards.push(card);
    }

    // Selection sort: for every position, find the card that should go there.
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

    // appendChild on an element that is already on the page MOVES it to the end.
    // Appending all cards in sorted order puts them in that order on the page.
    for (const card of cards) {
      recipesContainer.appendChild(card);
    }
  }

  function filterRecipes() {
    const searchText = searchInput.value.trim().toLowerCase();
    const category = categorySelect.value;
    const diet = dietSelect.value;
    const maxTime = Number(maxTimeInput.value);          // empty box -> 0 -> no limit
    const maxCalories = Number(maxCaloriesInput.value);

    const cards = recipesContainer.querySelectorAll(".recipe-card");
    let shownCount = 0;

    for (const card of cards) {
      const name = getRecipeName(card).toLowerCase();
      const cardCategory = card.querySelector(".recipe-category").textContent.toLowerCase();  // "category: dessert"
      const classes = card.className.split(" ");   // e.g. ["card", "recipe-card", "dessert", "vegetarian"]
      const time = getRecipeNumber(card, ".recipe-time");
      const calories = getRecipeNumber(card, ".recipe-calories");

      let visible = true;

      if (searchText !== "" && !name.includes(searchText)) {
        visible = false;
      }
      // Category comes from the "Category: ..." text; diet comes from the card's classes,
      // because a dessert can also be vegetarian.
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
        card.style.display = "";       // "" = go back to the CSS default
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

  // One listener on the whole form catches typing in any field ("input")
  // and choosing from any drop-down list ("change").
  filterForm.addEventListener("input", updateRecipes);
  filterForm.addEventListener("change", updateRecipes);

  // Pressing Enter must not reload the page.
  filterForm.addEventListener("submit", function (e) {
    e.preventDefault();
  });

  // The "reset" event happens BEFORE the browser clears the fields,
  // so we wait (setTimeout 0) until they are cleared and then update.
  filterForm.addEventListener("reset", function () {
    setTimeout(updateRecipes, 0);
  });

  updateRecipes();   // apply the default sort (A-Z) when the page opens
}


/* ---------------------------------------------------------
   5. RECIPE DETAILS PAGE
   --------------------------------------------------------- */

// 5a. Ingredient checkboxes -> line-through
const ingredientsList = document.getElementById("ingredients-list");

if (ingredientsList !== null) {
  const checkboxes = ingredientsList.getElementsByTagName("input");   // all inputs here are checkboxes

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

// 5b. Serving adjustment (1 to 5) + 5c. Calculate Nutrition
const servingsInput = document.getElementById("servings");

if (servingsInput !== null) {
  const servingsCount = document.getElementById("servings-count");
  const calTotal = document.getElementById("cal-total");
  const qtySpans = document.querySelectorAll(".qty");

  // The quantities in the HTML are for the original number of servings (2).
  // We save them once, so we always calculate from the original values.
  const originalServings = Number(servingsInput.value);
  const originalQuantities = [];
  for (const span of qtySpans) {
    originalQuantities.push(Number(span.textContent));
  }

  // parseInt("740 kcal") reads the number at the start and ignores " kcal".
  const caloriesPerServing = parseInt(document.getElementById("cal-serving").textContent);

  // Error message element created with JS under the servings box.
  const servingsError = document.createElement("p");
  servingsError.style.color = "#FF6B6B";
  servingsError.setAttribute("aria-live", "polite");
  servingsInput.parentElement.appendChild(servingsError);

  function getServings() {
    const value = servingsInput.value;
    // Only one digit from 1 to 5 is accepted.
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
      qtySpans[i].textContent = originalQuantities[i] * servings / originalServings;
    }
    servingsCount.textContent = servings;
    calTotal.textContent = (caloriesPerServing * servings) + " kcal";
    calcResult.style.display = "none";   // old result is no longer correct -> hide it
  });

  // 5c. "Calculate Nutrition" - totals for the chosen number of servings.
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


/* ---------------------------------------------------------
   6. NUTRITION PAGE - recipes from TheMealDB public API
   --------------------------------------------------------- */

const apiContainer = document.getElementById("api-container");

if (apiContainer !== null) {
  const refreshBtn = document.getElementById("refresh-btn");
  const apiStatus = document.getElementById("api-status");
  const API_URL = "https://www.themealdb.com/api/json/v1/1/random.php";
  const NUMBER_OF_RECIPES = 6;

  apiStatus.setAttribute("aria-live", "polite");

  // Builds one recipe card (an <article>) from one meal object of the API.
  function createMealCard(meal) {
    const card = document.createElement("article");
    card.className = "card recipe-card";

    const img = document.createElement("img");
    img.src = meal.strMealThumb;
    img.alt = "Photo of " + meal.strMeal;

    const title = document.createElement("h3");
    title.textContent = meal.strMeal;

    // Some meals come back with null for category or cuisine, so we use a default text.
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

    // The API gives up to 20 ingredients in separate keys:
    // strIngredient1 ... strIngredient20 and strMeasure1 ... strMeasure20.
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

    // Some meals have a link to the original recipe.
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
    apiContainer.innerHTML = "";        // remove the old cards
    refreshBtn.setAttribute("disabled", "");   // stop double clicks while loading

    const shownIds = [];
    let attempts = 0;

    try {
      // random.php returns ONE meal, so we ask several times.
      // We skip a meal if we already have it (same id).
      while (shownIds.length < NUMBER_OF_RECIPES && attempts < 12) {
        attempts++;
        apiStatus.textContent = "Loading recipe " + (shownIds.length + 1) + " of " + NUMBER_OF_RECIPES + "...";

        const res = await fetch(API_URL);
        const data = await res.json();      // JSON text -> JavaScript object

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
  loadRecipes();     // load the first recipes when the page opens
}


/* ---------------------------------------------------------
   7. CONTACT PAGE - form validation with RegEx + JS
   --------------------------------------------------------- */

const contactForm = document.getElementById("contact-form");

if (contactForm !== null) {
  // Turn off the browser's own bubbles so OUR JavaScript messages are shown.
  // (The HTML pattern/required attributes are still there as a first check.)
  contactForm.setAttribute("novalidate", "");

  const formMessage = document.getElementById("form-message");

  // Make every error <span> red and announced by screen readers.
  const errorSpans = document.querySelectorAll(".error");
  for (const span of errorSpans) {
    span.style.color = "#FF6B6B";
    span.setAttribute("aria-live", "polite");
  }

  // Shows (or clears) the error for one field.
  // fieldId is the input id; its error span has id fieldId + "-error".
  function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorSpan = document.getElementById(fieldId + "-error");
    errorSpan.textContent = message;

    if (field !== null) {
      if (message === "") {
        field.style.borderColor = "";
        field.setAttribute("aria-invalid", "false");
      } else {
        field.style.borderColor = "#FF6B6B";
        field.setAttribute("aria-invalid", "true");
      }
    }
    return message === "";    // true = this field is valid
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
    const pattern = /^07\d{8}$/;      // 07 + 8 digits = 10 digits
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
    const value = document.getElementById("dob").value;   // format "YYYY-MM-DD" or ""
    const pattern = /^\d{4}-\d{2}-\d{2}$/;
    if (!pattern.test(value)) {
      return showError("dob", "Please enter your date of birth.");
    }
    // Dates in "YYYY-MM-DD" format can be compared as strings.
    if (value < "1940-01-01" || value > "2015-12-31") {
      return showError("dob", "Date of birth must be between 1940 and 2015.");
    }
    return showError("dob", "");
  }

  // Weight and height use the same rules, so one function checks both.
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

  // Errors first appear when the user presses Send (the "submit" event below).
  // After that, while the user types or chooses ("input" event), we check the
  // field again, so its error disappears as soon as it becomes correct.
  // (We do NOT check on "blur": an error appearing on blur pushes the page down,
  //  and the Send/Clear button can move away from the mouse before the click ends.)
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
    e.preventDefault();    // Phase 1 has no server, so never really send the form

    // Run ALL checks (not stop at the first error) so every message is shown.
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

  // The Clear button also removes all error messages and red borders.
  contactForm.addEventListener("reset", function () {
    const fieldIds = ["fullname", "email", "phone", "gender", "dob", "weight", "height", "subject", "message"];
    for (const id of fieldIds) {
      showError(id, "");
    }
    formMessage.textContent = "";
  });
}
