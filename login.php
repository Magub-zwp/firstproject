<?php
session_start();
// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/stylelogin.css">
    <link rel="stylesheet" href="css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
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
                <div id="loginError" class="error" style="display:none;color:red;margin-bottom:10px;"></div>
                <form id="loginForm">
                    <div class="field-wrapper">
                        <input type="text" name="username" id="loginUsername" placeholder="Username" required>
                        <label>Username</label>
                    </div>
                    <div class="field-wrapper" style="position: relative;">
                        <input type="password" name="password" id="loginPassword" placeholder="Password" required>
                        <label>Password</label>
                        <i class="bi bi-eye-slash toggle-password" style="position: absolute; right: 10px; top: 10px; cursor: pointer; color: #c4c3ca;" onclick="togglePassword('loginPassword', this)"></i>
                    </div>
                    <div class="field-wrapper">
                        <input type="submit" value="SIGN IN">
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
                <div id="signupMsg" style="display:none;margin-bottom:10px;"></div>
                <form id="signupForm">
                    <div class="field-wrapper">
                        <input type="text" name="full_name" placeholder="Full Name">
                        <label>Full Name</label>
                    </div>
                    <div class="field-wrapper">
                        <input type="text" name="username" placeholder="Username" required>
                        <label>Username</label>
                    </div>
                    <div class="field-wrapper" style="position: relative;">
                        <input type="password" name="password" id="signupPassword" placeholder="Password" required>
                        <label>Password</label>
                        <i class="bi bi-eye-slash toggle-password" style="position: absolute; right: 10px; top: 10px; cursor: pointer; color: #c4c3ca;" onclick="togglePassword('signupPassword', this)"></i>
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

        <!-- Forgot Password Face -->
        <div class="face face-back">
          <div class="content">
            <h2>Reset Password</h2>
            <p style="font-size:.9em;opacity:.8">Contact your administrator to reset your password.</p>
            <form onsubmit="event.preventDefault()">
              <div class="field-wrapper">
                <input type="email" placeholder="Your Email">
                <label>Email</label>
              </div>
              <div class="field-wrapper">
                <input type="submit" value="SEND RESET LINK">
              </div>
            </form>
            <span class="singin" onclick="showLogin()">Back to Login</span>
          </div>
        </div>

        <!-- Contact Us Face -->
        <div class="face face-left">
            <div class="content">
                <h2>Contact Us</h2>
                <form onsubmit="event.preventDefault()">
                    <div class="field-wrapper">
                        <input type="text" placeholder="Your Name">
                        <label>Name</label>
                    </div>
                    <div class="field-wrapper">
                        <input type="email" placeholder="Your email">
                        <label>Email</label>
                    </div>
                    <div class="field-wrapper">
                        <textarea placeholder="Message" style="background:transparent;border:none;border-bottom:1px solid #fff;color:#fff;width:100%;outline:none;padding:5px 0;resize:none;"></textarea>
                    </div>
                    <div class="field-wrapper">
                        <input type="submit" value="SEND">
                    </div>
                </form>
                <span class="singin" onclick="showLogin()">Back to Login</span>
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
    window.showLogin          = () => showPage("rotateY(0deg)");
    window.showSignup         = () => showPage("rotateY(-90deg)");
    window.showForgotPassword = () => showPage("rotateY(180deg)");
    window.showContactUs      = () => showPage("rotateY(90deg)");

    window.togglePassword = function(inputId, iconElement) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            iconElement.classList.remove("bi-eye-slash");
            iconElement.classList.add("bi-eye");
        } else {
            input.type = "password";
            iconElement.classList.remove("bi-eye");
            iconElement.classList.add("bi-eye-slash");
        }
    };

    // ===== Login Form =====
    document.getElementById("loginForm").addEventListener("submit", async function(event) {
        event.preventDefault();
        const errBox = document.getElementById("loginError");
        errBox.style.display = "none";

        const formData = new FormData(this);
        try {
            const response = await fetch("login_api.php", { method: "POST", body: formData });
            const result   = await response.json();
            if (result.status === "success") {
                window.location.href = result.redirect || "dashboard.php";
            } else {
                errBox.textContent    = result.message;
                errBox.style.display  = "block";
            }
        } catch(e) {
            errBox.textContent   = "Connection error. Please try again.";
            errBox.style.display = "block";
        }
    });

    // ===== Signup Form =====
    document.getElementById("signupForm").addEventListener("submit", async function(event) {
        event.preventDefault();
        const msgBox = document.getElementById("signupMsg");
        const formData = new FormData(this);
        try {
            const response = await fetch("regis_api.php", { method: "POST", body: formData });
            const result   = await response.json();
            msgBox.style.display = "block";
            if (result.status === "success") {
                msgBox.style.color = "lightgreen";
                msgBox.textContent = result.message;
                this.reset();
                setTimeout(() => showLogin(), 1500);
            } else {
                msgBox.style.color = "red";
                msgBox.textContent = result.message;
            }
        } catch(e) {
            msgBox.style.color   = "red";
            msgBox.textContent   = "Connection error. Please try again.";
            msgBox.style.display = "block";
        }
    });
});
</script>
</body>
</html>
