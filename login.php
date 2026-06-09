
<?php
require_once 'class/User.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $user = new User();
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($user->login($username, $password)) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/stylelogin.css">
    <link rel="stylesheet" href="css/main.css">
    <title>Login / Sign Up</title>
</head>
<body>
<a href="index.php" class="logo">
    <img src="logomg.jpg" alt="">
</a>

<input class="menu-icon" type="checkbox" id="menu-icon" name="menu-icon"/>
<label for="menu-icon"></label>
<nav class="navside">         
    <ul class="pt-5">
        <li><a href="index.php">Home</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>
<ul class="nav">
  <li onclick="showLogin()">Login</li>
  <li onclick="showSignup()">Sign up</li>
  <li onclick="showForgotPassword()">Forgot password</li>
  <li onclick="showContactUs()">Contact us</li>
</ul>
<div class="wrapper">
    <div class="rec-prism">
        <!-- Login Form -->
        <div class="face face-front">
            <div class="content">
            <div class="login">
                <h2>Sign in</h2>
                <?php if (isset($error)) { echo "<p class='error'>" . $error . "</p>"; } ?>
                <form action="login_api.php" id="loginForm" method="POST">
                    <div class="field-wrapper">
                        <input type="text" name="username" placeholder="Username" required>
                        <label>Username</label>
                    </div>
                    <div class="field-wrapper">
                        <input type="password" name="password" placeholder="Password" required>
                        <label>Password</label>
                    </div>
                    <div class="field-wrapper">
                        <input type="submit" name="login" value="SIGN IN">
                    </div>
                    <span class="psw" onclick="showForgotPassword()">Forgot Password?</span>
                    <span class="signup" onclick="showSignup()">Not a user? Sign up</span>
                </form>
            </div>
            </div>
        </div>

        <!-- Signup Form -->
        <div class="face face-right">
            <div class="content">
                <h2>Sign Up</h2>
                <form id="signupForm">
                    <div class="field-wrapper">
                        <input type="text" name="username" placeholder="Username" required>
                        <label>Username</label>
                    </div>
                    <div class="field-wrapper">
                        <input type="password" name="password" placeholder="Password" required>
                        <label>Password</label>
                    </div>
                    <div class="field-wrapper">
                        <input type="email" name="email" placeholder="Email" required>
                        <label>Email</label>
                    </div>
                    <div class="field-wrapper">
                        <input type="submit" value="SIGN UP">
                    </div>
                    <span class="singin" onclick="showLogin()">Already a user? Sign in</span>
                </form>
            </div>
        </div>
        <div class="face face-back"><!--forgot-->
        <div class="content"> 
        <div class="login">
          <h2>Forgot your password?</h2>
          <small>Enter your email so we can send you a reset link</small>
          <form onsubmit="event.preventDefault()">
            <div class="field-wrapper">
              <input type="text" name="email" placeholder="email">
              <label>e-mail</label>
            </div>
            <div class="field-wrapper">
              <input type="submit" onclick="showThankYou()">
            </div>
          </form>
        </div>
        </div>
      </div>
      <div class="face face-left"><!--contact support-->
          <div class="content">
            <div class="login">
             <h2>Contact Support</h2>
                 <small>If you are facing any issues, reach out to us below:</small>
             <form onsubmit="event.preventDefault()">
                 <div class="field-wrapper">
                 <input type="text" name="name" placeholder="Your Name">
                <label>Name</label>
              </div>
              <div class="field-wrapper">
                 <input type="text" name="email" placeholder="Your Email">
                <label>Email</label>
              </div>
              <div class="field-wrapper">
                <textarea name="message" placeholder="Describe your issue"></textarea>
                <label>Message</label>
              </div>
              <div class="field-wrapper">
              <input type="submit"  value="Contact" id="btup">
            </div>
                 </form>
            </div>
          </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const prism = document.querySelector(".rec-prism");
    function showPage(transformValue) {
        prism.style.transform = `translateZ(-175px) ${transformValue}`;
    }
    window.showSignup = function() {
        showPage("rotateY(-90deg)");
    }
    window.showForgotPassword = function() {
        showPage("rotateY(180deg)");
    }
    window.showContactUs = function() {
        showPage("rotateY(-90deg)");
    }
    
    window.showLogin = function() {
        showPage("rotateY( 0deg)");
    }
    
    document.getElementById("signupForm").addEventListener("submit", async function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        const response = await fetch("regis_api.php", {
            method: "POST",
            body: formData
        });
        const result = await response.json();
        if (result.status === "success") {
            alert(result.message);
            showPage("rotateY(0deg)"); 
        } else {
            alert(result.message);
        }
    });
document.addEventListener("DOMContentLoaded", function() {
    document.querySelector("form[action='login.php']").addEventListener("submit", async function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        const response = await fetch("login_api.php", {
            method: "POST",
            body: formData
        });
        const result = await response.json();
        if (result.status === "success") {
            window.location.href = "dashboard.php"; // เปลี่ยนเส้นทางเมื่อเข้าสู่ระบบสำเร็จ
        } else {
            alert(result.message);
        }
    });
});
});
</script>

</body>
</html>
