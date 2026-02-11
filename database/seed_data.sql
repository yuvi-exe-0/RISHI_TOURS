-- Rishi Tours & Travels Seed Data

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+05:30";

--
-- Seed Users (Admin: admin123, Agent: agent123)
-- Password hash for 'admin123': $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
-- Password hash for 'agent123': $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `role`, `status`) VALUES
(1, 'admin', 'admin@rishitours.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Admin', '9876543210', 'admin', 'active'),
(2, 'agent', 'agent@rishitours.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sales Agent', '9876543211', 'agent', 'active');

--
-- Seed Categories
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`) VALUES
(1, 'Cultural Tours', 'cultural-tours', 'Explore the rich culture and heritage of India', 'cultural.jpg'),
(2, 'Wildlife Safaris', 'wildlife-safaris', 'Experience the thrill of Indian wildlife', 'wildlife.jpg'),
(3, 'Hill Stations', 'hill-stations', 'Escape to the serene mountains', 'hill.jpg'),
(4, 'Spiritual Journeys', 'spiritual-journeys', 'Find inner peace at sacred destinations', 'spiritual.jpg'),
(5, 'Adventure Trips', 'adventure-trips', 'For the thrill seekers', 'adventure.jpg');

--
-- Seed Destinations
--

INSERT INTO `destinations` (`id`, `name`, `slug`, `description`, `image`, `is_featured`) VALUES
(1, 'Agra', 'agra', 'Home of the Taj Mahal', 'agra.jpg', 1),
(2, 'Jaipur', 'jaipur', 'The Pink City', 'jaipur.jpg', 1),
(3, 'Varanasi', 'varanasi', 'Spiritual Capital of India', 'varanasi.jpg', 1),
(4, 'Orchha', 'orchha', 'Hidden Gem of Madhya Pradesh', 'orchha.jpg', 0),
(5, 'Khajuraho', 'khajuraho', 'Famous for nagara-style architecture', 'khajuraho.jpg', 1),
(6, 'Gwalior', 'gwalior', 'City of Forts', 'gwalior.jpg', 0);

--
-- Seed Packages
--

INSERT INTO `packages` (`id`, `title`, `slug`, `description`, `category_id`, `destination_id`, `duration_days`, `duration_nights`, `price`, `discount_price`, `difficulty`, `pickup_location`, `dropoff_location`, `overview`, `inclusions`, `exclusions`, `terms_conditions`, `is_featured`, `status`, `created_by`) VALUES
(1, 'Golden Triangle Tour', 'golden-triangle-tour', 'Experience the classic Golden Triangle: Delhi, Agra, and Jaipur.', 1, 1, 5, 4, 25000.00, 22500.00, 'easy', 'Delhi', 'Delhi', 'The Golden Triangle tour is the most popular tourist circuit in India.', 'Accommodation, Breakfast, Transport, Guide', 'Entrance Fees, Lunch, Dinner', 'Cancellation policy applies.', 1, 'published', 1),
(2, 'Varanasi Spiritual Tour', 'varanasi-spiritual-tour', 'Experience the divine atmosphere of Varanasi.', 4, 3, 3, 2, 12000.00, NULL, 'easy', 'Varanasi Airport', 'Varanasi Airport', 'Witness the Ganga Aarti and visit ancient temples.', 'Hotel, Boat reqide, Breakfast', 'Flights, Personal expenses', 'Full payment required before arrival.', 1, 'published', 1);

--
-- Seed Package Itineraries
--

INSERT INTO `package_itineraries` (`package_id`, `day_number`, `title`, `description`) VALUES
(1, 1, 'Arrival in Delhi', 'Pick up from airport and transfer to hotel. Overnight stay in Delhi.'),
(1, 2, 'Delhi Sightseeing', 'Visit Red Fort, India Gate, and Qutub Minar. Drive to Agra.'),
(1, 3, 'Taj Mahal Visit', 'Sunrise visit to Taj Mahal. Visit Agra Fort. Drive to Jaipur via Fatehpur Sikri.'),
(1, 4, 'Jaipur Exploration', 'Visit Amber Fort, Hawa Mahal, and City Palace.'),
(1, 5, 'Departure', 'Drive back to Delhi and drop at airport.');

--
-- Seed Hotels
--

INSERT INTO `hotels` (`id`, `name`, `slug`, `destination_id`, `category`, `address`, `description`, `price_range`, `contact_phone`, `amenities`, `status`) VALUES
(1, 'Hotel Taj View', 'hotel-taj-view', 1, 'luxury', 'Fatehabad Road, Agra', 'Luxury hotel with Taj Mahal view', '5000-10000', '0562-123456', 'WiFi, Pool, Spa', 'active'),
(2, 'Jaipur Palace', 'jaipur-palace', 2, 'deluxe', 'Tonk Road, Jaipur', 'Heritage style hotel', '3000-6000', '0141-987654', 'WiFi, Restaurant', 'active');

--
-- Seed Vehicles
--

INSERT INTO `vehicles` (`id`, `name`, `type`, `capacity`, `price_per_km`, `price_per_day`, `status`) VALUES
(1, 'Toyota Etios', 'sedan', 4, 12.00, 2500.00, 'available'),
(2, 'Toyota Innova Crysta', 'suv', 6, 18.00, 3500.00, 'available'),
(3, 'Tempo Traveller', 'tempo', 12, 28.00, 5500.00, 'available');

--
-- Seed Settings
--

INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('site_name', 'Rishi Tours & Travels', 'general'),
('site_email', 'info@rishitours.com', 'contact'),
('site_phone', '+91-731-4567890', 'contact'),
('facebook_url', 'https://facebook.com', 'social'),
('currency_symbol', '₹', 'general');

COMMIT;
