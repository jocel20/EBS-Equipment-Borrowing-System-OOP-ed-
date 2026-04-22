<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="text-center mb-4">Contact Us</h2>
            <form id="contactForm" onsubmit="return validateForm()">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Your Name">
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email">
                </div>

                <div class="form-group">
                    <label for="subject">Subject:</label>
                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject">
                </div>

                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea class="form-control" id="message" name="message" rows="4" placeholder="Write your message here..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Send Message</button><br><br>
                <a href="index.php"><input type="button" class="btn btn-primary btn-block" value="Back"></a>
                <p class="text-danger mt-3" id="errorMessage" style="display: none;">Please fill in all fields and enter a valid email.</p>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    function validateForm() {
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const subject = document.getElementById('subject').value.trim();
        const message = document.getElementById('message').value.trim();
        const errorMessage = document.getElementById('errorMessage');
        
        // Regular expression for basic email validation
        const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
        
        // Check if fields are filled and email is valid
        if (name === "" || email === "" || subject === "" || message === "") {
            errorMessage.style.display = "block";
            return false;
        }
        
        if (!email.match(emailPattern)) {
            errorMessage.style.display = "block";
            return false;
        }

        errorMessage.style.display = "none";
        alert("Message sent successfully!");
        return true;
    }
</script>

</body>
</html>