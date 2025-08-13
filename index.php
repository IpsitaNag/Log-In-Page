<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Log-in_Page</title>
</head>
<body>

    <!-- sihn up -->
    <div class="container" id="signup" style="display: none;">
        <h1 class="heading">Register</h1>
        <form method="post" action="register.php">

            <div class="input_group">
                <i class="fa fa-user" aria-hidden="true"></i>
                <input type="text" name="fname" id="fname" placeholder="First Name">
            </div>
            <div class="input_group">
                <i class="fa fa-user" aria-hidden="true"></i>
                <input type="text" name="lname" id="lname" placeholder="Last Name">
            </div>
            <div class="input_group">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" id="email" placeholder="Email Id">
            </div>
            <div class="input_group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
            </div>
            <input type="submit" name="signup" class="btn" value="Sign Up">

        </form>

        <p class="or">-----or-----</p>
        <div class="icon">
            <i class="fa-brands fa-google"></i>
            <i class="fa-brands fa-facebook"></i>
        </div>
        <div class="links">
            <p>Already have an account?</p>
            <button id="signInButton">Sign In</button>
        </div>
    </div>

   
    <!-- sign in -->
    <div class="container" id="signIn">
        <h1 class="heading">Sign In</h1>
        <form method="post" action="register.php">

            <div class="input_group">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" id="email" placeholder="Email Id">
            </div>
            <div class="input_group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
            </div>
            <div class="recover">
                <a href="#">Recover Password</a>
            </div>

            <input type="submit" name="signin" class="btn" value="Sign In">

        </form>

        <p class="or">-----or-----</p>
        <div class="icon">
            <i class="fa-brands fa-google"></i>
            <i class="fa-brands fa-facebook"></i>
        </div>
        <div class="links">
            <p>Don't have account yet?</p>
            <button id="signUpButton">Sign Up</button>
        </div>
    </div>
</body>



<script src="script.js"></script>
</html>