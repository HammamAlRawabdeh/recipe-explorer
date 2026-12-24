-- Recipe Explorer - recipe data (11 recipes)
-- Import this AFTER recipe_explorer.sql, one time only.
-- Nutrition values are estimates per serving. \n means a new line.

USE recipe_explorer;

INSERT INTO recipes
  (recipe_id, recipe_name, cuisine, category, diet, image, short_description, prep_time, cook_time, servings, calories_per_serving, protein, carbs, fat, fiber, sugar, ingredients, instructions)
VALUES
(1, 'Chicken Shawarma Sandwich', 'Middle Eastern', 'Chicken', 'none', 'images/chicken-shawarma.jpg', 'Spiced grilled chicken wrapped in bread with garlic sauce and pickles.', 40, 12, 2, 740, 54, 56, 31, 3, 4,
 '400|g chicken breast\n2|large pita or saj breads\n4|tbsp plain yogurt\n1|lemon (juice)\n3|garlic cloves\n2|tsp shawarma spice mix\n2|tbsp olive oil\n1|tomato\n4|pickled cucumbers\n2|tbsp garlic sauce (toum)',
 'Cut the chicken into thin strips.\nMix the yogurt, lemon juice, garlic, spice mix and 1 tbsp olive oil.\nAdd the chicken to the mix and leave it for at least 30 minutes.\nSlice the tomato and pickles.\nHeat the rest of the oil in a pan and cook the chicken for 10-12 minutes.\nSpread the garlic sauce on the bread.\nAdd the chicken, tomato and pickles, roll the bread tightly and serve.'),

(2, 'Lemon Garlic Chicken Wings', 'American', 'Chicken', 'none', 'images/lemon-chicken.jpg', 'Crispy chicken wings with cumin, lemon and garlic.', 10, 40, 3, 400, 31, 3, 29, 1, 0,
 '600|g chicken wings\n1|tbsp olive oil\n2|tbsp lemon juice\n4|garlic cloves, crushed\n2|tsp ground cumin\n1|tsp paprika\n0.5|tsp salt\n1|lemon, cut into wedges',
 'Heat the oven to 200 C and line a baking tray with baking paper.\nMix the olive oil, lemon juice, garlic, cumin, paprika and salt in a large bowl.\nAdd the chicken wings and turn them until they are well coated.\nSpread the wings on the tray in one layer.\nBake for 40 minutes, turning them halfway, until browned and cooked through.\nServe hot with the lemon wedges.'),

(3, 'Beef Burger', 'American', 'Beef', 'none', 'images/beef-burger.jpg', 'Homemade beef burger with cheese, egg, lettuce and tomato.', 10, 15, 2, 690, 42, 39, 40, 3, 8,
 '250|g minced beef\n2|burger buns\n2|slices cheddar cheese\n2|eggs\n2|lettuce leaves\n1|tomato, sliced\n1|onion, sliced\n1|tbsp olive oil\n0.5|tsp salt',
 'Season the minced beef with the salt and shape it into 2 patties.\nHeat the oil in a pan, cook the onion for 5 minutes until soft, then set it aside.\nCook the patties for about 4 minutes on each side, until cooked through.\nPut a slice of cheese on each patty for the last minute.\nFry the eggs in the same pan until the whites are set.\nToast the buns, then add the lettuce, patties, tomato, onion and eggs.\nClose the burgers and serve immediately.'),

(4, 'Kofta Burgers', 'Middle Eastern', 'Beef', 'none', 'images/beef-kofta.jpg', 'Spiced minced beef kofta served in warm pita bread.', 15, 15, 4, 490, 30, 40, 24, 3, 5,
 '500|g minced beef\n4|small pita breads\n1|onion, grated\n3|tbsp chopped parsley\n2|tsp mixed spice (cumin, coriander, paprika)\n4|tbsp red pepper dip\n1|tomato, chopped\n1|small cucumber, chopped\n0.5|tsp salt',
 'Mix the minced beef, onion, parsley, spices and salt with your hands.\nShape the mixture into 4 thick patties.\nCook the kofta in a hot grill pan for 6 to 7 minutes on each side, until cooked through.\nMix the tomato and cucumber to make a quick salad.\nWarm the pita breads and cut them open.\nSpread the red pepper dip inside, then add the kofta and salad and serve.'),

(5, 'Baked Salmon', 'Mediterranean', 'Seafood', 'none', 'images/grilled-salmon.jpg', 'Salmon baked with dill, lemon and cherry tomatoes.', 10, 15, 2, 400, 32, 11, 25, 3, 6,
 '300|g salmon fillets\n200|g cherry tomatoes\n1|tbsp olive oil\n1|tbsp chopped dill\n1|lemon\n150|g red cabbage, shredded\n0.5|tsp salt',
 'Heat the oven to 200 C and line a baking tray with baking paper.\nPut the salmon and cherry tomatoes on the tray.\nDrizzle with the olive oil, then add the salt, dill and the juice of half the lemon.\nBake for 12 to 15 minutes, until the salmon flakes easily with a fork.\nSlice the rest of the lemon.\nServe the salmon with the tomatoes, red cabbage and lemon slices.'),

(6, 'Prawn Stir-Fry', 'Asian', 'Seafood', 'none', 'images/shrimp-pasta.jpg', 'Quick prawns stir fried with noodles, greens and soy sauce.', 15, 15, 2, 580, 39, 77, 13, 4, 11,
 '180|g dried noodles\n250|g peeled prawns\n200|g bok choy\n3|tbsp soy sauce\n1|tbsp honey\n2|garlic cloves, crushed\n1.5|tbsp sesame oil',
 'Cook the noodles as the packet says, then drain them.\nMix the soy sauce and honey in a small bowl.\nHeat the sesame oil in a wok over high heat.\nCook the garlic and prawns for 2 to 3 minutes, until the prawns turn pink.\nAdd the bok choy and cook for 2 minutes.\nAdd the noodles and sauce, toss for 2 minutes and serve.'),

(7, 'Vegetable Shepherd''s Pie', 'British', 'Vegetarian', 'vegetarian', 'images/veg-stir-fry.jpg', 'Lentils and vegetables baked under creamy mashed potato.', 20, 50, 4, 400, 15, 66, 9, 10, 8,
 '800|g potatoes, peeled\n150|g dried brown lentils\n2|carrots, chopped\n1|onion, chopped\n2|tbsp tomato paste\n400|ml vegetable stock\n80|ml milk\n20|g butter\n1|tbsp olive oil',
 'Heat the oven to 200 C.\nHeat the olive oil in a pot and cook the onion and carrots for 5 minutes.\nAdd the lentils, tomato paste and stock, then simmer for 25 minutes until the lentils are soft.\nMeanwhile, boil the potatoes for 15 to 20 minutes, then drain them.\nMash the potatoes with the milk and butter.\nPut the lentils in a baking dish and spread the mash on top.\nBake for 20 minutes, until the top is golden.'),

(8, 'Falafel Pita Sandwich', 'Middle Eastern', 'Vegetarian', 'vegan', 'images/falafel-wrap.jpg', 'Crispy falafel with salad and tahini in bread.', 25, 15, 4, 500, 17, 68, 19, 11, 7,
 '400|g canned chickpeas, drained\n4|small pita breads\n1|onion, chopped\n3|garlic cloves\n4|tbsp chopped parsley\n2|tsp ground cumin\n3|tbsp flour\n3|tbsp olive oil\n3|tbsp tahini\n1|cucumber, chopped\n1|tomato, chopped',
 'Dry the chickpeas well with a clean towel.\nBlend the chickpeas, onion, garlic, parsley, cumin and flour into a rough paste.\nShape the paste into 12 small balls and flatten them slightly.\nHeat the oil in a pan and fry the falafel for 3 to 4 minutes on each side, until crisp.\nMix the tahini with a little water to make a smooth sauce.\nFill the pita breads with the falafel, cucumber and tomato.\nAdd the tahini sauce and serve.'),

(9, 'Chocolate Gateau', 'French', 'Dessert', 'vegetarian', 'images/chocolate-cake.jpg', 'A soft and rich chocolate cake, easy to make at home.', 20, 40, 5, 370, 5, 40, 21, 2, 27,
 '100|g dark chocolate\n80|g butter\n80|g sugar\n2|eggs\n60|g flour\n1|tbsp cocoa powder\n1|tsp baking powder\n1|tbsp powdered sugar',
 'Heat the oven to 170 C and line a small round cake tin (16 cm) with baking paper.\nMelt the chocolate and butter together, then let them cool for 5 minutes.\nBeat the eggs and sugar until pale and fluffy.\nMix the melted chocolate into the eggs.\nFold in the flour, cocoa and baking powder.\nPour into the tin and bake for 35 to 40 minutes.\nLet the cake cool, then dust it with the powdered sugar.'),

(10, 'Passion Fruit Mousse', 'Brazilian', 'Dessert', 'vegetarian', 'images/fruit-salad.jpg', 'Light and creamy mousse with fresh passion fruit.', 10, 0, 4, 150, 8, 15, 7, 2, 12,
 '300|g Greek yogurt\n60|ml whipping cream\n4|passion fruits\n2|tbsp honey',
 'Whip the cream until it forms soft peaks.\nMix the yogurt, honey and the pulp of half the passion fruits.\nGently fold the whipped cream into the yogurt.\nSpoon the mousse into 4 glasses.\nTop with the rest of the passion fruit pulp and serve cold.'),

(11, 'Falafel Salad Bowl', 'Middle Eastern', 'Vegetarian', 'vegan', 'images/cat-vegan.png', 'Baked falafel with cucumber, greens, pita and tahini sauce.', 15, 25, 2, 460, 17, 59, 19, 12, 7,
 '240|g canned chickpeas, drained\n2|tbsp flour\n2|garlic cloves\n3|tbsp chopped parsley\n1|tsp ground cumin\n1|tbsp olive oil\n1|cucumber, sliced\n60|g salad greens\n1|pita bread, cut into triangles\n2|tbsp tahini\n1|tbsp lemon juice',
 'Heat the oven to 200 C and line a baking tray with baking paper.\nBlend the chickpeas, flour, garlic, parsley and cumin into a rough paste.\nShape the paste into 10 small balls and brush them with the olive oil.\nBake for 25 minutes, turning them halfway, until golden.\nMix the tahini and lemon juice with a little water to make a smooth sauce.\nPut the greens, cucumber, pita and falafel in 2 bowls.\nDrizzle with the tahini sauce and serve.');
