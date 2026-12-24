-- database/seeds/0001_sample_data.sql — LOCAL DEVELOPMENT SAMPLE DATA ONLY. Never run in production.
-- Load after migrations on an empty local database:
--   mysql -u USER -p DB_NAME < database/seeds/0001_sample_data.sql
-- The vehicles, prices and add-ons as published on keyscarrentalantigua.com on 2026-12-04 (no customer data).

INSERT INTO vehicles (`id`, `name`, `type`, `slug`, `showing`, `landing_order`, `base_price_XCD`, `base_price_USD`, `insurance`, `times_requested`, `people`, `bags`, `doors`, `4wd`, `ac`, `manual`, `image`) VALUES
    (1, 'Honda Fit', 'hatchback', 'honda_fit', 1, 1, 108, 40, 10, 0, 4, 2, 4, 0, 1, 0, 'honda_fit.avif'),
    (2, 'Toyota Corolla Axio', 'sedan', 'toyota_corolla_axio', 1, 3, 135, 50, 10, 0, 5, 2, 4, 0, 1, 0, 'toyota_corolla_axio.avif'),
    (3, 'Toyota Vitz', 'hatchback', 'toyota_vitz', 1, 2, 108, 40, 10, 0, 5, 2, 4, 0, 1, 0, 'toyota_vitz.avif'),
    (4, 'Toyota Yaris', 'sedan', 'toyota_yaris', 1, 4, 135, 50, 10, 0, 5, 2, 4, 0, 1, 0, 'toyota_yaris.avif');

-- The live site does not publish its multi-day discounts, so there are none in this sample.

INSERT INTO add_ons (`id`, `name`, `cost`, `description`, `abbr`, `fixed_price`) VALUES
    (1, 'Collision Insurance', NULL, 'Insurance base cost is USD$10/day. If applicable, a premium will be added to your bill after you place your order. Please see full rates for all vehicles below.', 'Collision Insurance', 0),
    (2, 'Antiguan Driving Permit (Required by Law)', 22.00, 'All drivers in Antigua must have an Antigua & Barbuda Temporary Drivers License (in addition to a valid Drivers License from your country of residence. The temporary Drivers License is valid for 3 months and costs USD$22.00.', 'Antiguan Driving Permit', 1),
    (3, 'Additional Driver', 22.00, 'An additional driver can be added to your rental agreement. Each driver must have a valid drivers license from their country of residence and is required to have an Antigua & Barbuda Temporary Drivers License.', 'Additional Driver', 1),
    (4, 'GPS Navigation (If Available)', 0.00, 'We have a limited number of GPS turn-by-turn navigation systems. This option is limited to availability.', 'GPS Navigation', 1),
    (5, 'Child Seat (If Available)', 0.00, 'Child safety seats are recommended by law for children under the age of four. This option is complementary and based on availability.', 'Child Seat', 1);

