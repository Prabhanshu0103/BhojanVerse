-- =========================================================
-- BhojanVerse Seed Data: 50 Indian Foods
-- Generated programmatically for consistency
-- =========================================================
USE bhojanverse;

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Butter Chicken', 'butter-chicken',
(SELECT category_id FROM categories WHERE slug='main-course'),
(SELECT state_id FROM states WHERE slug='punjab'),
'non-veg', 'medium', 'Creamy tomato-based curry with tandoor-roasted chicken, North India\'s most-loved export.', 'Butter chicken (murgh makhani) simmers tandoori chicken in a velvety tomato-butter-cream gravy balanced with kasuri methi. It became the dish that introduced Indian food to the world.', 'Invented in 1950s Delhi at Moti Mahal restaurant, when chefs softened leftover dry tandoori chicken in a tomato-butter sauce to keep it from drying out.', 'Common at Punjabi weddings and family celebrations', 'Chicken, tomato, butter, cream, garlic, ginger, kasuri methi, garam masala',
438, 32, 10, 29, 45, 'assets/images/foods/butter-chicken.jpg', 1, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='butter-chicken'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='butter-chicken'), (SELECT mood_id FROM moods WHERE slug='festive');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Masala Dosa', 'masala-dosa',
(SELECT category_id FROM categories WHERE slug='breakfast'),
(SELECT state_id FROM states WHERE slug='karnataka'),
'veg', 'mild', 'Crisp fermented rice-lentil crepe filled with spiced potato masala.', 'A golden, paper-thin crepe made from fermented rice and urad dal batter, folded around a turmeric-spiced potato filling, served with coconut chutney and sambar.', 'Believed to have originated in Udupi temple kitchens of coastal Karnataka, dosa fermentation techniques trace back over a thousand years in South India.', 'Everyday breakfast staple, also served at South Indian temple festivals', 'Rice, urad dal, potato, mustard seeds, curry leaves, turmeric, onion',
280, 6, 48, 8, 30, 'assets/images/foods/masala-dosa.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='masala-dosa'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='masala-dosa'), (SELECT mood_id FROM moods WHERE slug='healthy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Hyderabadi Biryani', 'hyderabadi-biryani',
(SELECT category_id FROM categories WHERE slug='rice-dish'),
(SELECT state_id FROM states WHERE slug='telangana'),
'non-veg', 'spicy', 'Fragrant dum-cooked basmati rice layered with marinated meat, a Nizami classic.', 'Long-grain basmati rice and marinated mutton or chicken are layered raw (kacchi technique) and slow-cooked together in a sealed pot, infusing the rice with saffron and spice.', 'Developed in the kitchens of the Nizams of Hyderabad, fusing Mughlai and Telugu cooking techniques into the kacchi dum method unique to the region.', 'Centerpiece of Eid celebrations and Hyderabadi weddings', 'Basmati rice, mutton, yogurt, fried onion, saffron, mint, biryani masala',
520, 28, 55, 20, 90, 'assets/images/foods/hyderabadi-biryani.jpg', 1, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='hyderabadi-biryani'), (SELECT mood_id FROM moods WHERE slug='festive');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='hyderabadi-biryani'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='hyderabadi-biryani'), (SELECT mood_id FROM moods WHERE slug='energetic');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Pani Puri', 'pani-puri',
(SELECT category_id FROM categories WHERE slug='street-food'),
(SELECT state_id FROM states WHERE slug='maharashtra'),
'veg', 'spicy', 'Crisp hollow puris bursting with tangy, spicy flavored water.', 'Crisp puffed puris are cracked open and filled with spiced potato, chickpeas, and tangy tamarind-mint water, eaten in one bite for an explosion of flavor.', 'Believed to have originated in the Magadha region of present-day Bihar, pani puri spread across India under regional names like golgappa and puchka.', 'Year-round street food favorite, especially during evening markets', 'Semolina puris, tamarind water, mint, chaat masala, potato, chickpeas',
120, 3, 22, 3, 25, 'assets/images/foods/pani-puri.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='pani-puri'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='pani-puri'), (SELECT mood_id FROM moods WHERE slug='rainy-day');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Chole Bhature', 'chole-bhature',
(SELECT category_id FROM categories WHERE slug='main-course'),
(SELECT state_id FROM states WHERE slug='punjab'),
'veg', 'spicy', 'Spiced chickpea curry served with fluffy deep-fried bread.', 'A robust chickpea curry simmered with onion, tomato and a punchy spice blend, paired with bhature — pillowy deep-fried leavened bread.', 'Rooted in Punjabi home cooking, chole bhature became a Delhi street-food institution after Partition-era migration brought Punjabi kitchens to the capital.', 'Popular weekend brunch dish, especially in North India', 'Chickpeas, onion, tomato, ginger, garlic, all-purpose flour, yogurt',
620, 18, 78, 24, 50, 'assets/images/foods/chole-bhature.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='chole-bhature'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='chole-bhature'), (SELECT mood_id FROM moods WHERE slug='energetic');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Dhokla', 'dhokla',
(SELECT category_id FROM categories WHERE slug='snacks'),
(SELECT state_id FROM states WHERE slug='gujarat'),
'veg', 'mild', 'Steamed, spongy savory cake made from fermented gram flour.', 'A light, airy steamed cake of fermented gram flour and yogurt, tempered with mustard seeds and curry leaves, served with green chutney.', 'A centuries-old Gujarati dish, dhokla\'s fermentation process reflects Gujarat\'s broader culinary tradition of balancing nutrition with lightness.', 'Common festive and everyday snack across Gujarati households', 'Gram flour, yogurt, mustard seeds, curry leaves, green chili, ginger',
160, 7, 24, 4, 35, 'assets/images/foods/dhokla.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='dhokla'), (SELECT mood_id FROM moods WHERE slug='healthy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='dhokla'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Rogan Josh', 'rogan-josh',
(SELECT category_id FROM categories WHERE slug='curry'),
(SELECT state_id FROM states WHERE slug='kashmir'),
'non-veg', 'spicy', 'Aromatic Kashmiri lamb curry colored deep red with Kashmiri chilies.', 'Tender lamb is slow-cooked in a yogurt-based gravy flavored with Kashmiri red chili, fennel, and dry ginger, giving it its signature deep red hue without excessive heat.', 'Brought to Kashmir by Persian-influenced Mughal cooking, rogan josh became a centerpiece of the ceremonial Kashmiri Wazwan feast.', 'Served at Wazwan feasts during weddings and celebrations', 'Lamb, yogurt, Kashmiri red chili, fennel powder, dry ginger, asafoetida',
480, 34, 8, 34, 75, 'assets/images/foods/rogan-josh.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='rogan-josh'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='rogan-josh'), (SELECT mood_id FROM moods WHERE slug='festive');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Vada Pav', 'vada-pav',
(SELECT category_id FROM categories WHERE slug='street-food'),
(SELECT state_id FROM states WHERE slug='maharashtra'),
'veg', 'spicy', 'Mumbai\'s iconic spiced potato fritter stuffed inside a soft bread bun.', 'A deep-fried spiced potato fritter (vada) is sandwiched in a soft pav bun with garlic and dry chutneys — Mumbai\'s answer to the burger.', 'Created in 1960s Mumbai near railway stations and mill areas as an affordable, filling snack for working-class commuters.', 'Everyday Mumbai street food, eaten at all hours', 'Potato, gram flour, mustard seeds, garlic chutney, pav bread, green chili',
290, 6, 40, 12, 25, 'assets/images/foods/vada-pav.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='vada-pav'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='vada-pav'), (SELECT mood_id FROM moods WHERE slug='late-night-cravings');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Idli Sambar', 'idli-sambar',
(SELECT category_id FROM categories WHERE slug='breakfast'),
(SELECT state_id FROM states WHERE slug='tamil-nadu'),
'veg', 'mild', 'Steamed rice cakes served with a tangy lentil and vegetable stew.', 'Soft, pillowy steamed cakes made from fermented rice and urad dal batter, served with sambar — a tamarind-based lentil stew with vegetables.', 'Idli\'s fermentation method has roots going back over a thousand years in Tamil and Karnataka temple kitchens, evolving into today\'s everyday breakfast.', 'Daily breakfast staple across South India', 'Rice, urad dal, toor dal, tamarind, drumstick, sambar powder',
210, 8, 38, 3, 40, 'assets/images/foods/idli-sambar.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='idli-sambar'), (SELECT mood_id FROM moods WHERE slug='healthy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='idli-sambar'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Pav Bhaji', 'pav-bhaji',
(SELECT category_id FROM categories WHERE slug='street-food'),
(SELECT state_id FROM states WHERE slug='maharashtra'),
'veg', 'medium', 'Buttery mashed vegetable mash served with toasted bread rolls.', 'A thick, buttery mash of tomatoes, potatoes and mixed vegetables cooked with pav bhaji masala, served alongside butter-toasted pav bread.', 'Originated as a quick evening meal for Mumbai textile mill workers in the 19th century, designed to be filling, fast, and made from whatever vegetables were on hand.', 'Popular evening street food across Maharashtra', 'Potato, tomato, capsicum, butter, pav bhaji masala, pav bread',
400, 9, 52, 18, 35, 'assets/images/foods/pav-bhaji.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='pav-bhaji'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='pav-bhaji'), (SELECT mood_id FROM moods WHERE slug='rainy-day');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Litti Chokha', 'litti-chokha',
(SELECT category_id FROM categories WHERE slug='main-course'),
(SELECT state_id FROM states WHERE slug='bihar'),
'veg', 'medium', 'Roasted wheat balls stuffed with sattu, served with mashed roasted vegetables.', 'Whole wheat dough balls stuffed with roasted gram flour (sattu) are baked or roasted over coals, served with chokha — a smoky mash of roasted eggplant, potato and tomato.', 'A traditional Bihari dish born from rural cooking methods that used minimal oil and relied on slow roasting over open flame or coal.', 'Eaten year-round, especially popular in winter', 'Whole wheat flour, sattu (roasted gram flour), eggplant, potato, mustard oil',
350, 11, 48, 13, 55, 'assets/images/foods/litti-chokha.jpg', 0, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='litti-chokha'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='litti-chokha'), (SELECT mood_id FROM moods WHERE slug='healthy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Dal Baati Churma', 'dal-baati-churma',
(SELECT category_id FROM categories WHERE slug='main-course'),
(SELECT state_id FROM states WHERE slug='rajasthan'),
'veg', 'medium', 'Baked wheat balls served with spiced lentils and sweet crumbled wheat.', 'Hard baked wheat balls (baati) are cracked open, doused in ghee, and eaten with spiced panchmel dal and churma — a sweet crumbled wheat and jaggery dessert.', 'Designed for Rajasthan\'s desert climate, baati\'s hard exterior let it stay edible for days without refrigeration, originally cooked for soldiers and travelers.', 'Central to Rajasthani weddings and festivals', 'Wheat flour, ghee, toor dal, moong dal, jaggery, ginger, cumin',
580, 15, 70, 26, 90, 'assets/images/foods/dal-baati-churma.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='dal-baati-churma'), (SELECT mood_id FROM moods WHERE slug='festive');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='dal-baati-churma'), (SELECT mood_id FROM moods WHERE slug='comfort-food');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Misal Pav', 'misal-pav',
(SELECT category_id FROM categories WHERE slug='breakfast'),
(SELECT state_id FROM states WHERE slug='maharashtra'),
'veg', 'extra-spicy', 'Spicy sprouted lentil curry topped with crunchy farsan, served with bread.', 'Sprouted moth bean curry simmered in a fiery red gravy, topped with crunchy farsan, onion and lime, served with soft pav for a breakfast with a serious kick.', 'Originated in the Kolhapur and Nashik regions of Maharashtra as a protein-rich breakfast for farmers needing sustained energy through the day.', 'Popular weekend breakfast across Maharashtra', 'Moth bean sprouts, onion, tomato, misal masala, farsan, pav bread',
340, 14, 46, 12, 40, 'assets/images/foods/misal-pav.jpg', 0, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='misal-pav'), (SELECT mood_id FROM moods WHERE slug='energetic');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='misal-pav'), (SELECT mood_id FROM moods WHERE slug='rainy-day');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Appam with Stew', 'appam-with-stew',
(SELECT category_id FROM categories WHERE slug='breakfast'),
(SELECT state_id FROM states WHERE slug='kerala'),
'veg', 'mild', 'Lacy rice-and-coconut pancakes paired with a mild coconut milk vegetable stew.', 'Fermented rice batter is swirled in a curved pan to create lace-edged, bowl-shaped pancakes, traditionally served with a fragrant coconut milk-based vegetable or chicken stew.', 'A Kerala Christian and Syrian-influenced breakfast tradition, appam\'s fermentation and the use of toddy historically reflect the state\'s coastal trade history.', 'Common at Christmas and Easter breakfasts in Kerala', 'Rice, coconut milk, yeast, vegetables or chicken, curry leaves, green chili',
260, 7, 40, 9, 50, 'assets/images/foods/appam-with-stew.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='appam-with-stew'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='appam-with-stew'), (SELECT mood_id FROM moods WHERE slug='healthy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Rasgulla', 'rasgulla',
(SELECT category_id FROM categories WHERE slug='dessert'),
(SELECT state_id FROM states WHERE slug='west-bengal'),
'veg', 'mild', 'Soft spongy cheese balls soaked in light sugar syrup.', 'Fresh chenna (cottage cheese) is kneaded into smooth balls, boiled in sugar syrup until they double in size and become light and spongy.', 'Bengal\'s signature sweet, rasgulla\'s origin is debated between Odisha and West Bengal, but its modern form was refined by Kolkata confectioner Nobin Chandra Das in the 1860s.', 'A festive sweet for Durga Puja and most Bengali celebrations', 'Milk, chenna, sugar, cardamom, lemon juice',
186, 4, 33, 4, 40, 'assets/images/foods/rasgulla.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='rasgulla'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='rasgulla'), (SELECT mood_id FROM moods WHERE slug='festive');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Pesarattu', 'pesarattu',
(SELECT category_id FROM categories WHERE slug='breakfast'),
(SELECT state_id FROM states WHERE slug='andhra-pradesh'),
'vegan', 'medium', 'Crisp green gram crepe, a protein-rich Andhra breakfast classic.', 'A savory crepe made from whole green gram (moong dal) batter, often stuffed with upma, ginger and green chili, served with ginger chutney.', 'A staple of coastal Andhra Pradesh, pesarattu reflects the region\'s preference for high-protein, lentil-based breakfasts over rice-heavy alternatives.', 'Everyday breakfast across Andhra Pradesh', 'Green gram (moong dal), ginger, green chili, cumin, rice (optional)',
230, 12, 35, 5, 30, 'assets/images/foods/pesarattu.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='pesarattu'), (SELECT mood_id FROM moods WHERE slug='healthy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='pesarattu'), (SELECT mood_id FROM moods WHERE slug='energetic');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Galouti Kebab', 'galouti-kebab',
(SELECT category_id FROM categories WHERE slug='snacks'),
(SELECT state_id FROM states WHERE slug='uttar-pradesh'),
'non-veg', 'medium', 'Melt-in-the-mouth minced meat kebab from the kitchens of Lucknow.', 'Finely minced mutton blended with over a dozen spices and raw papaya for tenderizing, shallow-fried into kebabs so soft they were said to be made for a toothless Nawab.', 'Created for an aging Nawab of Lucknow who had lost his teeth but not his love of meat, galouti showcases the refinement of Awadhi dum cooking.', 'Served at Lucknowi feasts and Eid gatherings', 'Minced mutton, raw papaya, roasted gram flour, garam masala, ghee',
310, 22, 6, 22, 60, 'assets/images/foods/galouti-kebab.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='galouti-kebab'), (SELECT mood_id FROM moods WHERE slug='festive');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='galouti-kebab'), (SELECT mood_id FROM moods WHERE slug='comfort-food');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Dahi Vada', 'dahi-vada',
(SELECT category_id FROM categories WHERE slug='snacks'),
(SELECT state_id FROM states WHERE slug='uttar-pradesh'),
'veg', 'mild', 'Soft lentil fritters soaked in spiced, sweetened yogurt.', 'Deep-fried urad dal fritters are soaked in water to soften, then submerged in thick yogurt and topped with tamarind chutney, cumin, and chaat masala.', 'A pan-Indian snack with regional variations, dahi vada developed as a cooling counterpart to the deep-fried vada, popular for its contrast of textures.', 'Common at festive gatherings and summer meals', 'Urad dal, yogurt, tamarind chutney, cumin, chaat masala',
220, 8, 28, 9, 35, 'assets/images/foods/dahi-vada.jpg', 0, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='dahi-vada'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='dahi-vada'), (SELECT mood_id FROM moods WHERE slug='comfort-food');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Fish Curry (Macher Jhol)', 'fish-curry-macher-jhol',
(SELECT category_id FROM categories WHERE slug='curry'),
(SELECT state_id FROM states WHERE slug='west-bengal'),
'non-veg', 'medium', 'Light, tangy Bengali fish curry simmered in mustard and turmeric.', 'Freshwater fish like rohu is simmered in a thin, tangy gravy of mustard oil, turmeric, and panch phoron, often with potato and eggplant.', 'Reflects Bengal\'s river-delta geography, where fish has been the primary protein source for centuries, central to Bengali cultural identity.', 'Everyday staple, central to Bengali daily meals', 'Rohu fish, mustard oil, turmeric, panch phoron, potato, green chili',
290, 26, 10, 17, 40, 'assets/images/foods/fish-curry-macher-jhol.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='fish-curry-macher-jhol'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='fish-curry-macher-jhol'), (SELECT mood_id FROM moods WHERE slug='healthy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Sarson da Saag with Makki Roti', 'sarson-da-saag-with-makki-roti',
(SELECT category_id FROM categories WHERE slug='main-course'),
(SELECT state_id FROM states WHERE slug='punjab'),
'veg', 'mild', 'Slow-cooked mustard greens served with maize flatbread and a knob of butter.', 'Mustard greens and spinach are slow-cooked down into a thick, earthy saag, finished with ghee and served with makki di roti, a maize flour flatbread.', 'A winter staple of rural Punjab, this dish reflects the agrarian calendar — mustard greens are harvested fresh through the Punjabi winter.', 'Strongly associated with Lohri and Punjabi winter festivities', 'Mustard greens, spinach, maize flour, ghee, garlic, ginger',
320, 9, 34, 18, 60, 'assets/images/foods/sarson-da-saag-with-makki-roti.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='sarson-da-saag-with-makki-roti'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='sarson-da-saag-with-makki-roti'), (SELECT mood_id FROM moods WHERE slug='healthy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Goan Fish Curry', 'goan-fish-curry',
(SELECT category_id FROM categories WHERE slug='curry'),
(SELECT state_id FROM states WHERE slug='goa'),
'non-veg', 'spicy', 'Coconut-based fish curry with a sour kick from kokum or tamarind.', 'Fish is simmered in a coconut and red chili gravy souring agent like kokum or tamarind, a defining dish of Goa\'s Hindu and Catholic culinary traditions alike.', 'Shaped by Goa\'s Portuguese colonial period and its coastal access to coconut and fresh seafood, this curry blends local and Iberian techniques.', 'Daily staple across Goan households, regardless of religion', 'Fish, coconut, kokum, red chili, turmeric, tamarind',
310, 24, 9, 20, 35, 'assets/images/foods/goan-fish-curry.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='goan-fish-curry'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='goan-fish-curry'), (SELECT mood_id FROM moods WHERE slug='energetic');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Momos', 'momos',
(SELECT category_id FROM categories WHERE slug='street-food'),
(SELECT state_id FROM states WHERE slug='assam'),
'non-veg', 'spicy', 'Steamed dumplings filled with spiced meat or vegetables, served with fiery chutney.', 'Thin dough wrappers are filled with minced meat or vegetables, steamed, and served with a fiery red chili-garlic chutney for dipping.', 'Brought into North-East India and the Himalayan belt through Tibetan and Nepali migration, momos have become one of urban India\'s most popular street snacks.', 'Year-round street food, especially popular in winter', 'All-purpose flour, minced chicken or vegetables, garlic, ginger, soy sauce',
210, 11, 26, 7, 45, 'assets/images/foods/momos.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='momos'), (SELECT mood_id FROM moods WHERE slug='rainy-day');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='momos'), (SELECT mood_id FROM moods WHERE slug='late-night-cravings');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Bisi Bele Bath', 'bisi-bele-bath',
(SELECT category_id FROM categories WHERE slug='rice-dish'),
(SELECT state_id FROM states WHERE slug='karnataka'),
'veg', 'medium', 'One-pot spiced rice and lentil dish loaded with vegetables.', 'Rice and lentils are cooked together with vegetables and a distinctive bisi bele bath spice powder, finished with ghee for a comforting, hot one-pot meal.', 'Originating in the kitchens of the Mysore Palace, this dish was designed as a complete, balanced one-pot meal for royal households.', 'Common comfort food across Karnataka, served at home and temples', 'Rice, toor dal, mixed vegetables, tamarind, bisi bele bath powder, ghee',
340, 10, 52, 11, 45, 'assets/images/foods/bisi-bele-bath.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='bisi-bele-bath'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='bisi-bele-bath'), (SELECT mood_id FROM moods WHERE slug='healthy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Kathi Roll', 'kathi-roll',
(SELECT category_id FROM categories WHERE slug='street-food'),
(SELECT state_id FROM states WHERE slug='west-bengal'),
'non-veg', 'medium', 'Spiced meat or paneer wrapped in a flaky egg-laced paratha.', 'Skewer-grilled meat or paneer is rolled inside a flaky paratha brushed with beaten egg, layered with onions, chutney and a squeeze of lime.', 'Invented in 1930s Kolkata at Nizam\'s restaurant to let customers eat kebabs on the go without getting their hands greasy.', 'Popular everyday street food across Kolkata and beyond', 'Paratha, egg, chicken or paneer, onion, green chutney, lime',
380, 18, 36, 18, 35, 'assets/images/foods/kathi-roll.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='kathi-roll'), (SELECT mood_id FROM moods WHERE slug='late-night-cravings');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='kathi-roll'), (SELECT mood_id FROM moods WHERE slug='energetic');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Paneer Tikka', 'paneer-tikka',
(SELECT category_id FROM categories WHERE slug='snacks'),
(SELECT state_id FROM states WHERE slug='punjab'),
'veg', 'medium', 'Smoky, char-grilled marinated cottage cheese skewers.', 'Cubes of paneer are marinated in a yogurt and spice mix, skewered with peppers and onions, then grilled in a tandoor for a smoky, charred finish.', 'A vegetarian adaptation of tandoori meat preparations, paneer tikka grew popular through the same Punjabi tandoor tradition that produced tandoori chicken.', 'Common starter at Indian weddings and restaurant menus nationwide', 'Paneer, yogurt, bell pepper, onion, tandoori masala, mustard oil',
290, 18, 10, 20, 40, 'assets/images/foods/paneer-tikka.jpg', 1, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='paneer-tikka'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='paneer-tikka'), (SELECT mood_id FROM moods WHERE slug='energetic');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Pongal', 'pongal',
(SELECT category_id FROM categories WHERE slug='breakfast'),
(SELECT state_id FROM states WHERE slug='tamil-nadu'),
'veg', 'mild', 'Comforting rice and lentil porridge tempered with pepper and cumin.', 'Rice and moong dal are cooked together into a soft porridge, tempered with ghee, black pepper, cumin and cashews for a simple, soothing breakfast.', 'Named after the Tamil harvest festival Pongal, this dish symbolizes abundance and is traditionally the first dish cooked during the festival.', 'Central dish of the Pongal harvest festival in Tamil Nadu', 'Rice, moong dal, ghee, black pepper, cumin, cashew',
250, 7, 42, 8, 30, 'assets/images/foods/pongal.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='pongal'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='pongal'), (SELECT mood_id FROM moods WHERE slug='festive');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Thukpa', 'thukpa',
(SELECT category_id FROM categories WHERE slug='main-course'),
(SELECT state_id FROM states WHERE slug='assam'),
'non-veg', 'medium', 'Warming Himalayan noodle soup with vegetables and meat.', 'A hearty noodle soup with vegetables, meat and a light broth flavored with garlic, ginger and soy, popular across India\'s North-East and Himalayan belt.', 'Originating in Tibet and adopted widely across India\'s North-Eastern states and hill towns, thukpa reflects the region\'s Himalayan trade and migration history.', 'Common winter comfort food across the North-East', 'Noodles, mixed vegetables, chicken or pork, garlic, ginger, soy sauce',
320, 16, 40, 10, 35, 'assets/images/foods/thukpa.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='thukpa'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='thukpa'), (SELECT mood_id FROM moods WHERE slug='rainy-day');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Khaman Dhokla', 'khaman-dhokla',
(SELECT category_id FROM categories WHERE slug='snacks'),
(SELECT state_id FROM states WHERE slug='gujarat'),
'veg', 'mild', 'Yellow steamed chickpea flour cake, softer cousin of classic dhokla.', 'A bright yellow, super-soft steamed cake made from chickpea flour and yogurt, garnished with grated coconut and coriander.', 'A variant of traditional dhokla developed in urban Gujarati kitchens for a softer, quicker-fermenting texture suited to busy households.', 'Everyday Gujarati tea-time snack', 'Chickpea flour (chana dal), yogurt, ginger-chili paste, mustard seeds',
170, 7, 26, 4, 30, 'assets/images/foods/khaman-dhokla.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='khaman-dhokla'), (SELECT mood_id FROM moods WHERE slug='healthy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='khaman-dhokla'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Tandoori Chicken', 'tandoori-chicken',
(SELECT category_id FROM categories WHERE slug='main-course'),
(SELECT state_id FROM states WHERE slug='punjab'),
'non-veg', 'medium', 'Charred, yogurt-marinated chicken cooked in a clay tandoor.', 'Chicken is marinated in yogurt, lemon and a blend of spices, then roasted in a blazing clay tandoor oven for a smoky char and tender interior.', 'Brought to Delhi from undivided Punjab (now in Pakistan) by Kundan Lal Gujral, founder of Moti Mahal, who popularized tandoor cooking after Partition.', 'A staple at Indian celebrations, weddings and restaurant menus', 'Chicken, yogurt, lemon, Kashmiri chili, garam masala, mustard oil',
250, 30, 4, 13, 50, 'assets/images/foods/tandoori-chicken.jpg', 1, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='tandoori-chicken'), (SELECT mood_id FROM moods WHERE slug='energetic');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='tandoori-chicken'), (SELECT mood_id FROM moods WHERE slug='festive');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Aloo Tikki', 'aloo-tikki',
(SELECT category_id FROM categories WHERE slug='street-food'),
(SELECT state_id FROM states WHERE slug='uttar-pradesh'),
'veg', 'medium', 'Crispy spiced potato patties topped with chutneys and yogurt.', 'Mashed, spiced potatoes are shaped into patties and shallow-fried until golden and crisp, served with tamarind and mint chutneys, yogurt and chopped onion.', 'A North Indian street food classic, aloo tikki grew alongside Delhi and Lucknow\'s broader chaat culture in the 19th and 20th centuries.', 'Everyday street food, especially popular in winter', 'Potato, green peas, ginger, cumin, tamarind chutney, yogurt',
260, 5, 38, 10, 30, 'assets/images/foods/aloo-tikki.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='aloo-tikki'), (SELECT mood_id FROM moods WHERE slug='rainy-day');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='aloo-tikki'), (SELECT mood_id FROM moods WHERE slug='comfort-food');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Kosha Mangsho', 'kosha-mangsho',
(SELECT category_id FROM categories WHERE slug='curry'),
(SELECT state_id FROM states WHERE slug='west-bengal'),
'non-veg', 'spicy', 'Rich, slow-cooked Bengali mutton curry with deep dark masala.', 'Mutton is slow-cooked with onions, mustard oil and a deeply roasted spice paste until the gravy reduces to a thick, dark, intensely flavored coating.', 'A Sunday-lunch tradition in Bengali households, kosha mangsho\'s slow-cook technique reflects the region\'s love of patient, deeply developed flavors.', 'Traditional Sunday family meal and festive dish during Durga Puja', 'Mutton, mustard oil, onion, ginger-garlic paste, garam masala, potato',
460, 30, 12, 32, 90, 'assets/images/foods/kosha-mangsho.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='kosha-mangsho'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='kosha-mangsho'), (SELECT mood_id FROM moods WHERE slug='festive');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Sev Puri', 'sev-puri',
(SELECT category_id FROM categories WHERE slug='street-food'),
(SELECT state_id FROM states WHERE slug='maharashtra'),
'veg', 'medium', 'Crisp flat puris topped with potato, chutneys and crunchy sev.', 'Flat crisp puris are layered with mashed potato, onions, sweet and spicy chutneys, and topped generously with crunchy sev for textural contrast.', 'Part of Mumbai\'s broader chaat tradition, sev puri evolved as a quick, affordable evening snack sold by roadside vendors across the city.', 'Everyday Mumbai street food', 'Puri, potato, sev, tamarind chutney, mint chutney, onion',
230, 5, 34, 9, 20, 'assets/images/foods/sev-puri.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='sev-puri'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='sev-puri'), (SELECT mood_id FROM moods WHERE slug='late-night-cravings');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Malpua', 'malpua',
(SELECT category_id FROM categories WHERE slug='dessert'),
(SELECT state_id FROM states WHERE slug='uttar-pradesh'),
'veg', 'mild', 'Sweet, syrup-soaked pancakes flavored with cardamom and fennel.', 'A batter of flour, milk and fennel is pan-fried into small pancakes, then soaked in cardamom-scented sugar syrup and garnished with nuts.', 'With roots tracing back to ancient texts, malpua evolved through Mughal courts into the festive sweet eaten across North India today.', 'Traditional sweet for Holi and other North Indian festivals', 'Flour, milk, fennel seeds, sugar syrup, cardamom, pistachio',
290, 5, 42, 12, 35, 'assets/images/foods/malpua.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='malpua'), (SELECT mood_id FROM moods WHERE slug='festive');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='malpua'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Undhiyu', 'undhiyu',
(SELECT category_id FROM categories WHERE slug='main-course'),
(SELECT state_id FROM states WHERE slug='gujarat'),
'veg', 'medium', 'Mixed winter vegetable medley slow-cooked Gujarati style.', 'A medley of winter vegetables, beans and fenugreek dumplings is slow-cooked together with a fragrant spice mix, traditionally buried and cooked underground.', 'Traditionally cooked upside down (undhu) in earthen pots buried underground, undhiyu is a winter harvest dish celebrating Gujarat\'s seasonal vegetable abundance.', 'Strongly associated with Uttarayan and winter festivities in Gujarat', 'Purple yam, sweet potato, beans, fenugreek dumplings, green garlic, spices',
310, 9, 42, 12, 75, 'assets/images/foods/undhiyu.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='undhiyu'), (SELECT mood_id FROM moods WHERE slug='festive');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='undhiyu'), (SELECT mood_id FROM moods WHERE slug='healthy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Laal Maas', 'laal-maas',
(SELECT category_id FROM categories WHERE slug='curry'),
(SELECT state_id FROM states WHERE slug='rajasthan'),
'non-veg', 'extra-spicy', 'Fiery red Rajasthani mutton curry built on Mathania chilies.', 'Mutton is cooked in a fiery red gravy made from whole Mathania red chilies and yogurt, one of Rajasthan\'s most intensely spiced royal hunting-era dishes.', 'Believed to have originated in the royal kitchens of Mewar, laal maas was traditionally prepared from game meat after royal hunts.', 'Served at Rajasthani weddings and royal-style feasts', 'Mutton, Mathania red chili, yogurt, garlic, ghee, asafoetida',
470, 32, 7, 34, 80, 'assets/images/foods/laal-maas.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='laal-maas'), (SELECT mood_id FROM moods WHERE slug='energetic');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='laal-maas'), (SELECT mood_id FROM moods WHERE slug='festive');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Khichdi', 'khichdi',
(SELECT category_id FROM categories WHERE slug='main-course'),
(SELECT state_id FROM states WHERE slug='madhya-pradesh'),
'veg', 'mild', 'Comforting rice and lentil porridge, India\'s ultimate simple meal.', 'Rice and split lentils are cooked together into a soft, porridge-like dish, lightly tempered with cumin and ghee — gentle enough for any age or ailment.', 'One of India\'s oldest documented dishes, khichdi was referenced by foreign travelers as early as the 14th century and remains a symbol of simplicity in Indian cooking.', 'Eaten during Makar Sankranti and as everyday comfort food', 'Rice, moong dal, ghee, cumin, turmeric, asafoetida',
220, 8, 38, 5, 30, 'assets/images/foods/khichdi.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='khichdi'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='khichdi'), (SELECT mood_id FROM moods WHERE slug='healthy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Jalebi', 'jalebi',
(SELECT category_id FROM categories WHERE slug='dessert'),
(SELECT state_id FROM states WHERE slug='uttar-pradesh'),
'veg', 'mild', 'Crispy, syrup-soaked spiral sweet often eaten with hot milk.', 'Fermented batter is piped into hot oil in spiral shapes, fried until crisp, then soaked in saffron-scented sugar syrup for a crunchy-on-the-outside, juicy finish.', 'With roots tracing to Persian zalabia, jalebi was adapted into Indian cuisine over centuries and remains a beloved breakfast-with-milk tradition in North India.', 'A festive staple during Holi, Diwali and weddings', 'All-purpose flour, yogurt, sugar syrup, saffron, ghee',
310, 3, 52, 11, 40, 'assets/images/foods/jalebi.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='jalebi'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='jalebi'), (SELECT mood_id FROM moods WHERE slug='festive');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Khandvi', 'khandvi',
(SELECT category_id FROM categories WHERE slug='snacks'),
(SELECT state_id FROM states WHERE slug='gujarat'),
'veg', 'mild', 'Delicate rolled chickpea flour and yogurt snack tempered with mustard.', 'A smooth batter of gram flour and yogurt is cooked until thick, spread thin, rolled into delicate coils, and tempered with mustard seeds and curry leaves.', 'A signature Gujarati snack prized for its technical difficulty, khandvi\'s silky texture has made it a benchmark dish for home cooks.', 'Common festive and tea-time snack across Gujarat', 'Gram flour, yogurt, mustard seeds, curry leaves, coconut, coriander',
150, 6, 20, 5, 40, 'assets/images/foods/khandvi.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='khandvi'), (SELECT mood_id FROM moods WHERE slug='healthy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='khandvi'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Mysore Pak', 'mysore-pak',
(SELECT category_id FROM categories WHERE slug='dessert'),
(SELECT state_id FROM states WHERE slug='karnataka'),
'veg', 'mild', 'Rich, ghee-laden fudge from the royal kitchens of Mysore.', 'Gram flour is cooked extensively with sugar syrup and generous ghee until it sets into a rich, melt-in-the-mouth fudge with a distinctive porous texture.', 'Created in the royal kitchens of the Mysore Palace by chef Kakasura Madappa, mysore pak remains one of Karnataka\'s most iconic sweets.', 'Served during Diwali, weddings and South Indian celebrations', 'Gram flour, ghee, sugar, cardamom',
380, 4, 40, 24, 35, 'assets/images/foods/mysore-pak.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='mysore-pak'), (SELECT mood_id FROM moods WHERE slug='festive');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='mysore-pak'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Bhel Puri', 'bhel-puri',
(SELECT category_id FROM categories WHERE slug='street-food'),
(SELECT state_id FROM states WHERE slug='maharashtra'),
'veg', 'medium', 'Crunchy puffed rice salad tossed with chutneys, onion and sev.', 'Puffed rice is tossed with potato, onion, tomato, tangy and spicy chutneys, and crunchy sev for one of Mumbai\'s most refreshing chaat snacks.', 'A staple of Mumbai\'s beachside and roadside chaat culture, bhel puri\'s exact origins are debated but it\'s tied closely to Maharashtra\'s chaat traditions.', 'Everyday street snack, especially popular at beaches and fairs', 'Puffed rice, potato, onion, tamarind chutney, mint chutney, sev',
180, 4, 30, 6, 15, 'assets/images/foods/bhel-puri.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='bhel-puri'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='bhel-puri'), (SELECT mood_id FROM moods WHERE slug='rainy-day');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Chettinad Chicken', 'chettinad-chicken',
(SELECT category_id FROM categories WHERE slug='curry'),
(SELECT state_id FROM states WHERE slug='tamil-nadu'),
'non-veg', 'extra-spicy', 'Fiery, aromatic chicken curry from the Chettinad region of Tamil Nadu.', 'Chicken is cooked with a roasted blend of whole spices, shallots and curry leaves unique to Chettinad cuisine, producing one of South India\'s spiciest curries.', 'Developed by the Chettiar merchant community of Tamil Nadu, who traded spices widely and built a cuisine known for its bold use of pepper and dried spices.', 'Common at Tamil festive meals and family gatherings', 'Chicken, shallots, curry leaves, black pepper, fennel, star anise',
410, 29, 9, 27, 55, 'assets/images/foods/chettinad-chicken.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='chettinad-chicken'), (SELECT mood_id FROM moods WHERE slug='energetic');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='chettinad-chicken'), (SELECT mood_id FROM moods WHERE slug='comfort-food');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Modak', 'modak',
(SELECT category_id FROM categories WHERE slug='dessert'),
(SELECT state_id FROM states WHERE slug='maharashtra'),
'veg', 'mild', 'Steamed rice flour dumplings filled with coconut and jaggery.', 'A delicate rice flour dough is shaped into a pleated dumpling, filled with sweetened coconut and jaggery, and steamed until tender.', 'Considered Lord Ganesha\'s favorite sweet, modak is intrinsically tied to Maharashtra\'s Ganesh Chaturthi celebrations.', 'The signature sweet of Ganesh Chaturthi', 'Rice flour, coconut, jaggery, cardamom, ghee',
150, 2, 28, 4, 45, 'assets/images/foods/modak.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='modak'), (SELECT mood_id FROM moods WHERE slug='festive');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='modak'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Keema Pav', 'keema-pav',
(SELECT category_id FROM categories WHERE slug='street-food'),
(SELECT state_id FROM states WHERE slug='maharashtra'),
'non-veg', 'spicy', 'Spiced minced meat curry served with soft buttered bread rolls.', 'Minced mutton or chicken is cooked down with onions and a bold spice blend into a thick, hearty keema, mopped up with soft buttered pav.', 'Popularized in Mumbai\'s Irani cafes, keema pav reflects the city\'s Parsi and Irani immigrant influence on its street food scene.', 'Popular weekend breakfast and late-night meal in Mumbai', 'Minced mutton, onion, tomato, garam masala, pav bread, butter',
420, 24, 30, 22, 45, 'assets/images/foods/keema-pav.jpg', 0, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='keema-pav'), (SELECT mood_id FROM moods WHERE slug='late-night-cravings');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='keema-pav'), (SELECT mood_id FROM moods WHERE slug='comfort-food');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Doodh Peda', 'doodh-peda',
(SELECT category_id FROM categories WHERE slug='dessert'),
(SELECT state_id FROM states WHERE slug='uttar-pradesh'),
'veg', 'mild', 'Soft milk fudge flavored with cardamom, a classic festive sweet.', 'Milk is reduced and cooked with sugar until thick, then shaped into small soft discs flavored with cardamom — one of India\'s most universally loved milk sweets.', 'Particularly associated with Mathura, the birthplace of Krishna, where peda is offered as prasad at temples.', 'Common temple offering and festive sweet across North India', 'Milk, khoya, sugar, cardamom, saffron',
160, 4, 22, 7, 40, 'assets/images/foods/doodh-peda.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='doodh-peda'), (SELECT mood_id FROM moods WHERE slug='festive');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='doodh-peda'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Kachori', 'kachori',
(SELECT category_id FROM categories WHERE slug='snacks'),
(SELECT state_id FROM states WHERE slug='rajasthan'),
'veg', 'medium', 'Crisp deep-fried pastry stuffed with spiced lentils.', 'A flaky pastry shell is stuffed with a spiced moong dal or onion filling, deep-fried until golden and crisp, served with tangy tamarind chutney.', 'A Rajasthani and North Indian breakfast staple, kachori reflects the region\'s love of deep-fried, spice-forward street snacks built to keep through hot days.', 'Popular breakfast snack, especially in Rajasthan and Madhya Pradesh', 'All-purpose flour, moong dal, fennel, asafoetida, ginger',
280, 7, 34, 14, 50, 'assets/images/foods/kachori.jpg', 0, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='kachori'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='kachori'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Sandesh', 'sandesh',
(SELECT category_id FROM categories WHERE slug='dessert'),
(SELECT state_id FROM states WHERE slug='west-bengal'),
'veg', 'mild', 'Delicate Bengali sweet made from fresh chenna, lightly sweetened.', 'Fresh chenna (cottage cheese) is kneaded smooth and lightly sweetened, then shaped into delicate molded forms — a refined showcase of Bengal\'s dairy expertise.', 'Sandesh evolved alongside rasgulla in Bengal\'s confectionery tradition, with master craftsmen (moiras) competing to perfect its texture across generations.', 'Served at Bengali weddings, Durga Puja and special occasions', 'Chenna, sugar, cardamom, saffron, pistachio',
150, 5, 20, 5, 30, 'assets/images/foods/sandesh.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='sandesh'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='sandesh'), (SELECT mood_id FROM moods WHERE slug='festive');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Puttu with Kadala Curry', 'puttu-with-kadala-curry',
(SELECT category_id FROM categories WHERE slug='breakfast'),
(SELECT state_id FROM states WHERE slug='kerala'),
'vegan', 'medium', 'Steamed rice flour and coconut cylinders served with black chickpea curry.', 'Layers of rice flour and grated coconut are steamed in a cylindrical mold, served alongside kadala curry — a spiced black chickpea curry in coconut gravy.', 'A traditional Kerala breakfast eaten across religious communities, puttu\'s coconut-rice combination reflects the state\'s coconut-driven culinary identity.', 'Daily breakfast staple across Kerala households', 'Rice flour, grated coconut, black chickpeas, coconut milk, curry leaves',
290, 10, 48, 7, 45, 'assets/images/foods/puttu-with-kadala-curry.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='puttu-with-kadala-curry'), (SELECT mood_id FROM moods WHERE slug='healthy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='puttu-with-kadala-curry'), (SELECT mood_id FROM moods WHERE slug='comfort-food');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Rasam', 'rasam',
(SELECT category_id FROM categories WHERE slug='curry'),
(SELECT state_id FROM states WHERE slug='tamil-nadu'),
'vegan', 'medium', 'Thin, tangy, peppery tamarind soup eaten with rice.', 'A thin, soupy tamarind broth flavored with black pepper, cumin and curry leaves, traditionally eaten poured over rice or sipped on its own.', 'Rasam has ancient roots in Tamil cooking, often credited with medicinal, digestive properties owing to its black pepper and cumin base.', 'Everyday South Indian meal staple, also given for colds', 'Tamarind, tomato, black pepper, cumin, curry leaves, toor dal',
90, 3, 14, 2, 25, 'assets/images/foods/rasam.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='rasam'), (SELECT mood_id FROM moods WHERE slug='healthy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='rasam'), (SELECT mood_id FROM moods WHERE slug='rainy-day');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Sabudana Khichdi', 'sabudana-khichdi',
(SELECT category_id FROM categories WHERE slug='snacks'),
(SELECT state_id FROM states WHERE slug='maharashtra'),
'veg', 'mild', 'Light, peanut-studded tapioca pearl dish often eaten during fasting.', 'Soaked sago pearls are stir-fried with peanuts, potato, cumin and curry leaves into a light, slightly chewy dish popular during religious fasting days.', 'Designed for Hindu fasting traditions (vrat) when grains are avoided, sabudana khichdi became a Maharashtra household staple for fasting days.', 'Eaten during Navratri and other religious fasting days', 'Sago pearls (sabudana), peanuts, potato, cumin, curry leaves',
280, 6, 42, 10, 30, 'assets/images/foods/sabudana-khichdi.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='sabudana-khichdi'), (SELECT mood_id FROM moods WHERE slug='healthy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='sabudana-khichdi'), (SELECT mood_id FROM moods WHERE slug='comfort-food');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Chicken 65', 'chicken-65',
(SELECT category_id FROM categories WHERE slug='snacks'),
(SELECT state_id FROM states WHERE slug='tamil-nadu'),
'non-veg', 'extra-spicy', 'Fiery, deep-fried spiced chicken bites from Chennai.', 'Bite-sized chicken pieces are marinated in a bold red chili and yogurt mix, then deep-fried until crisp — a fiery favorite on bar and restaurant menus.', 'Created at Chennai\'s Buhari Hotel in 1965, the dish\'s name is often linked to the year of its invention, though the exact story is debated.', 'Popular bar snack and party starter across South India', 'Chicken, yogurt, red chili, curry leaves, ginger-garlic paste, cornflour',
330, 26, 12, 20, 40, 'assets/images/foods/chicken-65.jpg', 1, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='chicken-65'), (SELECT mood_id FROM moods WHERE slug='late-night-cravings');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='chicken-65'), (SELECT mood_id FROM moods WHERE slug='energetic');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Lassi', 'lassi',
(SELECT category_id FROM categories WHERE slug='beverage'),
(SELECT state_id FROM states WHERE slug='punjab'),
'veg', 'mild', 'Thick, chilled yogurt drink, sweet or salted, a Punjabi summer staple.', 'Yogurt is churned with water or milk and sweetened or salted, sometimes topped with a dollop of cream — a cooling drink built for Punjab\'s hot summers.', 'With roots going back centuries in Punjab, lassi reflects the region\'s dairy-rich agrarian economy and its need for cooling, hydrating drinks.', 'Common at weddings and summer gatherings across North India', 'Yogurt, water or milk, sugar or salt, cardamom (optional)',
150, 5, 18, 6, 10, 'assets/images/foods/lassi.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='lassi'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='lassi'), (SELECT mood_id FROM moods WHERE slug='energetic');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Filter Coffee', 'filter-coffee',
(SELECT category_id FROM categories WHERE slug='beverage'),
(SELECT state_id FROM states WHERE slug='tamil-nadu'),
'veg', 'mild', 'Strong, frothy South Indian coffee brewed through a traditional metal filter.', 'Coffee decoction brewed through a traditional two-chambered metal filter is mixed with hot milk and frothed by pouring between cup and tumbler (davara).', 'Coffee cultivation in South India dates to the 17th century, with filter coffee becoming a defining household ritual across Tamil Nadu and Karnataka.', 'Daily household ritual across South Indian homes', 'Coffee powder, chicory, milk, sugar',
60, 2, 8, 2, 15, 'assets/images/foods/filter-coffee.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='filter-coffee'), (SELECT mood_id FROM moods WHERE slug='energetic');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='filter-coffee'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Gulab Jamun', 'gulab-jamun',
(SELECT category_id FROM categories WHERE slug='dessert'),
(SELECT state_id FROM states WHERE slug='uttar-pradesh'),
'veg', 'mild', 'Deep-fried milk solids dumplings soaked in rose-cardamom syrup.', 'Soft dumplings made from khoya are deep-fried until golden-brown, then soaked in a fragrant rose and cardamom sugar syrup until they soften completely.', 'With roots traced to Persian gulab (rose) and jamun (a dark berry it visually resembles), this sweet entered Indian cuisine through medieval Persian-Mughal influence.', 'India\'s most universal festive sweet, eaten at nearly every celebration', 'Khoya, all-purpose flour, sugar syrup, rose water, cardamom',
300, 4, 44, 12, 40, 'assets/images/foods/gulab-jamun.jpg', 1, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='gulab-jamun'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='gulab-jamun'), (SELECT mood_id FROM moods WHERE slug='festive');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Dabeli', 'dabeli',
(SELECT category_id FROM categories WHERE slug='street-food'),
(SELECT state_id FROM states WHERE slug='gujarat'),
'veg', 'medium', 'Sweet and spicy potato filling stuffed in a bun with pomegranate and sev.', 'A spiced, slightly sweet potato mash flavored with dabeli masala is stuffed into a bun with pomegranate seeds, peanuts and sev for crunch.', 'Originating in Kutch, Gujarat, dabeli has grown from a regional snack into a popular street food across Western India over the past few decades.', 'Popular evening street snack across Gujarat and Maharashtra', 'Potato, dabeli masala, pomegranate, peanuts, sev, bun',
270, 6, 40, 10, 30, 'assets/images/foods/dabeli.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='dabeli'), (SELECT mood_id FROM moods WHERE slug='happy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='dabeli'), (SELECT mood_id FROM moods WHERE slug='rainy-day');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Egg Curry', 'egg-curry',
(SELECT category_id FROM categories WHERE slug='curry'),
(SELECT state_id FROM states WHERE slug='odisha'),
'egg', 'medium', 'Boiled eggs simmered in a spiced onion-tomato gravy.', 'Hard-boiled eggs are simmered in a robust onion-tomato gravy spiced with turmeric, chili and garam masala, a humble, protein-rich everyday curry.', 'A widespread regional dish with countless local variations, egg curry\'s Odisha version leans on mustard oil and a simpler spice profile than its North Indian cousins.', 'Everyday family meal across Eastern India', 'Eggs, onion, tomato, mustard oil, turmeric, garam masala',
280, 16, 10, 19, 30, 'assets/images/foods/egg-curry.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='egg-curry'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='egg-curry'), (SELECT mood_id FROM moods WHERE slug='energetic');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Til Laddu', 'til-laddu',
(SELECT category_id FROM categories WHERE slug='dessert'),
(SELECT state_id FROM states WHERE slug='madhya-pradesh'),
'veg', 'mild', 'Sesame seed and jaggery sweet balls, traditional winter energy food.', 'Roasted sesame seeds are bound with melted jaggery and shaped into round laddus, prized for the warmth and energy they\'re believed to provide in winter.', 'Strongly tied to Makar Sankranti celebrations across India, til laddu\'s sesame-jaggery combination is rooted in Ayurvedic ideas about winter nourishment.', 'The signature sweet of Makar Sankranti across much of India', 'Sesame seeds, jaggery, ghee, cardamom',
190, 4, 24, 10, 25, 'assets/images/foods/til-laddu.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='til-laddu'), (SELECT mood_id FROM moods WHERE slug='festive');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='til-laddu'), (SELECT mood_id FROM moods WHERE slug='energetic');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Poha', 'poha',
(SELECT category_id FROM categories WHERE slug='breakfast'),
(SELECT state_id FROM states WHERE slug='madhya-pradesh'),
'vegan', 'mild', 'Light flattened rice dish tempered with mustard seeds, turmeric and peanuts.', 'Flattened rice flakes are softened and stir-fried with mustard seeds, curry leaves, turmeric, peanuts and onion for a light, quick breakfast.', 'Indore in Madhya Pradesh is particularly famous for its poha, which became a defining street breakfast through the city\'s market culture.', 'Everyday breakfast staple across Western and Central India', 'Flattened rice, mustard seeds, peanuts, turmeric, onion, curry leaves',
250, 5, 42, 7, 20, 'assets/images/foods/poha.jpg', 1, 1, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='poha'), (SELECT mood_id FROM moods WHERE slug='healthy');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='poha'), (SELECT mood_id FROM moods WHERE slug='happy');

INSERT INTO foods
(name, slug, category_id, state_id, food_type, spice_level, short_description, description, history, festival_association, ingredients, calories, protein_g, carbs_g, fat_g, prep_time_minutes, image, is_trending, is_street_food, created_by)
SELECT 'Rabri', 'rabri',
(SELECT category_id FROM categories WHERE slug='dessert'),
(SELECT state_id FROM states WHERE slug='rajasthan'),
'veg', 'mild', 'Thick, sweetened reduced milk dessert flavored with saffron and nuts.', 'Milk is slow-simmered for hours until it thickens and reduces, sweetened and flavored with saffron, cardamom and chopped nuts.', 'A Rajasthani specialty often served chilled with malpua or jalebi, rabri reflects the region\'s deep love of slow-reduced milk sweets.', 'Served during festivals and as an accompaniment to malpua', 'Full-fat milk, sugar, saffron, cardamom, pistachio, almonds',
280, 7, 30, 14, 75, 'assets/images/foods/rabri.jpg', 0, 0, NULL;
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='rabri'), (SELECT mood_id FROM moods WHERE slug='festive');
INSERT INTO food_moods (food_id, mood_id) SELECT (SELECT food_id FROM foods WHERE slug='rabri'), (SELECT mood_id FROM moods WHERE slug='comfort-food');
