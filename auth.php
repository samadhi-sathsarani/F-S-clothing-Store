<?php
// Start a session to track if the user is logged in
session_start();

// --- DATABASE CONNECTION ---
$host = "localhost";
$user = "root"; 
$pass = "";     
$db   = "fs_clothing";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// --- PHP LOGIC FOR SIGN UP ---
if(isset($_POST['signup'])) {
    // Sanitizing inputs for security
    $name = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES ('$name', '$email', '$pass')";
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Account created! Now Sign In.');</script>";
    } else {
        echo "<script>alert('Error creating account.');</script>";
    }
}

// --- PHP LOGIC FOR SIGN IN ---
if(isset($_POST['signin'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($pass, $user['password'])) {
        // Store user data in session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['username'];
        
        // Go to home page (index.php) on success
        header("Location: index.php");
        exit(); 
    } else {
        echo "<script>alert('Wrong email or password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F&S | Sign In & Sign Up</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Lato&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #efede0; /* Matches the cream footer */
            font-family: 'Lato', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }
        .container { 
            background: white; 
            padding: 40px; 
            border-radius: 10px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
            width: 350px; 
            text-align: center; 
        }
        h2 { font-family: 'Playfair Display', serif; color: #333; margin-bottom: 20px; }
        input { 
            width: 100%; 
            padding: 12px; 
            margin: 10px 0; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            box-sizing: border-box; 
        }
        .btn { 
            background: #d4af37; /* Gold theme from your request */
            color: white; 
            border: none; 
            width: 100%; 
            padding: 12px; 
            cursor: pointer; 
            font-weight: bold; 
            border-radius: 5px; 
            transition: 0.3s;
        }
        .btn:hover { background: #b8962d; }
        .toggle-link { 
            margin-top: 15px; 
            display: block; 
            color: #555; 
            cursor: pointer; 
            text-decoration: underline; 
            font-size: 14px; 
        }
        #signup-form { display: none; }
    </style>
</head>
<body>

    <div class="container">
        <div id="signin-form">
            <h2>Sign In</h2>
            <form method="POST" action="">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="signin" class="btn">Login</button>
            </form>
            <span class="toggle-link" onclick="toggleForm('signup')">New here? Create Account</span>
        </div>

        <div id="signup-form">
            <h2>Sign Up</h2>
            <form method="POST" action="">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="signup" class="btn">Register</button>
            </form>
            <span class="toggle-link" onclick="toggleForm('signin')">Already have an account? Sign In</span>
        </div>
        
        <br>
        <a href="index.php" style="font-size: 12px; color: #888; text-decoration: none;">← Back to Store</a>
    </div>

    <script>
        function toggleForm(type) {
            const signIn = document.getElementById('signin-form');
            const signUp = document.getElementById('signup-form');
            if(type === 'signup') {
                signIn.style.display = 'none';
                signUp.style.display = 'block';
            } else {
                signIn.style.display = 'block';
                signUp.style.display = 'none';
            }
        }
    </script>

</body>
</html>