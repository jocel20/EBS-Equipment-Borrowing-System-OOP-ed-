<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USTP Log-In</title>
    <link rel="stylesheet" href="../../public/css/design_login.css">
    <link rel="icon" href="../../public/images/ustp_icon.png">
    <!-- SweetAlert (Keep only if you're using it) -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>
<div>
    <section class="loginbox">
        <div class="container">
            <div id="error_message_container">
            <?php 
            session_start(); 
            include '../../helpers/popup_message.php';
            ?> 
            </div>

            <div>
                <img src="../../public/images/bg.png" alt="Background" class="img">
            </div>

            <div class="header">    
                <h3>Welcome</h3>
                <p>Sign in by entering your ID below</p>
            </div>

            <form action="../../config/process_login.php" method="POST">
                <div class="form-group-user">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none" class="icon-svg">
                            <path d="M6.57757 15.4816C5.1628 16.324 1.45336 18.0441 3.71266 20.1966C4.81631 21.248 6.04549 22 7.59087 22H16.4091C17.9545 22 19.1837 21.248 20.2873 20.1966C22.5466 18.0441 18.8372 16.324 17.4224 15.4816C14.1048 13.5061 9.89519 13.5061 6.57757 15.4816Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M16.5 6.5C16.5 8.98528 14.4853 11 12 11C9.51472 11 7.5 8.98528 7.5 6.5C7.5 4.01472 9.51472 2 12 2C14.4853 2 16.5 4.01472 16.5 6.5Z" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                    </div>
                    <input type="text" class="form-control" name="id_number" autocomplete="off" placeholder="ID Number" required>
                </div>

                <div class="form-group-password">
                    <div class="icon2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none" class="icon-svg2">
                            <path d="M17 11H7C5.9 11 5 11.9 5 13V19C5 20.1 5.9 21 7 21H17C18.1 21 19 20.1 19 19V13C19 11.9 18.1 11 17 11Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 17C12.8284 17 13.5 16.3284 13.5 15.5C13.5 14.6716 12.8284 14 12 14C11.1716 14 10.5 14.6716 10.5 15.5C10.5 16.3284 11.1716 17 12 17Z" fill="currentColor"/>
                            <path d="M15 11V7C15 5.34315 13.6569 4 12 4C10.3431 4 9 5.34315 9 7V11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                </div>

                <div class="form-group-login">
                    <input type="submit" class="login-btn" name="login" value="Log In">  
                </div>
            </form>

            <div class="sign_in">
                <p>Don't have an account?</p>
                <a href="signupform.php">Sign Up</a>
            </div>
        </div>
    </section>
</div>
</body>
</html>