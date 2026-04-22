<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USTP Sign-In</title>
    <link rel="stylesheet" href="../../public/css/design_signup.css">
    <link rel="icon" href="../../public/images/ustp_icon.png">
</head>
<body>
    <div class="signinbox">
        <div class="container_2">
            <div class="signupform">
            <div id="error_message_container">
            <?php 
            session_start(); 
            include '../../helpers/popup_message.php';
            ?> 
            </div>
                <form action="../../config/process_signup.php" class="signupform" method="POST">
                    <div class="form-group-user">
                        <label for="id_number">ID Number:</label>
                        <input type="text" class="form-control" id="id_number" name="id_number" autocomplete="off">
                    </div>
                    <div class="form-group-user">
                        <label for="first_name">First Name:</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" autocomplete="off">
                    </div>
                    <div class="form-group-user">
                        <label for="middle_name">Middle Name(Optional):</label>
                        <input type="text" class="form-control" id="middle_name" name="middle_name" autocomplete="off">
                    </div>
                    <div class="form-group-user">
                        <label for="last_name">Last Name:</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" autocomplete="off">
                    </div>
                    <div class="form-group-user">
                        <label for="year_level">Year Level:</label>
                        <select type="number" class="form-control" id="year_level" name="year_level">
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                        </select>
                    </div>
                    <div class="form-group-user">
                        <label for="course">Course:</label>
                        <select type="number" class="form-control" id="course" name="course" required>
                            <option value="BSIT">BSIT (Bachelor of Science in Information Technology)</option>
                            <option value="BSMB">BSMB (Bachelor of Science in Marine Biology)</option>
                            <option value="BSEd">BSEd (Bachelor of Science in Education)</option>
                        </select>
                    </div>
                    <div class="form-group-user">
                        <label for="password">Password:</label>
                        <input type="password" class="form-control" id="password" name="password" >
                    </div>
                    <input class="sign_in_btn" type="submit" name="signup" value="Sign Up">
                </form>
            </div>

            <div class="log_in">
                <p>Already have an account? <a href="loginform.php">Log in</a></p>
            </div>
        </div>
    </div>
</body>
</html>