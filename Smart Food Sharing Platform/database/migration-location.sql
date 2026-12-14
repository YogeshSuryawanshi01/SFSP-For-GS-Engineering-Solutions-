USE sfsp;
ALTER TABLE food_listings
  ADD COLUMN latitude DECIMAL(10,7) NULL AFTER postal_code,
  ADD COLUMN longitude DECIMAL(10,7) NULL AFTER latitude;
