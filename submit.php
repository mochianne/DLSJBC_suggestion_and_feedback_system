<?php
require_once 'config.php';

$errors = [];
$student_name = '';
$student_id = '';
$course = '';
$year_level = '';
$email = '';
$category = '';
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize form data
    $student_name = trim($_POST['student_name'] ?? '');
    $student_id   = trim($_POST['student_id'] ?? '');
    $course       = trim($_POST['course'] ?? '');
    $year_level   = trim($_POST['year_level'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $category     = trim($_POST['category'] ?? '');
    $subject      = trim($_POST['subject'] ?? '');
    $message      = trim($_POST['message'] ?? '');

    $errors = [];

    // Required fields
    if (!$student_name) $errors[] = "Full Name is required.";
    if (!$student_id) $errors[] = "Student ID Number is required.";
    if (!$course) $errors[] = "Course is required.";
    if (!$year_level) $errors[] = "Year Level is required.";
    if (!$category) $errors[] = "Category is required.";
    if (!$subject) $errors[] = "Subject is required.";
    if (!$message) $errors[] = "Message is required.";

    // Full Name: letters, spaces, hyphen, apostrophe, period, è, ñ, ä
    if ($student_name && !preg_match("/^[a-zA-Z\s\-\.'èñä]+$/u", $student_name)) {
        $errors[] = "Full Name can only contain letters, spaces, hyphens, apostrophes, periods, and accented characters.";
    }

    // Student ID and Year Level: numbers only
    if ($student_id && !preg_match("/^\d+$/", $student_id)) {
        $errors[] = "Student ID Number can only contain numbers.";
    }
    if ($year_level && !preg_match("/^\d+$/", $year_level)) {
        $errors[] = "Year Level can only contain numbers.";
    }

    // Course: letters only
    if ($course && !preg_match("/^[a-zA-Z\s]+$/", $course)) {
        $errors[] = "Course can only contain letters and spaces.";
    }

    if (empty($errors)) {
        // Insert into database
        $stmt = $pdo->prepare("INSERT INTO suggestions 
            (student_name, student_id, course, year_level, email, category, subject, message, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())");
        $stmt->execute([$student_name, $student_id, $course, $year_level, $email, $category, $subject, $message]);
        ?>

        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Feedback Submitted - DSJBC</title>
            <link rel="stylesheet" href="style.css">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <style>
                body {
                    background-color: #e8f5e9;
                }
                .btn {
                    background: #006b3f;
                    color: white;
                    padding: 10px 15px;
                    border-radius: 8px;
                    text-decoration: none;
                    display: inline-block;
                }
                .btn:hover {
                    background: #00a651;
                }
                .container.small {
                    margin: 20px auto;
                    max-width: 600px;
                    padding: 20px;
                }
                header.app-header {
                    display: flex;
                    align-items: center;
                    margin-bottom: 20px;
                }
                header.app-header .logo {
                    width: 80px;
                    margin-right: 15px;
                }
                header.app-header .titles h1 {
                    margin: 0;
                    font-size: 1.5rem;
                }
                header.app-header .titles p {
                    margin: 0;
                    font-size: 1rem;
                }
                section.card {
                    background: white;
                    padding: 20px;
                    border-radius: 10px;
                    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                }
                section.card h2 {
                    margin-top: 0;
                }
                footer {
                    text-align: center;
                    margin-top: 20px;
                    font-size: 0.9rem;
                }
            </style>
        </head>
        <body>
            <div class="container small">
                <header class="app-header">
                    <img src="images/dlsjbc logo.jpg" alt="DSJBC Logo" class="logo">
                    <div class="titles">
                        <h1>De La Salle John Bosco College</h1>
                        <p>Suggestion & Feedback System</p>
                    </div>
                </header>

                <main>
                    <section class="card" style="text-align:center;">
                        <h2>Thank You for Your Feedback!</h2>
                        <p>Your suggestion has been successfully submitted.</p>
                        <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student_id); ?></p>
                        <a href="response_track.php" class="btn">Track My Feedback</a>
                    </section>
                </main>

                <footer>
                    <p>&copy; <?php echo date('Y'); ?> De La Salle John Bosco College — SSG Feedback System</p>
                </footer>
            </div>
        </body>
        </html>

    <?php
        exit;
    }
}
?>


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Submit Suggestion & Feedback - DSJBC</title>
  <link rel="stylesheet" href="style.css">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background-color: #e8f5e9;
    }
    button {
      background: #006b3f;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      cursor: pointer;
    }
    button:hover {
      background: #00a651;
    }
    .back-btn {
      position: absolute;
      top: 20px;
      left: 20px;
      background: #006b3f;
      color: white;
      padding: 10px 15px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 1rem;
    }
    .back-btn:hover {
      background: #00a651;
    }
    label .required {
      color: red;
      margin-left: 2px;
    }
    /* Mobile responsiveness */
    @media (max-width: 768px) {
      .container.small {
        margin: 15px;
        padding: 20px;
      }
      .app-header {
        flex-direction: column;
        text-align: center;
      }
      .app-header .logo {
        width: 80px;
        margin: 0 auto 10px auto;
      }
      .app-header .titles h1 {
        font-size: 1.3rem;
      }
      .app-header .titles p {
        font-size: 0.95rem;
      }
      .card h2 {
        font-size: 1.4rem;
      }
      input, select, textarea {
        font-size: 0.95rem;
      }
      button, .btn {
        width: 100%;
        font-size: 1rem;
        padding: 12px;
      }
      .back-btn {
        position: static;
        display: inline-block;
        margin-bottom: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="container small">
    <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
    <header class="app-header">
      <img src="images/dlsjbc logo.jpg" alt="DSJBC Logo" class="logo">
      <div class="titles">
        <h1>De La Salle John Bosco College</h1>
        <p>Suggestion & Feedback System</p>
      </div>
    </header>

    <main>
      <section class="card">
        <h2>Submit Your Suggestion</h2>
        <?php if (!empty($errors)): ?>
          <div class="error" style="background: #f8d7da; color: #721c24; padding: 10px 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            <ul>
              <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <form action="submit.php" method="post" id="feedbackForm" class="form-grid">

          <label>Full Name <span class="required">*</span>
            <input type="text" name="student_name" value="<?php echo htmlspecialchars($student_name); ?>" required maxlength="150">
          </label>

          <label>Student ID Number <span class="required">*</span>
            <input type="text" name="student_id" value="<?php echo htmlspecialchars($student_id); ?>" required maxlength="50">
          </label>

          <label>Course <span class="required">*</span>
            <input type="text" name="course" value="<?php echo htmlspecialchars($course); ?>" required maxlength="100">
          </label>

          <label>Year Level <span class="required">*</span>
            <input type="text" name="year_level" value="<?php echo htmlspecialchars($year_level); ?>" required maxlength="50">
          </label>

          <label>Email (optional)
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" maxlength="150">
          </label>

          <label>Category <span class="required">*</span>
            <select name="category" required>
              <option value="General" <?php echo ($category == 'General') ? 'selected' : ''; ?>>General</option>
              <option value="Facilities" <?php echo ($category == 'Facilities') ? 'selected' : ''; ?>>Facilities</option>
              <option value="Events" <?php echo ($category == 'Events') ? 'selected' : ''; ?>>Events</option>
              <option value="Academics" <?php echo ($category == 'Academics') ? 'selected' : ''; ?>>Academics</option>
              <option value="Welfare" <?php echo ($category == 'Welfare') ? 'selected' : ''; ?>>Welfare</option>
            </select>
          </label>

          <label>Subject <span class="required">*</span>
            <input type="text" name="subject" value="<?php echo htmlspecialchars($subject); ?>" placeholder="Ex: Request for More School Events" required maxlength="200">  
          </label>

          <label>Message / Suggestion <span class="required">*</span>
            <textarea name="message" required rows="6" maxlength="4000"><?php echo htmlspecialchars($message); ?></textarea>
          </label>

          <div class="actions">
            <button type="submit">Submit Suggestion</button>
          </div>
        </form>
      </section>

      <section class="info">
        <p>
          All submissions are recorded and will be reviewed by the Supreme Student Government (SSG).
          You may track your suggestion’s status through the SSG’s responses (if provided).
        </p>
      </section>
    </main>

    <footer>
      <p>&copy; <?php echo date("Y"); ?> De La Salle John Bosco College — SSG Feedback System</p>
    </footer>
  </div>

  <script src="assets/js/main.js"></script>
</body>
</html>
