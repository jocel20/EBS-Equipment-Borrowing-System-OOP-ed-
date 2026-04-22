<section id="system-overview">
    <h2>System Overview</h2>
    <div class="row">
        <!-- Total Borrow Requests -->
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Borrow Requests</h5>
                    <p class="card-text" id="total-requests">Loading...</p>
                </div>
            </div>
        </div>
        <!-- Approved Requests -->
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Approved Requests</h5>
                    <p class="card-text" id="approved-requests">Loading...</p>
                </div>
            </div>
        </div>
        <!-- Pending Requests -->
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Pending Requests</h5>
                    <p class="card-text" id="pending-requests">Loading...</p>
                </div>
            </div>
        </div>
        <!-- Returned Items -->
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Returned Items</h5>
                    <p class="card-text" id="returned-items">Loading...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="charts-container mt-4">
        <div class="chart" id="borrow-trend-chart">
            <h5>Borrow Requests Over Time</h5>
            <!-- Placeholder for Chart -->
            <canvas id="trendChart"></canvas>
        </div>
        <div class="chart" id="top-items-chart">
            <h5>Top Borrowed Items</h5>
            <!-- Placeholder for Chart -->
            <canvas id="topItemsChart"></canvas>
        </div>
    </div>
</section>

<script>
    // Fetch data for borrow requests over time chart
fetch('backends/fetch_trends.php')
  .then(response => response.json())
  .then(data => {
    const ctx = document.getElementById('trendChart').getContext('2d');
    const chart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: data.labels,
        datasets: [{
          label: 'Borrow Requests Over Time',
          data: data.values,
          backgroundColor: 'rgba(255, 99, 132, 0.2)',
          borderColor: 'rgba(255, 99, 132, 1)',
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  })
  .catch(error => console.error('Error:', error));

// Fetch data for top borrowed items chart
fetch('backends/fetch_top_items.php')
  .then(response => response.json())
  .then(data => {
    const ctx = document.getElementById('topItemsChart').getContext('2d');
    const chart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: data.labels,
        datasets: [{
          label: 'Top Borrowed Items',
          data: data.values,
          backgroundColor: 'rgba(54, 162, 235, 0.2)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  })
  .catch(error => console.error('Error:', error));
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- For Charts -->
 <script>
    document.addEventListener('DOMContentLoaded', function () {
        fetchOverviewStats();

        function fetchOverviewStats() {
            fetch('./backends/overview_stats.php')
                .then(response => response.json())
                .then(data => {
                    document.querySelector('#total-requests').textContent = data.total_requests;
                    document.querySelector('#approved-requests').textContent = data.approved_requests;
                    document.querySelector('#pending-requests').textContent = data.pending_requests;
                    document.querySelector('#returned-items').textContent = data.returned_items;
                })
                .catch(error => console.error('Error fetching overview stats:', error));
        }
    });

    // Borrow Requests Trend Chart
    function createTrendChart() {
        const ctx = document.getElementById('trendChart').getContext('2d');
        new Chart(ctx, {
            type: 'line', // or 'bar', 'pie', etc.
            data: {
                labels: ['January', 'February', 'March', 'April'], // Example data
                datasets: [{
                    label: 'Borrow Requests Over Time',
                    data: [50, 100, 75, 125], // Example values
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }

    // Top Borrowed Items Chart (Placeholder Example)
    function createTopItemsChart() {
        const ctx = document.getElementById('topItemsChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Laptops', 'Projectors', 'Microphones'], // Example labels
                datasets: [{
                    data: [30, 50, 20], // Example values
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
</script>