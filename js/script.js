// ===================================
// GENERAL UTILITIES
// ===================================

document.addEventListener('DOMContentLoaded', function() {
    initializeCart();
    initializeQuantity();
    initializeSearch();
    initializeAddToCart();
});

// ===================================
// CART MANAGEMENT
// ===================================

const CART_LOCAL_STORAGE_KEY = 'just_nuts_cart';

function initializeCart() {
    updateCartCount();
}

function getCart() {
    const cart = localStorage.getItem(CART_LOCAL_STORAGE_KEY);
    return cart ? JSON.parse(cart) : [];
}

function saveCart(cart) {
    localStorage.setItem(CART_LOCAL_STORAGE_KEY, JSON.stringify(cart));
    updateCartCount();
}

function addToCart(productId, productName = '', price = 0, quantity = 1) {
    const cart = getCart();
    
    // Check if product already exists in cart
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        // Get quantity from input if available
        const quantityInput = document.getElementById('quantity');
        const finalQuantity = quantityInput ? parseInt(quantityInput.value) : quantity;
        
        cart.push({
            id: productId,
            name: productName || `Product ${productId}`,
            price: price || 100,
            quantity: finalQuantity
        });
    }
    
    saveCart(cart);
    showAddToCartNotification();
}

function removeFromCart(productId) {
    let cart = getCart();
    cart = cart.filter(item => item.id !== productId);
    saveCart(cart);
    location.reload();
}

function updateCartQuantity(productId, quantity) {
    const cart = getCart();
    const item = cart.find(item => item.id === productId);
    
    if (item) {
        if (quantity <= 0) {
            removeFromCart(productId);
        } else {
            item.quantity = quantity;
            saveCart(cart);
        }
    }
}

function updateCartCount() {
    const cart = getCart();
    const count = cart.reduce((total, item) => total + item.quantity, 0);
    const cartCountElement = document.querySelector('.cart-count');
    
    if (cartCountElement) {
        cartCountElement.textContent = count;
    }
}

function showAddToCartNotification() {
    // Create notification element
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #28a745;
        color: white;
        padding: 15px 20px;
        border-radius: 5px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        z-index: 1000;
        animation: slideIn 0.3s ease-out;
    `;
    notification.textContent = '✓ Product added to cart!';
    document.body.appendChild(notification);
    
    // Remove notification after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// ===================================
// PRODUCT QUANTITY
// ===================================

function initializeQuantity() {
    const decreaseBtn = document.getElementById('decrease-qty');
    const increaseBtn = document.getElementById('increase-qty');
    const quantityInput = document.getElementById('quantity');
    
    if (decreaseBtn && increaseBtn && quantityInput) {
        decreaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            if (value > 1) {
                quantityInput.value = value - 1;
            }
        });
        
        increaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            quantityInput.value = value + 1;
        });
    }
    
    // Cart table quantity update
    const qtyInputs = document.querySelectorAll('.qty-input');
    qtyInputs.forEach(input => {
        input.addEventListener('change', function() {
            console.log('Quantity updated');
        });
    });
}

// ===================================
// ADD TO CART FUNCTIONALITY
// ===================================

function initializeAddToCart() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            addToCart(parseInt(productId));
        });
    });
}

// ===================================
// SEARCH FUNCTIONALITY
// ===================================

function initializeSearch() {
    const searchButton = document.querySelector('.search-box button');
    const searchInput = document.querySelector('.search-box input');
    
    if (searchButton && searchInput) {
        searchButton.addEventListener('click', function() {
            const query = searchInput.value.trim();
            if (query) {
                // Redirect to products page with search query
                window.location.href = 'products.php?search=' + encodeURIComponent(query);
            }
        });
        
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchButton.click();
            }
        });
    }
}

// ===================================
// SORT FUNCTIONALITY
// ===================================

document.addEventListener('DOMContentLoaded', function() {
    const sortBy = document.getElementById('sort-by');
    
    if (sortBy) {
        sortBy.addEventListener('change', function() {
            const sortValue = this.value;
            if (sortValue) {
                // Add sort functionality here
                console.log('Sort by: ' + sortValue);
            }
        });
    }
});

// ===================================
// IMAGE GALLERY
// ===================================

function initializeGallery() {
    const thumbnails = document.querySelectorAll('.thumbnail');
    const mainImage = document.querySelector('.product-main-image .placeholder-image');
    
    if (thumbnails.length > 0) {
        thumbnails.forEach((thumb, index) => {
            thumb.addEventListener('click', function() {
                // Remove active class from all thumbnails
                thumbnails.forEach(t => t.classList.remove('active'));
                // Add active class to clicked thumbnail
                this.classList.add('active');
            });
        });
    }
}

// ===================================
// SMOOTH SCROLLING
// ===================================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// ===================================
// ANIMATIONS
// ===================================

// Add animations for elements
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
`;
document.head.appendChild(style);

// ===================================
// LAZY LOADING IMAGES
// ===================================

function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.getAttribute('data-src');
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for browsers that don't support IntersectionObserver
        images.forEach(img => {
            img.src = img.getAttribute('data-src');
        });
    }
}

lazyLoadImages();

// ===================================
// FORM VALIDATION
// ===================================

function validateForm(formId) {
    const form = document.getElementById(formId);
    
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            const inputs = form.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#dc3545';
                } else {
                    input.style.borderColor = '#e0e0e0';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields');
            }
        });
    }
}

validateForm('contact-form');

// ===================================
// MOBILE MENU
// ===================================

function initializeMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navbar = document.querySelector('.navbar');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            navbar.classList.toggle('active');
        });
    }
}

initializeMobileMenu();

// ===================================
// WISHLIST
// ===================================

const WISHLIST_LOCAL_STORAGE_KEY = 'just_nuts_wishlist';

function addToWishlist(productId) {
    const wishlist = JSON.parse(localStorage.getItem(WISHLIST_LOCAL_STORAGE_KEY) || '[]');
    
    if (!wishlist.includes(productId)) {
        wishlist.push(productId);
        localStorage.setItem(WISHLIST_LOCAL_STORAGE_KEY, JSON.stringify(wishlist));
        showWishlistNotification('Added to wishlist!');
    } else {
        removeFromWishlist(productId);
        showWishlistNotification('Removed from wishlist!');
    }
}

function removeFromWishlist(productId) {
    let wishlist = JSON.parse(localStorage.getItem(WISHLIST_LOCAL_STORAGE_KEY) || '[]');
    wishlist = wishlist.filter(id => id !== productId);
    localStorage.setItem(WISHLIST_LOCAL_STORAGE_KEY, JSON.stringify(wishlist));
}

function showWishlistNotification(message) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #8B4513;
        color: white;
        padding: 15px 20px;
        border-radius: 5px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        z-index: 1000;
        animation: slideIn 0.3s ease-out;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// ===================================
// DARK MODE TOGGLE (Optional)
// ===================================

function initializeDarkMode() {
    const darkModeKey = 'just_nuts_dark_mode';
    const darkModeBtn = document.querySelector('.dark-mode-toggle');
    
    if (darkModeBtn) {
        const isDarkMode = localStorage.getItem(darkModeKey) === 'true';
        
        if (isDarkMode) {
            document.body.classList.add('dark-mode');
        }
        
        darkModeBtn.addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem(darkModeKey, isDark);
        });
    }
}

initializeDarkMode();

// ===================================
// CONSOLE MESSAGES
// ===================================

console.log('%c🧹 Welcome to Qualiclean! 🧹', 'font-size: 20px; color: #8B4513; font-weight: bold;');
console.log('Thank you for visiting our website!');
