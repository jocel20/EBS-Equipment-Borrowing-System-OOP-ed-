<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Our Borrowing System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS (Optional for further styling) 
    <link rel="stylesheet" href="../public/css/style_about.css"> -->
    <link rel="icon" href="../public/images/ustp_icon.png">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="index.html">Borrowing System</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="about2.php">About <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../views/dashboards/student_dashboard2.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact2.php">Contact</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- About Section -->
    <section class="container mt-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="text-center">About Our Borrowing System</h1>
                <p class="lead text-center">
                    Our Borrowing System is designed to make borrowing IT equipment and resources seamless for students, faculty, and staff.
                </p>
                <hr>

                <h2>Our Purpose</h2>
                <p>
                    This system was developed to assist the [IT Department] in managing and tracking equipment loans more efficiently. It helps students request items and the coordinators manage approvals and inventory in real time.
                </p>

                <h2>How It Works</h2>
                <ul>
                    <li><strong>Students:</strong> Submit borrowing requests by uploading a borrow letter. Requests are reviewed by the IT coordinator and director.</li>
                    <li><strong>IT Administrators:</strong> Review requests and approve them online. Once approved, the IT staff prepares the equipment.</li>
                </ul>

                <h2>Key Features</h2>
                <div class="card">
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item"><i class="fas fa-file-upload"></i> Easy Borrow Request Submission</li>
                            <li class="list-group-item"><i class="fas fa-check-circle"></i> Real-Time Approval Process</li>
                            <li class="list-group-item"><i class="fas fa-history"></i> Track Borrowing History</li>
                        </ul>
                    </div>
                </div>

                <h2>Meet the Team</h2>
                <div class="row">
                    <div class="col-md-4 text-center">
                        <i class="fas fa-user-tie fa-3x"></i>
                        <h5 class="mt-2">Warner Amin</h5>
                        <p>IT Coordinator</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-user-tie fa-3x"></i>
                        <h5 class="mt-2">Leni Añesco</h5>
                        <p>IT Director</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-user-cog fa-3x"></i>
                        <h5 class="mt-2">Ernesto De Los Reyes</h5>
                        <p>IT Staff</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-light py-4 mt-5">
        <div class="container text-center">
            <p>&copy; <?php echo date('Y'); ?> [Your College/University Name]. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS and dependencies (jQuery and Popper.js) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Simple button interaction to show a message
        document.getElementById('contactBtn').addEventListener('click', function() {
            alert('Thank you for showing interest. Please visit our contact page for more details.');
        });
    </script>

</body>
</html>