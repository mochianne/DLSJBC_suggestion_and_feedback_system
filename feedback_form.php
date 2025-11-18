<?php
require_once 'config.php';

$id = $_GET['id'] ?? 5; // Default to form ID 5 which has questions with options


$stmt = $pdo->prepare("SELECT * FROM feedback_forms WHERE id=?");
$stmt->execute([$id]);
$form = $stmt->fetch();

if (!$form) { die("Form not found."); }

$qstmt = $pdo->prepare("SELECT * FROM feedback_questions WHERE form_id=?");
$qstmt->execute([$id]);
$questions = $qstmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['student_name'];
    $student_id = $_POST['student_id'];
    $year = $_POST['student_year'];
    $course = $_POST['student_course'];
    $answers = [];

    foreach ($questions as $q) {
        $key = 'q' . $q['id'];
        $answers[$q['id']] = $_POST[$key] ?? null;
    }

    // Insert response
    $stmt = $pdo->prepare("INSERT INTO feedback_responses 
        (form_id, student_name, student_id, student_year, student_course) 
        VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$id, $name, $student_id, $year, $course]);
    $response_id = $pdo->lastInsertId();

    // Insert answers into feedback_answers table
    foreach ($answers as $qid => $answer) {
        if (is_array($answer)) {
            // For checkboxes, multiple answers
            foreach ($answer as $ans) {
                if (!empty($ans)) {
                    $pdo->prepare("INSERT INTO feedback_answers (response_id, question_id, answer_text) VALUES (?, ?, ?)")->execute([$response_id, $qid, $ans]);
                }
            }
        } else {
            // For single answers
            if (!empty($answer)) {
                $pdo->prepare("INSERT INTO feedback_answers (response_id, question_id, answer_text) VALUES (?, ?, ?)")->execute([$response_id, $qid, $answer]);
            }
        }
    }

    echo "<script>alert('Thank you for your feedback!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($form['title']); ?> - DSJBC</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
/* ======= PAGE STYLE ======= */
body {
  background-color: #e8f5e9;
  font-family: 'Poppins', sans-serif;
  display: flex;
  justify-content: center;
  padding: 60px 20px;
}

.form-container {
  width: 100%;
  max-width: 720px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
  overflow: hidden;
}

.form-header {
  background-color: #006b3f;
  color: #fff;
  padding: 40px 50px 30px;
  border-bottom: 5px solid #00a651;
}

.form-header h1 {
  margin: 0;
  font-size: 28px;
  font-weight: 700;
}

.form-header p {
  margin-top: 10px;
  font-size: 16px;
  color: #eaf8ed;
}

form {
  padding: 40px 50px 60px;
  background: #ffffff;
}

/* ======= CARDS ======= */
.question-card {
  background: #fff;
  border: 1px solid #e0e0e0;
  border-radius: 12px;
  padding: 25px;
  margin-bottom: 30px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}

label.field-label {
  font-weight: 600;
  color: #222;
  display: block;
  margin-bottom: 10px;
}

input[type="text"], input[type="number"], textarea, select {
  width: 100%;
  padding: 14px;
  border: 1px solid #ccc;
  border-radius: 8px;
  margin-top: 6px;
  font-family: inherit;
  font-size: 15px;
  box-sizing: border-box;
}

textarea { resize: vertical; min-height: 100px; }

.choice-label {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 8px;
  cursor: pointer;
}

/* STAR RATING */
.star-rating {
  direction: rtl;
  display: inline-flex;
  gap: 6px;
  margin-top: 10px;
  user-select: none;
}

.star-rating input { display: none; }
.star-rating label {
  font-size: 26px;
  color: #ccc;
  cursor: pointer;
  transition: color 0.15s;
}
.star-rating label:hover,
.star-rating label:hover ~ label { color: #1a7f4d; }
.star-rating input:checked ~ label { color: #177245; }

/* BUTTON */
.actions {
  text-align: center;
  margin-top: 40px;
}

.btn {
  background: #006b3f;
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 14px 34px;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s;
}
.btn:hover { 
  background: #00a651; 
}

.required { color: #b30000; margin-left: 4px; }

@media (max-width: 768px) {
  body {
    padding: 20px 10px;
  }
  .form-container {
    margin: 0;
  }
  .form-header {
    padding: 25px 30px;
  }
  .form-header h1 {
    font-size: 22px;
  }
  form {
    padding: 25px 30px 40px;
  }
  .question-card {
    padding: 20px;
  }
}
  </style>
</head>
<body>
  <div class="form-container">
    <div class="form-header">
      <h1><?= htmlspecialchars($form['title']); ?></h1>
      <p><?= htmlspecialchars($form['description']); ?></p>
    </div>

    <form method="post">
      <div class="section-title"><strong>Student Information</strong></div>

      <div class="question-card">
        <label class="field-label">Full Name <span class="required">*</span></label>
        <input type="text" name="student_name" required>
      </div>

      <div class="question-card">
        <label class="field-label">Student ID <span class="required">*</span></label>
        <input type="text" name="student_id" required>
      </div>

      <div class="question-card">
        <label class="field-label">Year Level <span class="required">*</span></label>
        <input type="text" name="student_year" required>
      </div>

      <div class="question-card">
        <label class="field-label">Course <span class="required">*</span></label>
        <input type="text" name="student_course" required>
      </div>

      <hr style="margin:30px 0; border:none; border-top:2px solid #e6e6e6;">

      <div class="section-title"><strong>Feedback Questions</strong></div>

      <?php foreach ($questions as $q): ?>
  <div class="question-card">
    <label class="field-label">
      <?= htmlspecialchars($q['question_text']); ?>
    </label>

    <?php
    $type = $q['question_type'];
    $fieldName = 'q' . $q['id'];

    // Clean options (may be null)
    $optsRaw = $q['options'] ?? '';
    $options = $optsRaw !== '' ? array_filter(array_map('trim', explode(',', $optsRaw))) : [];

    // Debug
    echo "<!-- Debug: question_id={$q['id']}, type=$type, optsRaw='$optsRaw', options_count=" . count($options) . " -->";

    /* ========= QUESTION TYPES ========= */

    // 1) Short Answer
    if ($type === 'text') {
        echo "<input type='text' name='{$fieldName}' placeholder='Your answer...'>";
    }

    // 2) Paragraph
    elseif ($type === 'paragraph') {
        echo "<textarea name='{$fieldName}' placeholder='Your detailed response...'></textarea>";
    }

    // 3) Multiple Choice (radio)
    elseif ($type === 'multiple_choice') {
        if (empty($options)) echo "<p style='color:red'>No options set</p>";
        foreach ($options as $opt) {
            $safe = htmlspecialchars($opt);
            echo "<label class='choice-label'>
                    <input type='radio' name='{$fieldName}' value='{$safe}'> {$safe}
                  </label>";
        }
    }

    // 4) Checkboxes
    elseif ($type === 'checkboxes') {
        if (empty($options)) echo "<p style='color:red'>No options set</p>";
        foreach ($options as $opt) {
            $safe = htmlspecialchars($opt);
            echo "<label class='choice-label'>
                    <input type='checkbox' name='{$fieldName}[]' value='{$safe}'> {$safe}
                  </label>";
        }
    }

    // 5) Dropdown
    elseif ($type === 'dropdown') {
        echo "<select name='{$fieldName}'>";
        if (!empty($options)) {
            foreach ($options as $opt) {
                $safe = htmlspecialchars($opt);
                echo "<option value='{$safe}'>{$safe}</option>";
            }
        } else {
            echo "<option disabled>No options available</option>";
        }
        echo "</select>";
    }

    // 6) Rating (stars)
    elseif ($type === 'rating') {
        echo "<div class='star-rating'>";
        for ($i = 5; $i >= 1; $i--) {
            echo "
            <input type='radio' id='{$fieldName}_{$i}' name='{$fieldName}' value='{$i}'>
            <label for='{$fieldName}_{$i}'>★</label>
            ";
        }
        echo "</div>";
    }

    // 7) Date
    elseif ($type === 'date') {
        echo "<input type='date' name='{$fieldName}'>";
    }

    // 8) Time
    elseif ($type === 'time') {
        echo "<input type='time' name='{$fieldName}'>";
    }

    ?>
  </div>
<?php endforeach; ?>


      <div class="actions">
        <button type="submit" class="btn">Submit Feedback</button>
      </div>
    </form>
  </div>
</body>
</html>
