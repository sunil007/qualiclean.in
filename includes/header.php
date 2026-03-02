<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Qualiclean - Professional Cleaning Solutions'; ?></title>
    <link rel="shortcut icon" href="images/fav.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>


    <!-- Header -->
    <header class="header">
        <div class="container-fluid px-0">
            <div class="header-top">
                <div class="container">
                    <div class="help-text">
                        <span>NEED HELP, CALL ON</span>
                        <a href="tel:+919987916600">+91-9987916600</a>
                    </div>
                </div>
            </div>

            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="index.php">
                            <img src="images/logo.png" alt="Qualiclean" class="logo-img">
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php">Home</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="products.php" id="categoryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Shop By Category
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="categoryDropdown">
                                        <li><a class="dropdown-item" href="products.php?category=Dishwash">Dishwash</a></li>
                                        <li><a class="dropdown-item" href="products.php?category=Floor%20Cleaner">Floor Cleaner</a></li>
                                        <li><a class="dropdown-item" href="products.php?category=Toilet%20Cleaner">Toilet Cleaner</a></li>
                                        <li><a class="dropdown-item" href="products.php?category=Glass%20Cleaner">Glass Cleaner</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="about.php">About Us</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="contact.php">Contact Us</a>
                                </li>
                            </ul>
                            <div class="search-box ms-3">
                                <input type="text" id="searchInput" class="form-control search-input" placeholder="Search products...">
                                <button onclick="searchProducts()" class="btn btn-search"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </header>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function searchProducts() {
            const query = document.getElementById('searchInput').value.toLowerCase().trim();
            if (!query) {
                alert('Please enter a search term');
                return;
            }
            
            const categories = ['Dishwash', 'Floor Cleaner', 'Toilet Cleaner', 'Glass Cleaner'];
            for (let cat of categories) {
                if (query.includes(cat.toLowerCase())) {
                    window.location.href = 'products.php?category=' + encodeURIComponent(cat);
                    return;
                }
            }
            
            window.location.href = 'products.php?search=' + encodeURIComponent(query);
        }

        // Allow Enter key to search
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        searchProducts();
                    }
                });
            }
        });
    </script>