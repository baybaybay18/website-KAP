<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Keamanan: Fitur ini hanya untuk Master Admin
if ($_SESSION['role'] !== 'master_admin') {
    die('Akses Ditolak. Halaman ini hanya dapat diakses oleh Master Admin.');
}

$pdo = get_pdo_connection();

// Ambil data statistik
$total_views = $pdo->query("SELECT COUNT(id) FROM visits")->fetchColumn();
$unique_visitors = $pdo->query("SELECT COUNT(DISTINCT ip_address) FROM visits")->fetchColumn();

// Ambil data untuk 7 hari terakhir
$visits_last_7_days_stmt = $pdo->query("
    SELECT DATE(visit_date) as day, COUNT(id) as count
    FROM visits
    WHERE visit_date >= CURDATE() - INTERVAL 6 DAY
    GROUP BY day
    ORDER BY day ASC
");
$visits_chart_data = $visits_last_7_days_stmt->fetchAll(PDO::FETCH_ASSOC);

$chart_labels = [];
$chart_values = [];
// Inisialisasi 7 hari terakhir
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('d M', strtotime($date));
    $chart_values[$date] = 0;
}
foreach ($visits_chart_data as $row) {
    $chart_values[$row['day']] = $row['count'];
}


// Ambil halaman terpopuler
$popular_pages_stmt = $pdo->query("
    SELECT page_url, COUNT(id) as count
    FROM visits
    GROUP BY page_url
    ORDER BY count DESC
    LIMIT 10
");
$popular_pages = $popular_pages_stmt->fetchAll(PDO::FETCH_ASSOC);


$page_title = 'Website Insight';
include 'templates/header.php';
?>
<!-- Tambahkan Chart.js di header -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php
include 'templates/sidebar.php';
?>

<main class="main-content">
     <header class="top-header">
        <button id="sidebar-toggle" title="Toggle Sidebar">
             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <div class="user-menu">
            <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </header>

    <div class="page-content-wrapper">
        <div class="page-header">
            <h1>Website Insight</h1>
        </div>

        <div class="stats-grid">
            <div class="card">
                <div class="card-body">
                    <h4>Total Kunjungan</h4>
                    <p class="stat-number"><?php echo $total_views; ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h4>Pengunjung Unik</h4>
                    <p class="stat-number"><?php echo $unique_visitors; ?></p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Kunjungan 7 Hari Terakhir</h3>
            </div>
            <div class="card-body">
                <canvas id="visitsChart"></canvas>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3>Halaman Terpopuler</h3>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>URL Halaman</th>
                            <th>Jumlah Kunjungan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($popular_pages as $page): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($page['page_url']); ?></td>
                            <td><?php echo $page['count']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('visitsChart').getContext('2d');
    const visitsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Kunjungan',
                data: <?php echo json_encode(array_values($chart_values)); ?>,
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 2,
                tension: 0.3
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
});
</script>

<?php
include 'templates/footer.php';
?>
