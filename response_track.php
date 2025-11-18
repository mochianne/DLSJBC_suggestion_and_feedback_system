<?php
require_once 'config.php';
$student_id = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Track My Suggestion and Feedback - DSJBC</title>
  <link rel="stylesheet" href="style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background-color: #e8f5e9;
    }
    .btn {
      background: #006b3f;
    }
    .btn:hover {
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
    .error {
      background: #f8d7da;
      color: #721c24;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      border: 1px solid #f5c6cb;
    }

    @media (max-width: 768px) {
      .container.small {
        margin: 15px;
        padding: 20px;
        position: relative;
      }

      .app-header {
        flex-direction: column;
        text-align: center;
        margin-top: 60px;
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

      .card h2, .card h3 {
        font-size: 1.4rem;
      }

      input, select, textarea {
        font-size: 0.95rem;
      }

      .form-grid {
        display: block;
      }

      .form-grid > div {
        grid-column: auto !important;
        text-align: left;
      }

      .form-grid .actions {
        margin-top: 15px;
        display: flex;
        flex-direction: column;
        gap: 10px;
      }

      #student_id {
        width: 100%;
        box-sizing: border-box;
      }

      button, .btn {
        width: 100%;
        font-size: 1rem;
        padding: 12px;
      }

      .back-btn {
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 8px 12px;
        font-size: 0.9rem;
        z-index: 10;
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
        <p>Supreme Student Government — Suggestion & Feedback Tracking</p>
      </div>
    </header>

    <div class="card">
      <h3>Track Your Suggestion or Feedback</h3>
      <form id="search-form" class="form-grid">
        <div style="grid-column: span 2;">
          <label for="student_id">Student ID Number:</label>
          <input type="text" id="student_id" name="student_id" placeholder="e.g. 2345678" value="<?= htmlspecialchars($student_id) ?>" required>
        </div>
        <div class="actions" style="grid-column: span 2; text-align:center;">
          <button type="submit" class="btn">Search</button>
          <button type="button" class="btn" style="background-color: #6c757d;" onclick="clearSearch()">Clear</button>
        </div>
      </form>
    </div>

    <div id="search-results">
    </div>

    <footer>
      <p>&copy; <?= date("Y"); ?> De La Salle John Bosco College — Supreme Student Government</p>
    </footer>
  </div>
  <script>
    function status_class(status) {
      // replace non-alphanum with hyphens and trim multiple hyphens
      let cls = status.replace(/[^A-Za-z0-9]+/g, '-').trim();
      cls = cls.replace(/-+/g, '-').trim();
      return 'status-' + cls;
    }

    document.getElementById('search-form').addEventListener('submit', function(e) {
      e.preventDefault();
      const studentId = document.getElementById('student_id').value;
      const resultsDiv = document.getElementById('search-results');

      fetch('search_suggestion.php?student_id=' + studentId)
        .then(response => response.json())
        .then(data => {
          resultsDiv.innerHTML = '';
          if (data.error) {
            resultsDiv.innerHTML = `<div class="error" id="error-div">${data.error}</div>`;
          } else if (data.suggestions && data.suggestions.length > 0) {
            let html = '';
            data.suggestions.forEach(suggestion => {
              let ssgResponse = '<em>The SSG has not yet responded to this feedback.</em>';
              if (suggestion.ssg_response) {
                ssgResponse = suggestion.ssg_response.replace(/\\n/g, '<br>');
              }
              const statusClass = status_class(suggestion.status);
              html += `
                <div class="card">
                  <h3>Feedback Details</h3>
                  <p><strong>Reference ID:</strong> ${suggestion.id}</p>
                  <p><strong>Student Name:</strong> ${suggestion.student_name}</p>
                  <p><strong>Student ID:</strong> ${suggestion.student_id}</p>
                  <p><strong>Subject:</strong> ${suggestion.subject}</p>
                  <p><strong>Category:</strong> ${suggestion.category}</p>
                  <p><strong>Date Submitted:</strong> ${suggestion.created_at}</p>
                  <p><strong>Status:</strong>
                    <span class="badge ${statusClass}">
                      ${suggestion.status}
                    </span>
                  </p>

                  <div class="info">
                    <strong>SSG Response:</strong><br>
                    ${ssgResponse}
                  </div>
                </div>
              `;
            });
            resultsDiv.innerHTML = html;
          }
        });
    });

    function clearSearch() {
      document.getElementById('student_id').value = '';
      document.getElementById('search-results').innerHTML = '';
    }
  </script>
</body>
</html>
