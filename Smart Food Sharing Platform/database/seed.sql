USE sfsp;
INSERT IGNORE INTO food_categories(name) VALUES ('Cooked Meals'),('Fruits'),('Vegetables'),('Bakery Items'),('Packaged Food'),('Grains and Staples'),('Dairy Products'),('Beverages'),('Other');
INSERT IGNORE INTO platform_settings(setting_key,setting_value) VALUES ('platform_name','Smart Food Sharing Platform'),('demo_data_notice','No demo listings are inserted. All impact metrics reflect actual platform records.');
