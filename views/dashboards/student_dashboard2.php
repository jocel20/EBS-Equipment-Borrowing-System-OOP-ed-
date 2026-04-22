<?php
// Start session
session_start();

// Redirect to login page if user is not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../views/auth/loginform.php");
    exit();
}

// Include database connection
include '../../database/Database.php';

// Instantiate the Database class
$db = new Database();
$conn = $db->connect(); // Assuming getConnection() returns the connection object

// Get logged-in user's information
$student_id = $_SESSION['user_id'];
$sql = "SELECT first_name, middle_name, last_name FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if query was executed successfully
if (!$result) {
    die("Query failed: " . $stmt->error);
}

// Get user's full name
$user = $result->fetch_assoc();
$full_name = $user['first_name'] . " " . $user['middle_name'] . " " . $user['last_name'];

// Fetch borrowing history
$sql = "SELECT 
            br.file_name, 
            s.status, 
            br.coordinator_seen, 
            br.director_seen, 
            br.request_date 
        FROM borrow_request AS br
        LEFT JOIN status AS s ON br.status_id = s.status_id
        WHERE br.user_id = ?
        ORDER BY br.request_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="icon" href="../../public/images/ustp_icon.png">
   <!-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="../../public/css/from_bootstrap.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        function previewImage(event) {
            const fileInput = event.target;
            const file = fileInput.files[0];
            const preview = document.getElementById('imagePreview');
            const errorMsg = document.getElementById('errorMsg');
            
            if (file) {
                if (file.type === 'image/jpeg' || file.type === 'image/png' || file.type === 'application/pdf') {
                    const fileReader = new FileReader();
                    fileReader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                        errorMsg.style.display = 'none';
                    };
                    fileReader.readAsDataURL(file);
                } else {
                    preview.src = '';
                    preview.style.display = 'none';
                    errorMsg.textContent = 'Please upload a valid file (JPEG, PNG, or PDF).';
                    errorMsg.style.display = 'block';
                }
            } else {
                preview.src = '';
                preview.style.display = 'none';
                errorMsg.style.display = 'none';
            }
        }
    </script>
    <style>
        /* Custom Theme Colors */
        :root {
            --royal-blue: #4169E1;
            --lightning-yellow: #FFD700;
            --light-grey: #f8f9fa;
        }

        /* Navbar Styling */
        .navbar {
            background-color: rgb(37, 52, 95);
        }
        .navbar-brand, .nav-link {
            color: var(--lightning-yellow) !important;
        }
        .nav-link:hover {
            color: var(--light-grey) !important;
        }

        /* Dashboard Sections */
        .dashboard-header {
            background-color: rgb(37, 52, 95);
            color: var(--lightning-yellow);
            padding: 20px;
        }

        .container {
            background-image: linear-gradient(to bottom, white,rgb(37, 52, 95) 60%);
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: auto;
            max-width: 100%;
            padding: 20px;
        }

        .dashboard-section {
            margin-top: 30px;
            padding: 20px;
            opacity: 0.8;
            border-radius: 10px;
            box-shadow: 0px 20px 50px 0px rgba(0, 0, 0, 0.2);
            background-color: rgb(37, 52, 95);
            color:#FFD700;
        }

        .btn-primary {
            background-color: var(--royal-blue);
            border-color: var(--royal-blue);
            margin-bottom: 10px;
            font-size: 20px;
            font-weight: 700;
        }
        .btn-primary:hover {
            background-color: var(--lightning-yellow);
            border-color: var(--lightning-yellow);
            color: var(--royal-blue);
        }

        h2{
            color: black;
        }
        
        tr {
            color: #FFD700;
        }

        .dashboard-section h2{
            color: #FFD700;
        }

        .borrowbox {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 3px;
            background-color: #f6c84c;
            box-shadow: 0px 30px 50px 0px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            margin: 50px auto;
            width: 60%;
            max-width: 800px;
            margin-top: 10px;
        }

        .borrowform {
            text-align: center;
            width: 100%;
        }

        .borrowform label {
            font-size: 20px;
            margin-bottom: 10px;
            display: block;
            font-weight: 700;
        }

        .borrowform .file-input {
        display: none;
        }

        .custom-file-upload{
            display: inline-block;
            cursor: pointer;
            background-color:  #35424a;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 16px;
            transition: background-color 0.3s ease;
            text-align: center;
            margin: 20px auto;
            width: 100%;
            max-width: 600px;
            font-weight: 600;
            border: none;
            outline: none;
        }

        .upload-icon {
            margin-right: 8px;
        }

        .custom-file-upload:hover {
            background-color: #3745c3;
        }
        .nav-link {
            padding: 5px 10px;
            background-color: var(--lightning-yellow);
            color: rgb(37, 52, 95) !important;
            font-weight: 600;
            border-radius: 10px;
            margin-right: 6px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .nav-link:hover {
            background-color: rgb(37, 52, 95);
            color: var(--lightning-yellow) !important;
            text-decoration: none;
        }
    </style>    
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="#">Student Dashboard</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../../public/about2.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../helpers/logout.php" onclick="return confirmLogout();">Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <header class="dashboard-header text-center">
        <h1>Welcome, <?php echo htmlspecialchars($full_name); ?></h1>
        <p class="lead">Track your borrowing requests here.</p>
    </header>

    <div class="container">
        <h2 class="text-center">Submit New Borrow Request</h2>
        <div class="borrowbox">
            <div id="error_message_container">
                <?php include('../../helpers/popup_message.php'); ?>
            </div>
            
            <form action="../../controllers/upload_process.php" method="POST" enctype="multipart/form-data" class="borrowform">
                <label for="borrow_letter" class="custom-file-upload">
                    <i class="upload-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" color="#ffffff" fill="none">
                            <path d="M13 3.00231C12.5299 3 12.0307 3 11.5 3C7.02166 3 4.78249 3 3.39124 4.39124C2 5.78249 2 8.02166 2 12.5C2 16.9783 2 19.2175 3.39124 20.6088C4.78249 22 7.02166 22 11.5 22C15.9783 22 18.2175 22 19.6088 20.6088C20.9472 19.2703 20.998 17.147 20.9999 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M2 14.1354C2.61902 14.0455 3.24484 14.0011 3.87171 14.0027C6.52365 13.9466 9.11064 14.7729 11.1711 16.3342C13.082 17.7821 14.4247 19.7749 15 22" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                            <path d="M21 16.8962C19.8246 16.3009 18.6088 15.9988 17.3862 16.0001C15.5345 15.9928 13.7015 16.6733 12 18" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                            <path d="M17 4.5C17.4915 3.9943 18.7998 2 19.5 2M22 4.5C21.5085 3.9943 20.2002 2 19.5 2M19.5 2V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </i><br> Upload Borrow Letter
                </label><br>
                <input type="file" name="borrow_letter" id="borrow_letter" class="file-input" onchange="previewImage(event)">
                <p>Only JPEG, PNG, or PDF files are allowed.</p>
                <img id="imagePreview" src="" alt="Image Preview" style="display: block; margin: 20px auto; max-width: 100%; height: auto; display: none;" /><br>
                <p id="errorMsg" style="color: red; display: none;"></p>
                <div class="submit-btn">
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </div>
            </form>
        </div>

        <div class="dashboard-section">
            <h2 class="text-center">Your Borrowing History</h2>
            <?php if ($result->num_rows > 0): ?>
                <table class="table table-striped mt-4">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Status</th>
                            <th>Coordinator Approval</th>
                            <th>Director Approval</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['file_name']); ?></td>
                                <td><?php echo ucfirst(htmlspecialchars($row['status'])); ?></td>
                                <td><?php echo $row['coordinator_seen'] ? 'Approved' : 'Pending'; ?></td>
                                <td><?php echo $row['director_seen'] ? 'Approved' : 'Pending'; ?></td>
                                <td><?php echo date('F j, Y', strtotime($row['request_date'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center">No borrowing requests found.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer class="text-center mt-5">
        <p>&copy; <?php echo date('Y'); ?> University of Science and Technology of Southern Philippines. All rights reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>