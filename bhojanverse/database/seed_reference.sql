-- =========================================================
-- BhojanVerse Seed Data: States, Categories, Moods
-- =========================================================
USE bhojanverse;

-- ---------------------------------------------------------
-- STATES
-- ---------------------------------------------------------
INSERT INTO states (name, slug, region, description, image) VALUES
('Punjab', 'punjab', 'North', 'Land of five rivers, known for rich buttery gravies, tandoori cooking and hearty wheat-based food.', 'assets/images/states/punjab.jpg'),
('Rajasthan', 'rajasthan', 'North', 'Desert royalty translated into food — ghee-laden, slow-cooked, and built to survive scarce water and produce.', 'assets/images/states/rajasthan.jpg'),
('Delhi', 'delhi', 'North', 'A street food capital shaped by Mughal kitchens, Partition migrations, and every regional cuisine meeting at once.', 'assets/images/states/delhi.jpg'),
('Uttar Pradesh', 'uttar-pradesh', 'North', 'Home to Awadhi dum-cooking and Mughlai refinement, from Lucknow kebabs to Varanasi sweets.', 'assets/images/states/uttar-pradesh.jpg'),
('Kashmir', 'kashmir', 'North', 'Valley cuisine built around saffron, dried fruits, slow-cooked meats and the ceremonial Wazwan feast.', 'assets/images/states/kashmir.jpg'),
('Maharashtra', 'maharashtra', 'West', 'Coastal seafood meets inland spice — from Mumbai street food to Kolhapuri heat.', 'assets/images/states/maharashtra.jpg'),
('Gujarat', 'gujarat', 'West', 'India''s most famous vegetarian thali tradition, balancing sweet, salty and tangy in every meal.', 'assets/images/states/gujarat.jpg'),
('Goa', 'goa', 'West', 'Portuguese-influenced coastal cuisine built on coconut, kokum, vinegar and fresh catch.', 'assets/images/states/goa.jpg'),
('Tamil Nadu', 'tamil-nadu', 'South', 'Temple-town vegetarian classics and a fermentation tradition that built the modern South Indian breakfast.', 'assets/images/states/tamil-nadu.jpg'),
('Kerala', 'kerala', 'South', 'Coconut, curry leaves and spice-trade history define God''s Own Country''s cuisine.', 'assets/images/states/kerala.jpg'),
('Andhra Pradesh', 'andhra-pradesh', 'South', 'Among the spiciest food traditions in India, built around tamarind, chillies and rice.', 'assets/images/states/andhra-pradesh.jpg'),
('Karnataka', 'karnataka', 'South', 'From Udupi vegetarian temple food to Mysore''s royal sweets and Bisi Bele Bath comfort.', 'assets/images/states/karnataka.jpg'),
('West Bengal', 'west-bengal', 'East', 'A culture where fish and sweets are practically religion, refined over centuries of Bengali tradition.', 'assets/images/states/west-bengal.jpg'),
('Bihar', 'bihar', 'East', 'Earthy, rustic flavors built around litti, sattu and a no-fuss approach to cooking.', 'assets/images/states/bihar.jpg'),
('Odisha', 'odisha', 'East', 'Temple cuisine traditions, especially the Mahaprasad of Puri''s Jagannath Temple.', 'assets/images/states/odisha.jpg'),
('Assam', 'assam', 'North-East', 'Subtle, fermented, and herb-forward cuisine shaped by the Brahmaputra valley.', 'assets/images/states/assam.jpg'),
('Telangana', 'telangana', 'South', 'Hyderabadi Nizami cuisine — biryani, kebabs and Persian-Mughal fusion at its finest.', 'assets/images/states/telangana.jpg'),
('Madhya Pradesh', 'madhya-pradesh', 'Central', 'Heartland cuisine blending Maharashtrian, Rajasthani and UP influences with its own street food identity.', 'assets/images/states/madhya-pradesh.jpg');

-- ---------------------------------------------------------
-- CATEGORIES
-- ---------------------------------------------------------
INSERT INTO categories (name, slug, icon, description) VALUES
('Street Food', 'street-food', 'fa-cart-shopping', 'Quick bites sold on roadside stalls and carts across India.'),
('Main Course', 'main-course', 'fa-bowl-rice', 'Hearty centerpiece dishes for lunch and dinner.'),
('Snacks', 'snacks', 'fa-cookie-bite', 'Light bites for tea-time or in-between meals.'),
('Dessert', 'dessert', 'fa-ice-cream', 'Sweets and desserts for celebrations and everyday indulgence.'),
('Breakfast', 'breakfast', 'fa-mug-hot', 'Morning staples eaten across Indian households.'),
('Bread', 'bread', 'fa-bread-slice', 'Flatbreads and baked breads central to Indian meals.'),
('Rice Dish', 'rice-dish', 'fa-bowl-food', 'Rice-based one-pot and accompanying dishes.'),
('Curry', 'curry', 'fa-pepper-hot', 'Gravies and curries served with rice or bread.'),
('Beverage', 'beverage', 'fa-mug-saucer', 'Traditional drinks, both hot and cold.'),
('Fermented & Pickled', 'fermented-pickled', 'fa-jar', 'Dishes built on fermentation or pickling traditions.');

-- ---------------------------------------------------------
-- MOODS
-- ---------------------------------------------------------
INSERT INTO moods (name, slug, emoji, description, color_hex) VALUES
('Happy', 'happy', '😊', 'Bright, celebratory dishes that match a good mood.', '#F4C95D'),
('Comfort Food', 'comfort-food', '🤗', 'Warm, familiar dishes that feel like home.', '#A63D2E'),
('Energetic', 'energetic', '⚡', 'Protein and carb-rich dishes to fuel an active day.', '#D97706'),
('Healthy', 'healthy', '🥗', 'Light, nutrient-dense dishes for mindful eating.', '#4F7942'),
('Rainy Day', 'rainy-day', '🌧️', 'Hot, crispy and spicy dishes perfect for monsoon cravings.', '#5B7C99'),
('Festive', 'festive', '🎉', 'Celebration dishes tied to Indian festivals and special occasions.', '#C0392B'),
('Late Night Cravings', 'late-night-cravings', '🌙', 'Indulgent, satisfying dishes for late-night hunger.', '#2C1810');
