<?php
require_once 'config.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: admin_dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM suggestions WHERE id = ?");
$stmt->execute([$id]);
$record = $stmt->fetch();
if (!$record) {
    die('Record not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $new_status = $_POST['status'] ?? 'Pending';
    $response_text = trim($_POST['ssg_response'] ?? null);

    $update = $pdo->prepare("UPDATE suggestions SET status = ?, ssg_response = ? WHERE id = ?");
    $update->execute([$new_status, $response_text, $id]);

    header("Location: admin_view.php?id={$id}&updated=1");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>View Suggestion #<?php echo $record['id']; ?> - SSG</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      background: #e8f5e9;
      margin: 0;
      padding: 0;
      color: #333;
    }
    .container {
      max-width: 850px;
      margin: 50px auto;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 30px 40px;
    }
    header {
      position: relative;
      display: flex;
      align-items: center;
      margin-bottom: 25px;
      border-bottom: 2px solid #e6f2ec;
      padding-bottom: 10px;
    }
    header h2 {
      color: #006d3c;
      margin: 0;
      font-weight: 600;
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
    }
    header .meta {
      display: flex;
      align-items: center;
    }
    .back-btn {
      background: #006b3f;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 8px 12px;
      font-size: 1rem;
      cursor: pointer;
      transition: 0.2s;
      margin-right: 10px;
    }
    .back-btn:hover {
      background: #00a651;
      transform: translateY(-2px);
    }
    .details {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px 30px;
      background: #f9fbfa;
      border: 1px solid #dce8e2;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 25px;
    }
    .details p {
      margin: 0;
      font-size: 0.95rem;
    }
    .details p strong {
      color: #007a4d;
    }
    hr {
      border: none;
      height: 2px;
      background: #e0f0e8;
      margin: 25px 0;
    }
    form label {
      display: block;
      margin-bottom: 15px;
      font-weight: 600;
      color: #006d3c;
    }
    select, textarea {
      width: 100%;
      padding: 10px;
      font-size: 1rem;
      border-radius: 8px;
      border: 1px solid #c5dcd2;
      outline: none;
      margin-top: 5px;
      resize: vertical;
      transition: 0.2s;
    }
    select:focus, textarea:focus {
      border-color: #00965e;
      box-shadow: 0 0 0 2px rgba(0,150,94,0.15);
    }
    .actions {
      text-align: right;
      margin-top: 20px;
    }
    button {
      background: #006b3f;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: 0.2s;
    }
    button:hover {
      background: #00a651;
      transform: translateY(-2px);
    }
    footer {
      text-align: center;
      font-size: 0.9rem;
      color: #777;
      margin-top: 30px;
    }
    @media (max-width: 650px) {
      .details {
        grid-template-columns: 1fr;
      }
      header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
      header h2 {
        position: static;
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <button class="back-btn" onclick="window.location.href='admin_dashboard.php'">
        <i class="fas fa-arrow-left"></i>
      </button>
      <h2>Suggestion #<?php echo $record['id']; ?></h2>
    </header>

    <main>
      <div class="details">
        <p><strong>Student:</strong> <?php echo htmlspecialchars($record['student_name']); ?></p>
        <p><strong>ID Number:</strong> <?php echo htmlspecialchars($record['student_id']); ?></p>
        <p><strong>Course / Year:</strong> <?php echo htmlspecialchars($record['course'] . ' / ' . $record['year_level']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($record['email']); ?></p>
        <p><strong>Category:</strong> <?php echo htmlspecialchars($record['category']); ?></p>
        <p><strong>Subject:</strong> <?php echo htmlspecialchars($record['subject']); ?></p>
        <p style="grid-column: 1 / -1;"><strong>Message:</strong><br><?php echo nl2br(htmlspecialchars($record['message'])); ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($record['status']); ?></p>
        <p><strong>Submitted:</strong> <?php $date = new DateTime($record['created_at']); echo $date->format('F j, Y — g:i A'); ?></p>
      </div>

      <form method="post">
        <label>Update Status
          <select name="status">
            <?php
              $statuses = ['Pending','Under Review','In Progress','Resolved','Rejected'];
              foreach ($statuses as $st) {
                $sel = ($record['status'] === $st) ? 'selected' : '';
                echo "<option value=\"{$st}\" {$sel}>{$st}</option>";
              }
            ?>
          </select>
        </label>

        <label>SSG Response (visible to student)
          <textarea name="ssg_response" rows="6"><?php echo htmlspecialchars($record['ssg_response']); ?></textarea>
        </label>

        <div class="actions">
          <button type="submit" name="action" value="update">Save Changes</button>
        </div>
      </form>
    </main>

    <footer>
      <p>&copy; <?php echo date("Y"); ?> De La Salle John Bosco College — SSG System</p>
    </footer>
  </div>
</body>
</html>
