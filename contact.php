<?php
require_once "includes/session.php";

$pageTitle = "Contact";
require "includes/header.php";
?>

  <main>
    <section class="page-intro">
      <h2>Contact Us</h2>
      <p>Meet the team behind Recipe Explorer, or send us a message.</p>
    </section>

    <section class="team">
      <h2>Our Team &ndash; Group 11</h2>
      <div class="cards">
        <article class="card team-card">
          <figure>
            <img src="images/team-hammam.jpg" alt="Photo of Hammam Al-Rawabdeh">
          </figure>
          <h3>Hammam Al-Rawabdeh</h3>
          <p>Role: Team Leader &amp; JavaScript</p>
          <p>Email: <a href="mailto:ham20230438@std.psut.edu.jo">ham20230438@std.psut.edu.jo</a></p>
        </article>
        <article class="card team-card">
          <figure>
            <img src="images/team-abdullah.jpg" alt="Photo of Abdullah Alnawaiseh">
          </figure>
          <h3>Abdullah Alnawaiseh</h3>
          <p>Role: CSS &amp; Responsive Design</p>
          <p>Email: <a href="mailto:abd20231336@std.psut.edu.jo">abd20231336@std.psut.edu.jo</a></p>
        </article>
        <article class="card team-card">
          <figure>
            <img src="images/team-layla.jpg" alt="Photo of Layla Shaban">
          </figure>
          <h3>Layla Shaban</h3>
          <p>Role: HTML Structure &amp; Content</p>
          <p>Email: <a href="mailto:lay20231070@std.psut.edu.jo">lay20231070@std.psut.edu.jo</a></p>
        </article>
      </div>
    </section>

    <section class="contact-form">
      <h2>Send Us a Message</h2>
      <form id="contact-form" action="contact.php" method="post">
        <fieldset>
          <legend>Your Information</legend>

          <label for="fullname">Full Name:</label>
          <input type="text" id="fullname" name="fullname" placeholder="e.g. Sara Ahmad"
                 minlength="3" maxlength="40" pattern="[A-Za-z ]+" required>
          <span class="error" id="fullname-error"></span>
          <br>

          <label for="email">Email:</label>
          <input type="email" id="email" name="email" placeholder="youremail@domain.jo" required>
          <span class="error" id="email-error"></span>
          <br>

          <label for="phone">Phone (10 digits):</label>
          <input type="text" id="phone" name="phone" placeholder="07XXXXXXXX"
                 maxlength="10" pattern="[0-9]{10}" required>
          <span class="error" id="phone-error"></span>
          <br>

          <span id="gender-label">Gender:</span>
          <span role="radiogroup" aria-labelledby="gender-label">
            <input type="radio" id="male" name="gender" value="male">
            <label for="male">Male</label>
            <input type="radio" id="female" name="gender" value="female">
            <label for="female">Female</label>
          </span>
          <span class="error" id="gender-error"></span>
          <br>

          <label for="dob">Date of Birth:</label>
          <input type="date" id="dob" name="dob" min="1940-01-01" max="2015-12-31" required>
          <span class="error" id="dob-error"></span>
          <br>

          <label for="weight">Weight (kg):</label>
          <input type="number" id="weight" name="weight" min="20" max="250" step="1" required>
          <span class="error" id="weight-error"></span>
          <br>

          <label for="height">Height (cm):</label>
          <input type="number" id="height" name="height" min="100" max="230" step="1" required>
          <span class="error" id="height-error"></span>
        </fieldset>

        <fieldset>
          <legend>Your Message</legend>

          <label for="subject">Subject:</label>
          <select id="subject" name="subject" required>
            <option value="" selected>-- Choose a subject --</option>
            <option value="recipe">Recipe question</option>
            <option value="nutrition">Nutrition advice</option>
            <option value="suggestion">Suggest a recipe</option>
            <option value="other">Other</option>
          </select>
          <span class="error" id="subject-error"></span>
          <br>

          <label for="message">Message:</label><br>
          <textarea id="message" name="message" rows="5" cols="40"
                    minlength="10" maxlength="500" placeholder="Write your message here..." required></textarea>
          <span class="error" id="message-error"></span>
          <br>

          <input type="checkbox" id="newsletter" name="newsletter">
          <label for="newsletter">Send me new recipes by email</label>
          <br>

          <button type="submit" id="send-btn">Send</button>
          <button type="reset" id="clear-btn">Clear</button>
          <p id="form-message"></p>
        </fieldset>
      </form>
    </section>

    <section class="reach-us">
      <h2>How to Reach Us?</h2>
      <p>Princess Sumaya University for Technology, Khalil Al-Saket St, Al-Jubeiha, Amman, Jordan</p>
      <div id="map">
        <iframe src="https://maps.google.com/maps?q=Princess%20Sumaya%20University%20for%20Technology&amp;z=15&amp;output=embed"
                title="Map with a pin on Princess Sumaya University for Technology" loading="lazy"></iframe>
      </div>
      <p><a href="https://www.google.com/maps?q=Princess+Sumaya+University+for+Technology" target="_blank">Open in Google Maps</a></p>
    </section>
  </main>

<?php require "includes/footer.php"; ?>
