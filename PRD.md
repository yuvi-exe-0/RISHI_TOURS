Product Requirements Document
Rishi Tours & Travels
Full-Stack Travel Agency Website
Single-File-Per-Page Architecture
17+ Years of Travel Excellence
Version 1.0
 
1. Executive Summary
1.1 Company Overview
Rishi Tours & Travels is a well-established travel agency with over 17 years of experience in providing comprehensive domestic tour packages, hotel bookings, transport services, and event management solutions. Based in Indore, Madhya Pradesh, the company specializes in curated travel experiences across major Indian destinations including Agra, Gwalior, Orchha, Khajuraho, and Varanasi, while also catering to inbound international tourists.
1.2 Project Purpose
This Product Requirements Document defines the specifications for developing a full-stack web application for Rishi Tours & Travels using a single-file-per-page architecture. The website will serve as the primary digital platform for customers to discover tour packages, make bookings, and interact with the agency, while providing staff and administrators with powerful tools to manage operations, bookings, and content.
1.3 Key Objectives
•	Create a user-friendly platform for customers to browse and book travel services
•	Enable efficient management of tour packages, hotels, and transport services
•	Streamline inquiry and booking management for staff and agents
•	Showcase the company's 17+ years of experience and service excellence
•	Provide seamless cPanel deployment with minimal configuration
•	Maintain simple, maintainable codebase using single-file-per-page approach
1.4 Target Users
•	Customers/Visitors: Domestic and international travelers seeking tour packages and travel services
•	Agents/Staff: Travel agents managing bookings, packages, and customer inquiries
•	Administrators: System administrators with full control over website content and operations
 
2. System Architecture
2.1 Single-File-Per-Page Philosophy
The Rishi Tours & Travels website follows a single-file-per-page architecture where each page is a self-contained PHP file combining frontend presentation, backend logic, and database operations. This approach ensures simplicity, easy maintenance, and straightforward deployment to cPanel hosting without requiring complex build processes or framework dependencies.
2.2 Technology Stack
Component	Technology
Backend	PHP 7.4+ (preferably 8.0+)
Database	MySQL 5.7+ or MariaDB 10.3+
Frontend	HTML5, CSS3, JavaScript (ES6+)
CSS Framework	Bootstrap 5.x (for responsive design)
JavaScript Library	jQuery 3.x (for AJAX and form handling)
Server	Apache 2.4+ with mod_rewrite
Development	XAMPP/MAMP (local server)
Production	cPanel hosting with PHP & MySQL

2.3 Page Structure Pattern
Every page in the Rishi Tours & Travels website follows this consistent structure:
1.	Configuration Loading: Include config.php (database credentials, site settings, constants)
2.	Authentication Check: Verify user session if page requires login
3.	Backend Processing: Handle form submissions, database queries, business logic
4.	Data Preparation: Fetch and prepare data for display (packages, bookings, etc.)
5.	Header Template: Include reusable header with navigation, logo, user menu
6.	Main Content: Page-specific HTML, tour listings, booking forms, etc.
7.	Footer Template: Include reusable footer with contact info, social links, scripts
 
3. Customer (Visitor/User) Features
3.1 Travel Discovery & Browsing
3.1.1 Tour Package Browsing
•	Browse all available domestic tour packages
•	Destination-wise package listing (Agra, Gwalior, Orchha, Khajuraho, Varanasi, etc.)
•	Search packages by destination, duration, or price range
•	Filter packages by category (cultural, heritage, religious, adventure)
•	Sort by price (low to high, high to low), duration, or popularity
3.1.2 Package Details & Itineraries
•	View detailed package information (inclusions, exclusions, pricing)
•	Day-wise itinerary with activities and sightseeing details
•	Photo gallery showcasing destinations and accommodations
•	Package highlights and special features
•	Terms and conditions specific to each package
3.2 Booking & Inquiry Management
3.2.1 Tour Package Booking
•	Submit tour package booking request with travel dates
•	Select number of travelers (adults, children, infants)
•	Provide contact information and special requirements
•	Receive instant confirmation email with booking reference
3.2.2 Hotel Booking Inquiry
•	Submit hotel booking inquiry for domestic destinations
•	Inbound (international guest) hotel booking inquiry
•	Select hotel category (budget, standard, deluxe, luxury)
•	Specify check-in/check-out dates and room requirements
•	Browse special negotiated hotel rates
3.2.3 Transport Booking Inquiry
•	View luxury vehicle listings with photos and specifications
•	View vehicle-wise tariff rates and pricing details
•	Submit transport booking request with pickup/drop locations
•	Driver and travel assistance support details
3.2.4 Ticket Booking Services
•	Train ticket booking inquiry
•	Flight ticket booking inquiry
•	Provide travel details and preferences for quotation
3.2.5 Custom Itinerary Request
•	Request custom tour itinerary based on specific requirements
•	Specify destinations, duration, budget, and preferences
•	Receive personalized itinerary proposal from travel experts
3.3 Events & Banquet Services
3.3.1 Banquet Booking
•	Browse banquet venues for conferences and meetings
•	Wedding and marriage party venue booking
•	View venue details, capacity, and amenities
•	Submit event inquiry with date, guest count, and requirements
•	Receive venue availability confirmation and quotation
3.4 Trust & Engagement
3.4.1 Company Information
•	View company profile highlighting 17+ years of experience
•	Service area coverage display (destinations served)
•	Partner agency information and affiliations
•	Contact information, office address, and support channels
3.4.2 Customer Reviews & Testimonials
•	Browse customer testimonials and reviews
•	View ratings for packages, hotels, and services
•	Submit review after completing a tour
 
4. Agent / Staff Features
4.1 Package Management
4.1.1 Tour Package Administration
•	Create new tour packages with complete details
•	Edit existing package information, pricing, and itineraries
•	Upload package images and photo galleries
•	Manage package availability and seasonal pricing
•	Set package duration, inclusions, and exclusions
•	Archive or delete outdated packages
4.1.2 Custom Itinerary Creation
•	Build custom itineraries for customer requests
•	Drag-and-drop day-wise activity planning
•	Calculate pricing based on selected services
•	Send custom itinerary proposals to customers
4.2 Hotel & Transport Management
4.2.1 Hotel Database Management
•	Add and manage hotel listings by destination
•	Upload hotel photos, amenities, and room categories
•	Set negotiated rates and seasonal pricing
•	Update hotel availability and contact information
4.2.2 Vehicle & Transport Management
•	Manage luxury vehicle fleet listings
•	Upload vehicle photos and specifications
•	Set vehicle-wise tariff rates (per km, per day, package rates)
•	Update vehicle availability and maintenance schedules
4.3 Booking & Inquiry Management
4.3.1 Inquiry Dashboard
•	View all customer inquiries in centralized dashboard
•	Filter inquiries by type (package, hotel, transport, event)
•	Sort by date, status, priority, or agent assignment
•	Search inquiries by customer name, email, or reference number
4.3.2 Booking Status Management
•	Update booking status (pending, confirmed, in-progress, completed, cancelled)
•	Add internal notes and follow-up reminders
•	Send status update emails to customers
•	Track payment status and pending amounts
4.3.3 Customer Communication
•	Send quotations and pricing proposals
•	Share detailed itineraries and travel documents
•	Email templates for common communications
•	Track communication history with customers
4.4 Performance Tracking
4.4.1 Analytics & Reporting
•	View package-wise booking statistics
•	Track inquiry-to-conversion rates
•	Monitor revenue by package, destination, or time period
•	Generate booking reports for management review
4.4.2 Customer Feedback
•	Review customer ratings and testimonials
•	Respond to customer feedback and reviews
•	Identify areas for service improvement
 
5. Administrator Features
5.1 User & Staff Management
5.1.1 Agent & Staff Administration
•	Create and manage agent/staff accounts
•	Assign roles and permissions (agent, manager, admin)
•	Track agent performance and activity logs
•	Deactivate or remove staff accounts
5.1.2 Role-Based Access Control
•	Define granular permissions for different user roles
•	Control access to sensitive features (pricing, reports, settings)
•	Audit trail of user actions and changes
5.2 Content & Service Control
5.2.1 Package Approval & Control
•	Review and approve packages created by agents
•	Edit or reject packages with revision comments
•	Set featured or highlighted tour packages
•	Control package visibility and publishing
5.2.2 Pricing & Service Management
•	Set and update master pricing for services
•	Manage destination categories and classifications
•	Control seasonal pricing and discount strategies
•	Approve special rates and custom pricing
5.3 Booking & Inquiry Oversight
5.3.1 Complete Booking Visibility
•	View all bookings and inquiries across the system
•	Monitor booking trends and patterns
•	Generate comprehensive booking reports
5.3.2 Inquiry Assignment & Distribution
•	Assign inquiries to specific agents
•	Redistribute workload among staff
•	Monitor agent response times and efficiency
5.3.3 Customer Communication Management
•	Oversee all customer communications
•	Create and manage email templates
•	Send bulk notifications and announcements
5.4 Website & System Settings
5.4.1 Homepage & Banner Management
•	Manage homepage banner images and sliders
•	Update featured packages and promotions
•	Control homepage content sections and widgets
•	Manage testimonial displays and highlights
5.4.2 Contact & Communication Settings
•	Update company contact details (phone, email, address)
•	Configure email server settings (SMTP)
•	Manage social media links and integration
•	Set up automated email notifications
5.4.3 SEO & Meta Content Control
•	Manage page titles, meta descriptions, and keywords
•	Configure URL slugs and routing
•	Update sitemap and robots.txt
•	Google Analytics and tracking code integration
 
6. Database Schema Design
6.1 Core Tables Overview
Table Name	Purpose
users	Staff, agents, and admin user accounts
destinations	Tourist destinations (Agra, Gwalior, etc.)
tour_packages	Tour package details, pricing, itineraries
package_itinerary	Day-wise itinerary details for packages
hotels	Hotel listings with rates and amenities
vehicles	Transport fleet details and specifications
vehicle_tariffs	Vehicle-wise pricing and tariff rates
bookings	Customer booking requests and reservations
inquiries	Customer inquiries and quote requests
banquet_venues	Event and banquet venue information
reviews	Customer reviews and testimonials
gallery	Photo gallery images for destinations and packages
settings	System configuration and site settings

6.2 Key Field Requirements
All database tables must follow these standard conventions:
•	Primary key: id (INT AUTO_INCREMENT)
•	Timestamps: created_at, updated_at (DATETIME)
•	Soft delete: deleted_at (DATETIME NULL) for important records
•	Status fields: status (ENUM or VARCHAR) for workflow tracking
•	Foreign keys: Proper constraints with ON DELETE and ON UPDATE rules
•	Indexes: On frequently queried columns (destination_id, package_id, etc.)
 
7. File Structure & Organization
7.1 Directory Structure
Directory	Contents
/config	config.php (database, site settings, constants)
/includes	Helper files (db_helper.php, auth_helper.php, etc.)
/templates	header.php, footer.php, navigation.php, etc.
/assets	/css, /js, /images, /fonts subdirectories
/uploads	/packages, /hotels, /vehicles, /gallery subdirectories
/pages	Public pages (index.php, packages.php, contact.php, etc.)
/admin	Admin panel pages (dashboard.php, manage-packages.php, etc.)
/agent	Agent pages (inquiries.php, bookings.php, etc.)
/database	schema.sql, seed_data.sql

7.2 Key Page Files
7.2.1 Public Pages (/pages)
•	index.php - Homepage with featured packages and highlights
•	packages.php - All tour packages listing
•	package-details.php - Individual package details and itinerary
•	destinations.php - Destination listing
•	hotels.php - Hotel listings and rates
•	transport.php - Vehicle listings and tariffs
•	banquets.php - Event and banquet venue information
•	about.php - Company profile and experience
•	contact.php - Contact form and information
•	gallery.php - Photo gallery
7.2.2 Agent Pages (/agent)
•	login.php - Agent authentication
•	dashboard.php - Agent overview and statistics
•	inquiries.php - Manage customer inquiries
•	bookings.php - Manage bookings and reservations
•	packages.php - Create and manage packages
•	profile.php - Agent profile management
7.2.3 Admin Pages (/admin)
•	login.php - Admin authentication
•	dashboard.php - System overview and analytics
•	manage-users.php - Staff and agent management
•	manage-packages.php - Package approval and control
•	manage-hotels.php - Hotel database management
•	manage-vehicles.php - Transport fleet management
•	manage-bookings.php - Complete booking oversight
•	settings.php - Website and system configuration
•	reports.php - Analytics and reporting
 
8. Component Reusability Strategy
8.1 Template Components (/templates)
8.1.1 Layout Templates
•	header.php: Site logo, main navigation, user menu, search bar
•	footer.php: Company info, quick links, social media, contact details
•	navigation.php: Main menu with active state highlighting
•	breadcrumbs.php: Dynamic breadcrumb navigation
8.1.2 Travel-Specific Components
•	package-card.php: Reusable package display card with image, price, duration
•	destination-card.php: Destination thumbnail with highlights
•	hotel-card.php: Hotel display with rating, amenities, pricing
•	vehicle-card.php: Vehicle display with specifications and rates
•	review-display.php: Customer review/testimonial card
8.1.3 Functional Components
•	booking-form.php: Standard booking inquiry form template
•	search-filter.php: Package search and filter component
•	pagination.php: Reusable pagination controls
•	alerts.php: Success, error, warning message displays
•	modal.php: Modal dialog for quick views and confirmations
8.2 Helper Functions (/includes)
8.2.1 Database Helper (db_helper.php)
•	Database connection initialization with PDO
•	Prepared statement execution functions
•	Result fetching utilities (single row, multiple rows, count)
•	Transaction management functions
8.2.2 Authentication Helper (auth_helper.php)
•	User login and session creation
•	Role-based access control checks
•	Password hashing and verification
•	Session timeout and logout management
8.2.3 Validation Helper (validation_helper.php)
•	Email, phone, and form field validation
•	Data sanitization and XSS prevention
•	File upload validation (type, size, extension)
•	CSRF token generation and validation
8.2.4 Travel Utility Helper (travel_helper.php)
•	Date formatting for travel dates (check-in, check-out, tour dates)
•	Price formatting and currency display
•	Duration calculation (nights, days)
•	Package URL slug generation
•	Email notification sending (booking confirmations, quotations)
8.2.5 Image Helper (image_helper.php)
•	Image upload and storage
•	Image resizing and thumbnail generation
•	Watermarking for package and hotel images
•	Image optimization and compression
 
9. Deployment Process
9.1 Local Development Setup
8.	Install XAMPP (or equivalent) on development machine
9.	Clone/download project to htdocs directory
10.	Create MySQL database 'rishi_tours' via phpMyAdmin
11.	Import /database/schema.sql and seed_data.sql
12.	Copy config.sample.php to config.php
13.	Update config.php with local database credentials
14.	Set uploads directory permissions to 755
15.	Access website at http://localhost/rishi-tours
9.2 cPanel Deployment Steps
9.2.1 File Upload
16.	Log in to cPanel hosting account
17.	Navigate to File Manager → public_html
18.	Upload project ZIP file or use FTP client
19.	Extract files if uploaded as ZIP
9.2.2 Database Setup
20.	Navigate to MySQL Databases in cPanel
21.	Create new database: [username]_rishi_tours
22.	Create database user with strong password
23.	Grant ALL PRIVILEGES to user on database
24.	Import schema.sql via phpMyAdmin
9.2.3 Configuration
Edit /config/config.php with production settings:
•	Database host (usually 'localhost')
•	Database name, username, password
•	Site URL (https://www.rishitours.com)
•	Disable debug mode, enable error logging
•	Set production email settings (SMTP)
9.2.4 File Permissions
25.	Set directory permissions to 755
26.	Set file permissions to 644
27.	Set /uploads and subdirectories to 755 (writable)
9.2.5 .htaccess Configuration
Create/update .htaccess file for clean URLs and security:
•	Enable mod_rewrite for clean URLs
•	Force HTTPS redirect
•	Prevent directory browsing
•	Set security headers and PHP settings
9.3 Post-Deployment Testing
•	Verify homepage loads correctly
•	Test package browsing and details pages
•	Submit test booking inquiry
•	Test agent and admin login
•	Verify email notifications work
•	Test image uploads and gallery
•	Check mobile responsiveness
 
10. Security Requirements
10.1 Input Validation
•	Server-side validation for all form inputs
•	Whitelist validation for destination names, package types
•	Email and phone number format validation
•	Date range validation for bookings
•	Numeric validation for prices and quantities
10.2 SQL Injection Prevention
•	Use prepared statements exclusively (PDO)
•	Never concatenate user input into queries
•	Parameterize all database queries
•	Limit database user privileges
10.3 XSS Prevention
•	Use htmlspecialchars() for all user-generated output
•	Sanitize rich text content from package descriptions
•	Set Content-Security-Policy headers
•	Filter JavaScript from user inputs
10.4 Authentication Security
•	Password hashing with PASSWORD_BCRYPT
•	Minimum password requirements (8+ characters, mixed case, numbers)
•	Session regeneration after login
•	Account lockout after 5 failed login attempts
•	Automatic logout after 30 minutes of inactivity
10.5 File Upload Security
•	Validate file types by MIME type and content
•	Restrict allowed extensions (jpg, jpeg, png, pdf)
•	Limit file size (max 5MB per file)
•	Rename uploaded files with random names
•	Prevent PHP execution in upload directories
10.6 CSRF Protection
•	Generate unique CSRF tokens for each session
•	Include tokens in all forms
•	Validate tokens on form submission
•	Reject requests with missing or invalid tokens
 
11. Technical Specifications
11.1 Performance Requirements
•	Page load time under 2 seconds on average hosting
•	Database query execution time under 100ms
•	Image optimization for web delivery (max 200KB per image)
•	Minified CSS and JavaScript in production
11.2 Browser Compatibility
•	Chrome 90+ (latest 2 versions)
•	Firefox 90+ (latest 2 versions)
•	Safari 14+ (latest 2 versions)
•	Edge 90+ (latest 2 versions)
•	Mobile browsers (iOS Safari, Chrome Mobile)
11.3 Responsive Design Breakpoints
•	Mobile: 320px - 767px
•	Tablet: 768px - 1023px
•	Desktop: 1024px and above
11.4 Email Requirements
•	SMTP configuration for reliable email delivery
•	HTML email templates for booking confirmations
•	Automated emails for inquiry submissions
•	Email logging for tracking sent messages
 
12. Appendix
12.1 Configuration File Structure
The config.php file should contain all essential settings organized into logical sections:
•	Database Configuration: Host, username, password, database name, charset
•	Site Settings: Site name 'Rishi Tours & Travels', tagline, logo path
•	Contact Information: Phone, email, address, office hours
•	Email Settings: SMTP host, port, username, password, from address
•	Path Constants: Base URL, upload paths, asset directories
•	Environment: Development/Production mode, debug settings
12.2 Sample Page Structure
Every page follows this consistent structure pattern:
28.	1. PHP Section (Top of File)
•	Include config.php
•	Include necessary helpers (db, auth, validation)
•	Authentication/authorization checks
•	Process form submissions (POST handling)
•	Fetch data from database
29.	2. HTML Section
•	Include header template
•	Page-specific content
•	Include footer template
12.3 Required PHP Extensions
Extension	Purpose
PDO / MySQLi	Database connectivity
GD Library	Image processing and thumbnail generation
cURL	External API requests (payment gateways)
mbstring	Multi-byte string handling
OpenSSL	Secure connections and encryption
JSON	Data encoding/decoding

12.4 Maintenance & Support
Regular maintenance tasks to ensure optimal performance and security:
•	Weekly database backups (automated via cPanel cron)
•	Monthly security updates for PHP and server software
•	Regular error log monitoring and cleanup
•	Database optimization (table optimization, index maintenance)
•	Image cleanup for deleted packages and hotels
•	Performance monitoring and optimization
12.5 Future Enhancements
Potential features for future releases (Phase 2):
•	Online payment integration (Razorpay, PayU)
•	Real-time chat support for customer inquiries
•	Multi-language support (English, Hindi)
•	Customer portal for booking history and itineraries
•	Advanced reporting and analytics dashboard
•	SMS notifications for booking updates
•	Integration with hotel and transport booking APIs
