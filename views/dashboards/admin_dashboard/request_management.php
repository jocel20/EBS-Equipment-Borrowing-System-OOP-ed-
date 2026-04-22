<?php
require_once __DIR__ . '/../../../models/Request.php';
require_once __DIR__ . '/../../../models/User.php';
require_once __DIR__ . '/../../../database/Database.php';

// Initialize database connection and classes
$database = new Database();
$db = $database->connect();
$request = new Request($db);
$user = new User($db);

// Fetch all requests
$statusFilter = isset($_GET['status']) ? $_GET['status'] : 'all';
$requests = $statusFilter === 'all' ? $request->getAllRequests() : $request->getRequestsByStatus($statusFilter);

// Export to CSV if requested
if (isset($_POST['export'])) {
    $requestsToExport = $request->exportRequests();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="requests.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Request ID', 'File Name', 'Status', 'Submitted By', 'Uploaded At']);
    foreach ($requestsToExport as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            width: 600px;
            height: 1050px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .card-header {
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            background-color: #ffffff;
            border-bottom: 1px solid #ddd;
        }

        .card-body {
            padding: 20px;
            background-color: #ffffff;
        }

        .student-info {
            font-size: 1rem;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .image-placeholder {
            width: 100%;
            height: 700px;
            background-color: #ccc;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #555;
            margin-bottom: 15px;
            font-size: 1rem;
        }

        .status {
            font-size: 1rem;
            font-weight: bold;
            margin-top: 20px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .btn-return {
            background-color: #ffc107;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-return:hover {
            background-color: #e0a800;
        }

        .btn-decline {
            background-color: #dc3545;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-decline:hover {
            background-color: #c82333;
        }

        .letter-forms {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: space-between;
            flex-direction: wrap;
            padding-top: 20px;
            gap: 20px;
        }

        .letter-forms > * {
            flex-basis: calc(50% - 10px);
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 5px 10px;
            font-size: 0.9rem;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            color: white;
        }

        .status-text {
            font-size: 1.2rem;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            color: #007bff; 
            text-align: center;
        }

    </style>
</head>
<body>
<div class="container my-4">
    <h2>Request Management</h2>
    <form method="GET" action="backends/search_requests.php" class="d-flex justify-content-between align-items-center mb-3">
        <input type="text" name="search_id" placeholder="Request ID" class="form-control mx-1">
        <input type="text" name="search_user" placeholder="Submitted By" class="form-control mx-1">
        <select name="search_status" class="form-select mx-1">
            <option value="">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
        </select>
        <select name="search_month" class="form-select mx-1">
            <option value="">All Months</option>
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <option value="<?= $i ?>"><?= date('F', mktime(0, 0, 0, $i, 10)) ?></option>
            <?php endfor; ?>
        </select>
        <select name="search_year" class="form-select mx-1">
            <option value="">All Years</option>
            <?php for ($i = date('Y') - 5; $i <= date('Y'); $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <table class="table table-striped table-bordered">
        <thead>
        <tr>
            <th><input type="checkbox" id="selectAll"></th>
            <th>Request ID</th>
            <th>File Name</th>
            <th>Status</th>
            <th>Submitted By</th>
            <th>Submitted At</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($requests as $req): ?>
            <tr>
                <td><input type="checkbox" class="selectRequest" value="<?= $req['request_id'] ?>"></td>
                <td><?= $req['request_id'] ?></td>
                <td><?= $req['file_name'] ?></td>
                <td>
                    <span class="badge bg-<?= $req['status'] === 'pending' ? 'warning' : ($req['status'] === 'approved' ? 'success' : 'danger') ?>">
                        <?= ucfirst($req['status']) ?>
                    </span>
                </td>
                <td>
                    <?php 
                    $users = $user->fetchUsers();
                    $userFullName = '';
                    foreach ($users as $u) {
                        if ($u['user_id'] == $req['user_id']) {
                            $userFullName = $u['first_name'] . ' ' . $u['last_name'];
                            break;
                        }
                    }
                    echo htmlspecialchars($userFullName);
                    ?>
                </td>
                <td><?= htmlspecialchars($req['uploaded_at']) ?></td>
                <td>
                    <?php if ($req['status'] === 'pending'): ?>
                        <button class="btn btn-sm btn-primary" onclick="processRequest(<?= $req['request_id'] ?>, 'approved')">Approve</button>
                        <button class="btn btn-sm btn-danger" onclick="processRequest(<?= $req['request_id'] ?>, 'rejected')">Reject</button>
                    <?php endif; ?>
                    <a href="backends/generate_pdf.php?request_id=<?= $req['request_id'] ?>" class="btn btn-secondary btn-sm">Download PDF</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div>
        <button class="btn btn-primary" onclick="bulkProcess('approved')">Bulk Approve</button>
        <button class="btn btn-danger" onclick="bulkProcess('rejected')">Bulk Reject</button>
        <button class="btn btn-success" onclick="printAllApproved()">Print All Approved</button>
    </div>

    <script>
        function printAllApproved() {
            const approvedRequests = Array.from(document.querySelectorAll('.selectRequest:checked'))
                .filter(checkbox => checkbox.parentElement.parentElement.querySelector('td:nth-child(4) > span').textContent === 'Approved')
                .map(checkbox => checkbox.value);
            if (approvedRequests.length === 0) {
                swal({
                    title: 'No approved requests',
                    text: 'Please select some approved requests to print.',
                    icon: 'warning',
                    buttons: {
                        confirm: {
                            text: 'OK',
                            value: true,
                            visible: true,
                            className: 'btn btn-warning',
                            closeModal: true
                        }
                    }
                });
                return;
            }
            window.open('backends/print_all_approved.php?request_ids=' + approvedRequests.join(','), '_blank');
        }
    </script>

    <div class="letter-forms">
        <?php foreach ($requests as $req): ?>
            <?php if (isset($req['file_path']) && $req['file_path'] !== ''): ?>
                <div class="card">
                    <div class="card-header">Letter Form</div>
                    <div class="card-body">
                        <div class="student-info">
                            <strong>Student Name:</strong>
                            <?php 
                            $users = $user->fetchUsers();
                            $userFullName = '';
                            foreach ($users as $u) {
                                if ($u['user_id'] == $req['user_id']) {
                                    $userFullName = $u['first_name'] . ' ' . $u['last_name'];
                                    break;
                                }
                            }
                            echo htmlspecialchars($userFullName);
                            ?><br>
                            <strong>Student ID:</strong>
                            <?php 
                            $users = $user->fetchUsers();
                            $userIdNumber = '';
                            foreach ($users as $u) {
                                if ($u['user_id'] == $req['user_id']) {
                                    $userIdNumber = $u['id_number'];
                                    break;
                                }
                            }
                            echo htmlspecialchars($userIdNumber);
                            ?>
                        </div>
                        <img src="../../../uploads/<?= htmlspecialchars($req['file_path']) ?>" class="image-placeholder" alt="letter image">

                        <?php if (isset($req['note_text']) && $req['note_text'] !== ''): ?>
                            <p><strong>Note:</strong> <?= htmlspecialchars($req['note_text']) ?></p>
                        <?php else: ?>
                            <p><strong>Note:</strong> No note provided.</p>
                        <?php endif; ?>

                        <div class="status">
                            <strong>Status:</strong> <?= htmlspecialchars($req['status']) ?>
                        </div>
                        <div class="buttons" data-request-id="<?= $req['request_id'] ?>">
                            <?php if (in_array($req['status'], ['approved', 'pending'])): ?>
                                <button class="btn-return" onclick="processRequest(<?= $req['request_id'] ?>, 'returned')">Returned</button>
                                <button class="btn-decline" onclick="processRequest(<?= $req['request_id'] ?>, 'declined')">Declined</button>
                            <?php else: ?>
                                <span class="status-text">
                                    <?= $req['status'] === 'returned' ? 'Returned' : 'Declined' ?>
                                </span>
                                <style>
                                    .buttons[data-request-id="<?= $req['request_id'] ?>"] button {
                                        display: none;
                                    }
                                </style>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    function processRequest(requestId, status) {
        fetch('backends/update_request.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ requestId, status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const buttonContainer = document.querySelector(`.buttons[data-request-id="${requestId}"]`);
                if (buttonContainer) {
                    buttonContainer.innerHTML = `<span class="status-text">${status.charAt(0).toUpperCase() + status.slice(1)}</span>`;
                }
                swal({
                    title: 'Success!',
                    text: `Request status updated to ${status}!`,
                    icon: 'success',
                    buttons: {
                        confirm: {
                            text: 'OK',
                            value: true,
                            visible: true,
                            className: 'btn btn-primary',
                            closeModal: true
                        }
                    }
                }).then(() => location.reload());
            } else {
                swal({
                    title: 'Error',
                    text: `Failed to update request status: ${data.message}`,
                    icon: 'error',
                    buttons: {
                        confirm: {
                            text: 'OK',
                            value: true,
                            visible: true,
                            className: 'btn btn-danger',
                            closeModal: true
                        }
                    }
                });
            }
        })
        .catch(error => {
            console.error('Error in fetch:', error);
            swal({
                title: 'Error',
                text: 'An error occurred while updating the request.',
                icon: 'error',
                buttons: {
                    confirm: {
                        text: 'OK',
                        value: true,
                        visible: true,
                        className: 'btn btn-danger',
                        closeModal: true
                    }
                }
            });
        });
    }

    // Handle bulk processing
    function bulkProcess(status) {
        const selectedRequests = Array.from(document.querySelectorAll('.selectRequest:checked'))
            .map(checkbox => checkbox.value);
        if (selectedRequests.length === 0) {
            swal({
                title: 'No requests selected',
                text: 'Please select some requests to proceed.',
                icon: 'warning',
                buttons: {
                    confirm: {
                        text: 'OK',
                        value: true,
                        visible: true,
                        className: 'btn btn-warning',
                        closeModal: true
                    }
                }
            });
            return;
        }
        fetch('backends/bulk_update_request.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ requestIds: selectedRequests, status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                swal({
                    title: 'Success!',
                    text: 'Bulk status updated!',
                    icon: 'success',
                    buttons: {
                        confirm: {
                            text: 'OK',
                            value: true,
                            visible: true,
                            className: 'btn btn-primary',
                            closeModal: true
                        }
                    }
                }).then(() => location.reload());
            } else {
                swal({
                    title: 'Error',
                    text: 'Failed to update bulk status.',
                    icon: 'error',
                    buttons: {
                        confirm: {
                            text: 'OK',
                            value: true,
                            visible: true,
                            className: 'btn btn-danger',
                            closeModal: true
                        }
                    }
                });
            }
        })
        .catch(error => {
            console.error('Error in bulk process:', error);
            swal({
                title: 'Error',
                text: 'An error occurred while processing bulk update.',
                icon: 'error',
                buttons: {
                    confirm: {
                        text: 'OK',
                        value: true,
                        visible: true,
                        className: 'btn btn-danger',
                        closeModal: true
                    }
                }
            });
        });
    }
</script>
</body>
</html>


