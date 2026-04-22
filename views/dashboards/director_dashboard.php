<?php
session_start();

// Check if user is logged in as Director
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) { 
    header("Location: ../../views/auth/loginform.php");
    exit("Access denied.");
}

// Include database connection
require_once '../../database/Database.php';
require_once '../../controllers/DirectorController.php';
require_once '../../helpers/popup_message.php';

// Database initialization
$database = new Database();
$db = $database->connect();
$directorController = new DirectorController($db);

// Fetch pending requests
$pendingRequests = $directorController->getPendingRequests();

if (isset($_POST['request_id']) && isset($_POST['note_text'])) {
    $result = $directorController->markRequestAsSeen($_POST['request_id'], $_POST['note_text']);
    $_SESSION['status'] = $result['message'];
    $_SESSION['status_code'] = $result['success'] ? "success" : "error";

    header("Location: ../views/dashboards/director_dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Director Dashboard</title>
    <link rel="icon" href="../../public/images/ustp_icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* General Styles */
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            color: #333;
        }

        /* style for this buttons: <button onclick="zoomIn()" class="btn btn-secondary mb-2 w-100">Zoom In</button> <button onclick="zoomOut()" class="btn btn-secondary mb-2 w-100">Zoom Out</button> */
        .btn-secondary {
            background-color: #003366;
            color: #FFD700;
            border-color: #003366;
            visibility: visible;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Card and Table Styles */
        .card-header {
            background-color: #003366;
            color: #FFD700;
        }

        .table thead {
            background-color: #003366;
            color: #FFD700;
            text-align: center; /* Center table headers */
        }

        .btn-success, .btn-info {
            color: #fff;
            font-weight: bold;
        }

        .btn-success:hover, .btn-info:hover {
            background-color: #002850;
            color: #FFD700;
        }

        .btn-logout {
            background-color: #DC3545;
            color: #fff;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-logout:hover {
            background-color: #C82333;
            transform: translateY(-3px);
        }

        /* Modal Styles */
        .modal-body img {
            width: 90%;
            max-height: 90vh;
            transition: transform 0.25s ease;
        }

        /* Custom Tooltip Styles */
        .tooltip-container {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .tooltip-text {
            visibility: hidden;
            background-color: #FFD700; /* School theme color */
            color: #003366; /* Text color */
            text-align: center;
            padding: 8px 12px;
            border-radius: 5px;
            position: absolute;
            z-index: 1;
            left: 110%; /* Position slightly to the right */
            top: 50%; /* Vertically center */
            transform: translateY(-50%); /* Adjust for centering */
            opacity: 0;
            transition: opacity 0.3s ease, transform 0.3s ease;
            font-size: 0.9rem;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
            width: 200px; /* Tooltip width */
        }

        /* Adjust alignment for textarea */
        .tooltip-container.textarea-container .tooltip-text {
            top: 30%; /* Slightly lower to align with the top of the textarea */
        }

        /* Adjust alignment for buttons */
        .tooltip-container.button-container .tooltip-text {
            top: 50%; /* Center for buttons */
            transform: translateY(-50%);
        }

        /* Show the tooltip when hovering over the parent */
        .tooltip-container:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
            transform: translateY(-50%) translateX(5px); /* Smooth animation */
        }

        /* Make the tooltip container for the textarea wider */
        .tooltip-container.textarea-container {
            width: 300px;
        }

        /* Align Actions Column Content */
        .table td, .table th {
            text-align: center;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Director Dashboard</h1>
        <a href="../../helpers/logout.php" class="btn btn-logout mb-3">Logout</a>
        <div class="alert alert-info">
            You have <strong><?php echo count($pendingRequests); ?></strong> pending requests awaiting review.
        </div>

        <div class="card">
            <div class="card-header text-center">
                <h2>Pending Borrow Requests</h2>
            </div>
            <div class="card-body">
                <?php if (!empty($pendingRequests)) { ?>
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
                            <?php foreach ($pendingRequests as $request) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($request['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($request['file_name']); ?></td>
                                    <td><?php echo htmlspecialchars($request['status']); ?></td>
                                    <td><?php echo date('F j, Y', strtotime($request['request_date'])); ?></td>
                                    <td>
                                        <div class="tooltip-container">
                                            <button type="button" class="btn btn-info actions-btn" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#viewLetterModal" 
                                                    data-filepath="../../uploads/<?php echo htmlspecialchars($request['file_path']); ?>"
                                                    data-request-id="<?php echo $request['request_id']; ?>">
                                                View Letter
                                            </button>
                                            <span class="tooltip-text">Click to view and review the request letter.</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <div class="alert alert-warning text-center">No pending requests at the moment.</div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Modal for Viewing Letter -->
    <div class="modal fade" id="viewLetterModal" tabindex="-1" aria-labelledby="viewLetterLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-body d-flex">
                    <div class="me-3">
                        <button onclick="zoomIn()" class="btn btn-secondary mb-2 w-100">Zoom In</button>
                        <button onclick="zoomOut()" class="btn btn-secondary mb-2 w-100">Zoom Out</button>
                    </div>
                    <div class="flex-grow-1 text-center">
                        <img id="letterImage" src="" alt="Letter Image" class="img-fluid">
                    </div>
                    <form action="../../controllers/mark_seen_director.php" method="post" style="display:inline;">
                        <div class="ms-3">
                            <input type="hidden" name="request_id" value="<?php echo htmlspecialchars($request['request_id']); ?>">
                            <!-- Tooltip for Textarea -->
                            <div class="ms-3 position-relative">
                                <!-- Textarea with Tooltip -->
                                <div class="tooltip-container textarea-container">
                                    <textarea 
                                        id="directorNote" 
                                        rows="4" 
                                        name="note_text" 
                                        class="form-control mb-2" 
                                        placeholder="Please provide a note for the request..."
                                    ></textarea>
                                    <span class="tooltip-text">Provide a note explaining your decision or feedback.</span>
                                </div>

                                <div></div>
                                
                                <!-- Mark as Seen Button with Tooltip -->
                                <div class="tooltip-container button-container mt-2">
                                    <button 
                                        id="markAsSeenBtn" 
                                        type="submit" 
                                        name="action" 
                                        value="mark_seen_director" 
                                        class="btn btn-success w-100"
                                    >
                                        Mark as Seen
                                    </button>
                                    <span class="tooltip-text">Click here to finalize your review of this request.</span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById('markAsSeenBtn').addEventListener('click', function(event) {
            const request_id = document.getElementById('markAsSeenBtn').getAttribute('data-request-id');
            const note_text = document.getElementById('directorNote').value;   // Retrieve the note text

            if (note_text.trim() === '') {
                event.preventDefault();
                $_SESSION['status'] = "Please provide a note for the request.";
                $_SESSION['status_code'] = "error";
                return;
            }
        });
    </script>

    <script>
        let zoomLevel = 1;

        function zoomIn() {
            zoomLevel += 0.1;
            document.getElementById('letterImage').style.transform = `scale(${zoomLevel})`;
        }

        function zoomOut() {
            zoomLevel = Math.max(1, zoomLevel - 0.1);
            document.getElementById('letterImage').style.transform = `scale(${zoomLevel})`;
        }

        document.getElementById('viewLetterModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('letterImage').src = button.getAttribute('data-filepath');
            document.getElementById('markAsSeenBtn').setAttribute('data-request-id', button.getAttribute('data-request-id'));
            zoomLevel = 1;
        });

        document.getElementById('markAsSeenBtn').addEventListener('click', function() {
            const request_id = document.getElementById('markAsSeenBtn').getAttribute('data-request-id');
            const note_text = document.getElementById('directorNote').value;   // Retrieve the note text

            fetch('mark_seen_director.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `request_id=${request_id}&note_text=${encodeURIComponent(note_text)}`
            })
            .then(response => response.ok ? swal("Success", "Request updated successfully.", "success").then(() => location.reload()) : swal("Error", "Please provide a note for the request.", "error"))
            .catch(error => console.error('Error:', error));
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $db->close(); ?>
