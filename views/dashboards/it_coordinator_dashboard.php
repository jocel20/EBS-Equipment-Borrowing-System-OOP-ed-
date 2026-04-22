<?php
session_start();

// Check if user is logged in as coordinator
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) { // Assuming role_id 2 is for 'IT Coordinator'
    header("Location: ../../views/auth/loginform.php");
    exit("Access denied.");
}

// Include necessary files
require_once '../../database/Database.php';
require_once '../../models/Request.php';

// Initialize Database and Request instances
$database = new Database();
$db = $database->connect();
$request = new Request($db);

// Fetch pending requests for the coordinator
$query = "SELECT br.request_id, br.file_name, br.file_path, s.status, br.request_date, 
                 CONCAT(u.first_name, ' ', u.middle_name, ' ', u.last_name) AS full_name 
          FROM borrow_request AS br
          LEFT JOIN users AS u ON br.user_id = u.user_id
          LEFT JOIN status AS s ON br.status_id = s.status_id
          WHERE br.coordinator_seen = 0
          ORDER BY br.request_date DESC";
$result = $db->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coordinator Dashboard</title>
    <link rel="icon" href="../../public/images/ustp_icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Styles for the dashboard */
        body { 
            background-color: #f8f9fa; 
            font-family: Arial, sans-serif; 
            padding: 20px; 
            color: #333;
        }
        .container { 
            max-width: 1200px; /* Increase width for larger displays */
            margin: 0 auto;
            padding: 20px;
        }

        @media (max-width: 992px) {
            .container {
                max-width: 95%; /* Adjust for medium screens */
            }
        }

        .card {
            width: 100%; /* Make the card stretch fully */
        }

        .table {
            width: 100%; /* Ensure the table occupies the full space */
        }
        .card-header {
            background-color: #003366;
            color: #FFD700;
        }
        .table thead {
            background-color: #003366;
            color: #FFD700;
        }
        .btn-success {
            background-color: #003366;
            border-color: #003366;
            color: #FFD700;
        }
        .btn-success:hover {
            background-color: #002850;
            border-color: #002850;
        }

        .actions-btn {
            padding: 6px 12px; /* Adjust padding */
            margin: 5px 2px;   /* Add margin for spacing between buttons */
            font-size: 14px;   /* Consistent font size */
        }

        /* Styles for modal image view */
        .modal-content img {
            width: 100%;
            max-width: 600px;
            transition: transform 0.25s ease;
        }

        /* Logout Button */
        .btn-logout {
            display: inline-block;
            background-color: #DC3545; /* Bootstrap red for logout */
            color: #fff;
            padding: 8px 16px;
            margin-bottom: 20px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Add shadow for 3D effect */
        }

        .btn-logout:hover {
            background-color: #C82333; /* Darker red on hover */
            color: #fff;
            transform: translateY(-3px); /* Lift effect */
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2); /* Enhanced shadow */
        }

        .btn-logout:active {
            background-color: #B21F2D; /* Slightly darker red */
            transform: translateY(1px); /* Slight depress effect */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Coordinator Dashboard</h1>
        <a href="../../helpers/logout.php" class="btn btn-logout">Logout</a>
        <div class="alert alert-info" role="alert">
            You have <strong><?php echo $result->num_rows; ?></strong> pending requests awaiting review.
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="text-center">Pending Borrow Requests</h2>
            </div>
            <div class="card-body">
                <?php if ($result->num_rows > 0) { ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Student Full Name</th>
                                <th>File Name</th>
                                <th>Status</th>
                                <th>Request Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['file_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td><?php echo date('F j, Y', strtotime($row['request_date'])); ?></td>
                                    <td>
                                        <!-- Mark as Seen Button -->
                                        <form action="../../controllers/mark_seen.php" method="post" style="display:inline;">
                                            <input type="hidden" name="request_id" value="<?php echo $row['request_id']; ?>">
                                            <input type="hidden" name="role" value="IT Coordinator">
                                            <button type="submit" name="action" value="mark_seen" class="btn btn-success">Mark as Seen</button>
                                        </form>
                                        <!-- View Letter Button -->
                                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#viewLetterModal" 
                                                data-filepath="<?php echo htmlspecialchars($row['file_path']); ?>">
                                            View Letter
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <div class="alert alert-warning text-center">
                        No pending requests at the moment.
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Modal for viewing letter -->
    <div class="modal fade" id="viewLetterModal" tabindex="-1" aria-labelledby="viewLetterLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewLetterLabel">View Letter</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="letterImage" src="" alt="Letter Image" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button onclick="zoomIn()" class="btn btn-secondary">Zoom In</button>
                    <button onclick="zoomOut()" class="btn btn-secondary">Zoom Out</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript to handle modal and zoom functionality
        var zoomLevel = 1;

        function zoomIn() {
            zoomLevel += 0.1;
            document.getElementById('letterImage').style.transform = 'scale(' + zoomLevel + ')';
        }

        function zoomOut() {
            zoomLevel = Math.max(1, zoomLevel - 0.1); // Prevent zooming out too far
            document.getElementById('letterImage').style.transform = 'scale(' + zoomLevel + ')';
        }

        // Load image into modal
        var viewLetterModal = document.getElementById('viewLetterModal');
        viewLetterModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var filePath = button.getAttribute('data-filepath');
            var letterImage = document.getElementById('letterImage');
            letterImage.src = '../../uploads/' + filePath; // Adjust path to file directory
            zoomLevel = 1;
            letterImage.style.transform = 'scale(1)';
        });
    </script>
</body>
</html>
<?php
$db->close();
?>