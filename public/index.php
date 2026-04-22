<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to the Quick Equip</title>
    <link rel="stylesheet" href="../public/css/style_index.css">
    <link rel="icon" href="../public/images/ustp_icon.png">
    <!-- Bootstrap CSS --> 
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> 
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="index.html">Quick Equip</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-primary text-white" href="../views/auth/loginform.php">Login</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="jumbotron text-center">
        <div class="container_fluid">
            <h1 class="display-4">Welcome to the Quick Equip</h1>
            <p class="lead">An efficient and easy way to borrow IT equipment and resources for students, faculty, and staff.</p>
            <a href="../views/auth/loginform.php" class="btn btn-light btn-lg">Get Started</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="container mt-5">
        <div class="row text-center features">
            <div class="col-md-4">
                <i class="fas fa-laptop fa-3x"></i>
                <h3 class="mt-3">Borrow IT Equipment</h3>
                <p>Request laptops, projectors, and other equipment through a streamlined process.</p>
            </div>
            <div class="col-md-4">
                <i class="fas fa-user-check fa-3x"></i>
                <h3 class="mt-3">Real-Time Approvals</h3>
                <p>Quickly get approval from IT coordinators and stay updated with real-time notifications.</p>
            </div>
            <div class="col-md-4">
                <i class="fas fa-file-alt fa-3x"></i>
                <h3 class="mt-3">Track Borrow History</h3>
                <p>Easily view your borrowing history, upcoming returns, and more.</p>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="container mt-5">
        <h2 class="text-center mb-4">How It Works</h2>
        <div class="row">
            <div class="col-md-6">
                <h4>For Students</h4>
                <p>Log in, upload your borrow request letter, and wait for approval. You’ll receive a notification once your request is approved and your equipment is ready for pick-up.</p>
            </div>
            <div class="col-md-6">
                <h4>For Faculty & Staff</h4>
                <p>Log in to review and approve student borrow requests. Once approved, notify the IT staff to prepare the requested items for pick-up.</p>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="bg-light py-5">
        <div class="container text-center">
            <h2>Ready to Borrow?</h2>
            <p>Sign in to request equipment or review borrowing history.</p>
            <a href="../views/auth/loginform.php" class="btn btn-primary btn-lg">Log In</a>
            <a href="../views/auth/signupform.php" class="btn btn-outline-primary btn-lg">Sign Up</a>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="container mt-5">
        <h2 class="text-center mb-4">What Our Users Say</h2>
        <div class="row">
            <div class="col-md-4">
                <blockquote class="blockquote">
                    <p>"The borrowing system is quick and easy. I was able to get the equipment I needed for my presentation without any hassle!"</p>
                    <footer class="blockquote-footer">Student, IT Department</footer>
                </blockquote>
            </div>
            <div class="col-md-4">
                <blockquote class="blockquote">
                    <p>"The system helps us track student requests and make sure everyone has what they need for their projects."</p>
                    <footer class="blockquote-footer">IT Coordinator</footer>
                </blockquote>
            </div>
            <div class="col-md-4">
                <blockquote class="blockquote">
                    <p>"It's so easy to keep track of borrowing history and stay on top of what needs to be returned."</p>
                    <footer class="blockquote-footer">Faculty Member</footer>
                </blockquote>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p>&copy; <?php echo date('Y'); ?> University of Science and Technology of Southern Philippines. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS and dependencies (jQuery and Popper.js) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>