# Multi-role E-commerce Management System

A comprehensive e-commerce management system with administrator, customer, and vendor portals featuring AI-powered market trend analysis.

## Features

### Administrator Panel
- Dashboard with analytics
- User and vendor management
- Product and category management
- Inventory and logistics tracking
- Sales and market trend reports
- Export functionality for orders and reports
- Market trend analysis with Gemini AI integration

### Customer Portal
- Product browsing
- Shopping cart and wishlist
- Order management and checkout
- Profile and account settings

### Vendor Interface
- Product listing and inventory control
- Shop profile management
- Vendor application and status tracking

### System-wide Features
- Email integration (via PHPMailer)
- Barcode generation for products
- Role-based access control
- Database schema versioning

## AI Integration
- Google Gemini API for market trend analysis
- Automated business intelligence insights
- Competitive analysis and forecasting
- Optimization strategy recommendations

## Technology Stack
- **Backend:** PHP 8.2+
- **Frontend:** HTML, CSS (SB Admin 2 theme), JavaScript, SCSS
- **Database:** MySQL
- **Dependencies:** Composer
- **Libraries:** 
  - phpmailer/phpmailer for email handling
  - picqer/php-barcode-generator for barcode generation
  - gemini-api-php/client for AI integration

## Installation
1. Clone the repository
2. Install dependencies: `composer install`
3. Configure database settings in `config/database.php`
4. Set up web server with document root pointing to project directory

## Setup Gemini API
1. Obtain a Google Gemini API key
2. Configure the API key in the admin panel
3. Ensure your server can make outbound HTTPS requests to Google's API

## License
This project is proprietary software for the capstone system.