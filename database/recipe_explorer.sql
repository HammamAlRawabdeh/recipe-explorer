-- Recipe Explorer - Phase 2 database
-- Import this file in phpMyAdmin (Import tab). It creates the database too.

CREATE DATABASE IF NOT EXISTS recipe_explorer
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE recipe_explorer;

-- One row per registered user. The password column stores a HASH, never the real password.
CREATE TABLE users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(40)  NOT NULL,
  email      VARCHAR(100) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  mobile     VARCHAR(10)  NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ingredients: one per line, written as  quantity|text   e.g. 400|g chicken breast
-- instructions: one step per line
CREATE TABLE recipes (
  recipe_id            INT AUTO_INCREMENT PRIMARY KEY,
  recipe_name          VARCHAR(100) NOT NULL,
  cuisine              VARCHAR(50)  NOT NULL,
  category             VARCHAR(30)  NOT NULL,
  diet                 VARCHAR(20)  NOT NULL DEFAULT 'none',
  image                VARCHAR(100) NOT NULL,
  short_description    VARCHAR(255) NOT NULL,
  prep_time            INT NOT NULL,
  cook_time            INT NOT NULL,
  servings             INT NOT NULL,
  calories_per_serving INT NOT NULL,
  protein              INT NOT NULL,
  carbs                INT NOT NULL,
  fat                  INT NOT NULL,
  fiber                INT NOT NULL,
  sugar                INT NOT NULL,
  ingredients          TEXT NOT NULL,
  instructions         TEXT NOT NULL
) ENGINE=InnoDB;

-- The primary key is the PAIR, so a user cannot add the same recipe twice.
CREATE TABLE favorites (
  user_id   INT NOT NULL,
  recipe_id INT NOT NULL,
  PRIMARY KEY (user_id, recipe_id),
  FOREIGN KEY (user_id)   REFERENCES users(id)          ON DELETE CASCADE,
  FOREIGN KEY (recipe_id) REFERENCES recipes(recipe_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reviews (
  review_id   INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  recipe_id   INT NOT NULL,
  review_text VARCHAR(500) NOT NULL,
  rating      INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)   REFERENCES users(id)          ON DELETE CASCADE,
  FOREIGN KEY (recipe_id) REFERENCES recipes(recipe_id) ON DELETE CASCADE
) ENGINE=InnoDB;
