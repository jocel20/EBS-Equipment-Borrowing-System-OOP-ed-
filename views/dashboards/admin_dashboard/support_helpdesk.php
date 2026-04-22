<?php
// Create database connection
$host = "localhost";
$user = "root";
$pass = "";
$db = "borrow_system";
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create table if not exists
$sql = "CREATE TABLE IF NOT EXISTS support_tickets (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    // echo "Table created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['ticketTitle'];
    $description = $_POST['ticketDescription'];

    $sql = "INSERT INTO support_tickets (title, description) VALUES (?, ?)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ss", $title, $description);
        $stmt->execute();
        $stmt->close();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Fetch submitted tickets
$sql = "SELECT id, title, created_at FROM support_tickets ORDER BY created_at DESC";
$result = $conn->query($sql);
$tickets = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $tickets[] = $row;
    }
}

// Close database connection
$conn->close();
?>
<script>
    // Handle form submission using AJAX
    document.querySelector('form').addEventListener('submit', (e) => {
        e.preventDefault();

        const title = document.getElementById('ticketTitle').value;
        const description = document.getElementById('ticketDescription').value;

        fetch('/views/dashboards/admin_dashboard/support_helpdesk.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `ticketTitle=${title}&ticketDescription=${description}`
        }).then(response => {
            response.json().then(data => {
                // Update the list of tickets
                const list = document.querySelector('.list-group');
                const newTicket = document.createElement('li');
                newTicket.classList.add('list-group-item');
                newTicket.textContent = `Ticket #${data.id}: ${data.title} - Submitted on ${data.created_at}`;
                list.appendChild(newTicket);
            });
        });
    });
</script>
<div class="container my-4">
    <h2>Support / Help Desk</h2>
    <form class="mb-4">
        <div class="mb-3">
            <label for="ticketTitle" class="form-label">Issue Title</label>
            <input type="text" id="ticketTitle" class="form-control" placeholder="Describe the issue briefly">
        </div>
        <div class="mb-3">
            <label for="ticketDescription" class="form-label">Issue Description</label>
            <textarea id="ticketDescription" class="form-control" rows="3" placeholder="Provide details about the issue"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Submit Ticket</button>
    </form>
    <h4>Submitted Tickets</h4>
    <ul class="list-group">
        <?php foreach ($tickets as $ticket): ?>
        <li class="list-group-item">Ticket #<?php echo $ticket['id']; ?>: <?php echo $ticket['title']; ?> - Submitted on <?php echo $ticket['created_at']; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
