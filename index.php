<?php
// Start the session to see if a user is logged in
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F&S Clothing | Modern Fashion</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* --- GENERAL & NAV STYLES --- */
        body { margin: 0; background-color: #fdfae9; }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            background: #fdfae9;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .nav-links { list-style: none; display: flex; gap: 25px; padding: 0; }
        .nav-links li a { text-decoration: none; color: #333; font-family: 'Lato', sans-serif; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        
        .nav-icons { display: flex; align-items: center; gap: 20px; }
        .nav-icons span, .nav-icons i { cursor: pointer; color: #333; font-size: 18px; }
        .cart-icon { position: relative; }
        #cart-count { position: absolute; top: -8px; right: -8px; background: #d4af37; color: white; font-size: 10px; padding: 2px 5px; border-radius: 50%; }

        .user-greeting { font-family: 'Lato', sans-serif; font-size: 14px; font-weight: bold; color: #d4af37; margin-right: 5px; }

        /* --- FOOTER SPECIFIC STYLES --- */
        .main-footer {
            background-color: #efede0;
            padding: 60px 20px 30px 20px;
            color: #333;
            font-family: 'Playfair Display', serif;
            border-top: 1px solid #e0ddd0;
            margin-top: 50px;
        }
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 40px;
        }
        .footer-col { flex: 1; min-width: 220px; }
        .footer-logo { width: 80px; margin-bottom: 20px; }
        .brand-info p { font-family: 'Lato', sans-serif; font-size: 14px; line-height: 1.6; margin-bottom: 20px; }
        .social-icons i { font-size: 20px; margin-right: 15px; cursor: pointer; color: #333; transition: 0.3s; }
        .footer-col h3 { font-size: 18px; margin-bottom: 20px; }
        .footer-col ul { list-style: none; padding: 0; }
        .footer-col ul li { margin-bottom: 10px; font-family: 'Lato', sans-serif; font-size: 14px; }
        .footer-col ul li a { text-decoration: none; color: #333; }
        .payment-icons i { font-size: 24px; background: white; padding: 5px 8px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .footer-bottom { text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid rgba(0,0,0,0.05); font-family: 'Lato', sans-serif; font-size: 12px; font-weight: 700; }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .footer-container { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php"><img src="logo.png" alt="F&S" style="width: 60px;"></a>
        
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="#">Men</a></li>
            <li><a href="#">Women</a></li>
            <li><a href="#">Kids</a></li>
            <li><a href="#">Accessories</a></li>
            <li><a href="#">Contact</a></li>
        </ul>

        <div class="nav-icons">
            <?php if(isset($_SESSION['user_name'])): ?>
                <span class="user-greeting">Hi, <?php echo $_SESSION['user_name']; ?></span>
                <a href="logout.php" style="font-size: 12px; color: #888;">(Logout)</a>
            <?php else: ?>
                <a href="auth.php" style="color: inherit; text-decoration: none;">
                    <span><i class="fas fa-user"></i></span>
                </a>
            <?php endif; ?>
            
            <span onclick="showSection('cart')" class="cart-icon">
                <i class="fas fa-shopping-bag"></i>
                <span id="cart-count">0</span>
            </span>
        </div>
    </nav>

    <main id="main-content">
        <div style="min-height: 60vh; padding: 100px 20px; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: center;">
            <h1 style="font-family: 'Playfair Display', serif; font-size: 50px;">Welcome to F&S Clothing</h1>
            <p style="font-family: 'Lato', sans-serif; letter-spacing: 2px;">Refining style for the modern individual.</p>
            <button style="margin-top: 30px; padding: 15px 40px; background: #333; color: white; border: none; cursor: pointer; text-transform: uppercase; font-weight: bold;">Shop Now</button>
        </div>
    </main>

    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-col brand-info">
                <img src="logo.png" alt="F&S" class="footer-logo">
                <p>Refining style for the modern individual since 2015.</p>
                <div class="social-icons">
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-facebook-f"></i>
                    <i class="fab fa-pinterest-p"></i>
                </div>
            </div>

            <div class="footer-col">
                <h3>Customer Care</h3>
                <ul>
                    <li><a href="track.html">• Track Order</a></li>
                    <li><a href="#">• Size Guide</a></li>
                    <li><a href="#">• Shipping & Returns</a></li>
                    <li><a href="#">• FAQ</a></li>
                </ul>
            </div>

            <div class="footer-col contact-info">
                <h3>Contact Us</h3>
                <p>support@fsclothing.com</p>
                <p>+94 71 431 5889</p>
                <p>Colombo, Sri Lanka</p>
            </div>

            <div class="footer-col payment-methods" style="display: flex; align-items: flex-end; justify-content: flex-end;">
                <div class="payment-icons">
                    <i class="fab fa-cc-visa" style="color: #1A1F71;"></i>
                    <i class="fab fa-cc-mastercard" style="color: #EB001B;"></i>
                    <i class="fab fa-cc-amex" style="color: #007bc1;"></i>
                    <i class="fas fa-credit-card" style="color: #00334e;"></i>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <span id="year"></span> F&S Clothing. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>
</html>