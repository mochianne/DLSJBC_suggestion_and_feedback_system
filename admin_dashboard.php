<?php
require_once 'config.php';
require_admin();

// simple stats
$total = $pdo->query("SELECT COUNT(*) FROM suggestions")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM suggestions WHERE status = 'Pending'")->fetchColumn();
$under_review = $pdo->query("SELECT COUNT(*) FROM suggestions WHERE status = 'Under Review'")->fetchColumn();
$in_progress = $pdo->query("SELECT COUNT(*) FROM suggestions WHERE status = 'In Progress'")->fetchColumn();
$resolved = $pdo->query("SELECT COUNT(*) FROM suggestions WHERE status = 'Resolved'")->fetchColumn();
$rejected = $pdo->query("SELECT COUNT(*) FROM suggestions WHERE status = 'Rejected'")->fetchColumn();

// fetch recent suggestions
$stmt = $pdo->query("SELECT * FROM suggestions ORDER BY created_at DESC LIMIT 25");
$suggestions = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>SSG Dashboard - DSJBC</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
  .container-dashboard { position: relative; }

  .search-container {
  position: absolute;
  top: 20px;
  right: 20px;
  display: flex;
  align-items: center;
  background: white;
  border: 1px solid #ccc;
  border-radius: 6px;
  padding: 5px 10px;
}

.search-container input {
  border: none;
  outline: none;
  font-size: 14px;
  padding: 5px 5px 5px 25px; /* leave space for icon */
  width: 200px;
}

.search-icon {
  position: absolute;
  left: 10px;
  color: #888;
  pointer-events: none;
}


  .btn-open {
    padding: 6px 12px;
    background: #006b3f;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
    margin-right: 5px;
  }

  .btn-open:hover { 
    background: #00a651; 
  }

  .btn-delete {
    padding: 6px 12px;
    background: #dc3545;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
  }

  .btn-delete:hover { 
    background: #c82333; 
  }
</style>

</head>
<body>
  <!-- Sidebar Navigation -->
  <aside class="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-toggle" id="sidebarToggle">
        <span>Menu</span>
      </div>
    </div>
    
    <nav class="sidebar-nav">
      <a href="export_csv.php" class="sidebar-item" title="Export CSV">
        <i class="fas fa-file-csv"></i>
        <span>Export CSV</span>
      </a>

      <a href="admin_logout.php" class="sidebar-item" title="Logout">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </a>
    </nav>
  </aside>

  <div class="container-dashboard">
    <main class="main-content">
      <header style="text-align: center;">
        <h1>SSG Dashboard</h1>
        <div class="meta">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
      </header>

      <div class="search-container">
  <i class="fas fa-search search-icon"></i>
  <input type="text" id="searchInput" placeholder="Search..." />
</div>


      <section class="stats-container">
        <div class="stats">
          <div class="stat">Total Submissions: <strong><?php echo $total; ?></strong></div>
          <div class="stat">Pending: <strong><?php echo $pending; ?></strong></div>
          <div class="stat">Under Review: <strong><?php echo $under_review; ?></strong></div>
          <div class="stat">In Progress: <strong><?php echo $in_progress; ?></strong></div>
          <div class="stat">Resolved: <strong><?php echo $resolved; ?></strong></div>
          <div class="stat">Rejected: <strong><?php echo $rejected; ?></strong></div>
        </div>
      </section>

      <section class="list">
        <h3>Recent Submissions</h3>
        <table>
          <thead>
            <tr>
              <th>ID</th><th>Student</th><th>Subject</th><th>Category</th><th>Status</th><th>Date</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($suggestions as $s): ?>
              <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['student_name']); ?></td>
                <td><?php echo htmlspecialchars($s['subject']); ?></td>
                <td><?php echo htmlspecialchars($s['category']); ?></td>
                <td style="color: <?php echo $s['status'] === 'Rejected' ? 'red' : 'inherit'; ?>;">
                <?php echo htmlspecialchars($s['status']); ?>
                </td>

                <td><?php echo htmlspecialchars($s['created_at']); ?></td>
                <td>
                  <a class="btn-open" href="admin_view.php?id=<?php echo $s['id']; ?>">Open</a>
                  <a class="btn-delete" 
                     href="delete_suggestion.php?id=<?php echo $s['id']; ?>" 
                     onclick="return confirm('Are you sure you want to delete this submission?');">
                     Delete
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>

    <footer>
      <p>&copy; <?php echo date("Y"); ?> De La Salle John Bosco College — SSG</p>
    </footer>
  </div>

  <script>
    const sidebar = document.querySelector('.sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    // Toggle sidebar on button click
    sidebarToggle.addEventListener('click', () => { sidebar.classList.toggle('expanded'); });

    // Expand sidebar on hover
    sidebar.addEventListener('mouseenter', () => { sidebar.classList.add('expanded'); });
    sidebar.addEventListener('mouseleave', () => { sidebar.classList.remove('expanded'); });
    
  </script>
  <script>
const searchInput = document.getElementById('searchInput');
const table = document.querySelector('table tbody');
const rows = table.querySelectorAll('tr');

searchInput.addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();

    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        let match = false;

        cells.forEach(cell => {
            if (cell.textContent.toLowerCase().includes(filter)) {
                match = true;
            }
        });

        row.style.display = match ? '' : 'none';
    });
});
</script>

</body>
</html>
