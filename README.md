# Qualiclean - Professional Cleaning Services Website

A modern e-commerce website for professional cleaning services, built with PHP and responsive design.

## Project Structure

```
harshil/
├── index.php                 # Home page
├── products.php             # Products listing page
├── product-detail.php       # Individual product detail page
├── cart.php                 # Shopping cart page
├── checkout.php             # Checkout/Order page
├── account.php              # User account page
├── contact.php              # Contact us page
├── about.php                # About company page
├── privacy.php              # Privacy policy
├── terms.php                # Terms of service
├── shipping.php             # Shipping information
├── support.php              # Customer support page
├── faq.php                  # Frequently asked questions
│
├── css/
│   └── style.css            # Main stylesheet (1000+ lines)
│
├── js/
│   └── script.js            # JavaScript functionality
│
├── includes/
│   ├── header.php           # Header component (included in all pages)
│   └── footer.php           # Footer component (included in all pages)
│
├── images/                  # Placeholder for image files
│
└── README.md                # This file
```

## Features

### 1. Home Page (index.php)
- Hero section with call-to-action
- Shop by category section
- Featured products display
- Why choose us section with features

### 2. Products Page (products.php)
- View all products or filter by category
- Product grid with prices and discounts
- Sort functionality
- Categories include:
  - Nuts (Almonds, Cashews, Walnuts, etc.)
  - Dates
  - Dried Fruits
  - Seeds & Super Foods
  - Spices
  - Honey
  - Tea Tisanes

### 3. Product Detail Page (product-detail.php)
- Product images and thumbnails
- Detailed product information
- Price and discount display
- Quantity selector
- Add to cart functionality
- Product specifications
- Related products section

### 4. Shopping Cart (cart.php)
- View all cart items
- Update quantities
- Remove items
- Order summary with calculations
- Shipping and tax information
- Proceed to checkout

### 5. Checkout Page (checkout.php)
- Billing information form
- Multiple payment methods (Card, UPI, COD)
- Order summary display
- Security badges

### 6. Account Page (account.php)
- Login form
- User profile section
- Order history
- Wishlist
- Addresses management

### 7. Policy Pages
- Privacy Policy (privacy.php)
- Terms of Service (terms.php)
- Shipping Information (shipping.php)
- Support (support.php)
- FAQ (faq.php)

### 8. Contact Page (contact.php)
- Multiple store locations
- Contact information
- WhatsApp, Email, and Phone links
- Contact form

### 9. About Page (about.php)
- Company story
- Statistics
- Mission and vision
- Company values
- Benefits list

## Design Features

### Colors
- **Primary Color**: #8B4513 (Brown)
- **Secondary Color**: #D2691E (Dark Orange)
- **Accent Color**: #FF8C00 (Orange)
- **Text Dark**: #333333
- **Text Light**: #666666
- **Background Light**: #f9f9f9
- **Border Color**: #e0e0e0

### Responsive Design
- Mobile-first approach
- Breakpoints:
  - Desktop: 1200px+
  - Tablet: 768px - 1199px
  - Mobile: Below 768px
- Touch-friendly buttons and navigation

### User Experience Features
- Smooth scrolling
- Loading animations
- Cart notifications
- Wishlist functionality
- LocalStorage for cart and wishlist persistence
- Responsive navigation
- Breadcrumb navigation

## JavaScript Functionality

### Cart Management
- `addToCart()` - Add product to cart with LocalStorage
- `getCart()` - Retrieve cart from LocalStorage
- `removeFromCart()` - Remove product from cart
- `updateCartQuantity()` - Update product quantity
- `updateCartCount()` - Update cart icon badge

### UI Features
- Quantity increment/decrement buttons
- Add to cart notifications
- Wishlist management
- Product image gallery
- Form validation
- Smooth animations

## CSS Features

### Grid System
- CSS Grid for responsive layouts
- Flexbox for component layouts
- Mobile-first breakpoints
- Auto-fit grid columns

### Components
- Buttons (Primary, Secondary, Outline)
- Product cards
- Category cards
- Feature cards
- Form elements
- Navigation menu with dropdowns
- Hero section
- Footer with multiple columns

## Getting Started

### Prerequisites
- PHP 7.0 or higher
- Apache web server (XAMPP recommended)
- Modern web browser

### Installation

1. **Navigate to XAMPP htdocs:**
   ```bash
   cd c:\Drive\xampp82\htdocs\harshil
   ```

2. **The project structure is already created** with all necessary files and folders:
   - CSS folder with responsive stylesheet
   - JS folder with interactive JavaScript
   - Includes folder with header and footer components
   - Multiple PHP pages for different sections

3. **Start XAMPP:**
   - Open XAMPP Control Panel
   - Start Apache server
   - Start MySQL (optional, if using database later)

4. **Access the website:**
   ```
   http://localhost/harshil/
   ```

## Usage

### Add Products
Edit `products.php` and `product-detail.php` to add your products in the array:

```php
$products = [
    [
        'id' => 1,
        'name' => 'Product Name',
        'category' => 'category-name',
        'price' => 650,
        'original_price' => 850,
        'rating' => 4.5,
        'description' => 'Product description'
    ]
];
```

### Customize Colors
Edit `/css/style.css` CSS variables:

```css
:root {
    --primary-color: #8B4513;
    --secondary-color: #D2691E;
    --accent-color: #FF8C00;
    /* ... more colors ... */
}
```

### Add New Pages
1. Create a new `.php` file
2. Include header: `<?php include 'includes/header.php'; ?>`
3. Add your content
4. Include footer: `<?php include 'includes/footer.php'; ?>`

## Key PHP Features

- **Modular structure** with reusable header and footer
- **Array-based product data** (easily replace with database)
- **Dynamic category filtering**
- **URL-based parameter passing** for product details
- **PHP short tags** for clean template code

## Database Integration (Optional)

To integrate with a database, replace the array-based data with:

```php
$mysqli = new mysqli("localhost", "user", "password", "database");
$query = "SELECT * FROM products";
$result = $mysqli->query($query);
```

## Browser Compatibility

- Chrome (Latest)
- Firefox (Latest)
- Safari (Latest)
- Edge (Latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## File Sizes

- **CSS**: ~1000+ lines (style.css)
- **JavaScript**: ~500+ lines (script.js)
- **PHP**: ~50-200 lines per page

## Performance Optimizations

- Minified CSS and JS ready
- LocalStorage for client-side cart
- No database queries (file-based)
- Optimized images with placeholders
- Lazy loading image support
- Mobile-optimized design

## Security Considerations

- Add input validation for forms
- Implement CSRF protection
- Use prepared statements when adding database
- Sanitize user inputs
- Implement SSL/HTTPS for production

## Future Enhancements

1. Database integration (MySQL/PostgreSQL)
2. User authentication system
3. Payment gateway integration
4. Email notifications
5. Advanced search functionality
6. Product reviews and ratings
7. Inventory management
8. Admin dashboard
9. Email marketing integration
10. Analytics integration

## Support & Maintenance

For contact information, visit the [Contact Page](contact.php) or [Support Page](support.php)

Email: hello@justnuts.co
Phone: +91-9099844844

## License

This project is created for educational and commercial use.

## Author

Created as a premium e-commerce solution for dry fruits and nuts business.

---

**Last Updated**: February 20, 2026

**Version**: 1.0
