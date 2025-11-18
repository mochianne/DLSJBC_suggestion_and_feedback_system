<?php
require_once 'config.php';

// Check if there is any active feedback form
$feedbackFormStmt = $pdo->query("SELECT id, title FROM feedback_forms ORDER BY created_at DESC LIMIT 1");
$feedbackForm = $feedbackFormStmt->fetch();
$feedbackFormId = $feedbackForm['id'] ?? null;
$feedbackFormTitle = $feedbackForm['title'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DSJBC Suggestion & Feedback System</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;800;900&display=swap" rel="stylesheet">
    <style>
        /* CSS Variables for DSJBC Branding (Unchanged) */
        :root {
            --lasallian-green-primary: #006b3f;
            --lasallian-green-accent: #00a651;
            --lasallian-white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.15); 
            --font-main: 'Montserrat', sans-serif;
            --text-dark: #333;
            --text-light: #666;
        }

        /* --- PRESERVING ORIGINAL BODY STYLES (Unchanged) --- */
        body {
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
            overflow: hidden;
            font-family: var(--font-main, sans-serif);
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: url('images/bg_green.jpg') no-repeat center center/cover;
            filter: blur(5px);
            z-index: -1;
        }

        body::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 0;
        }
        
        
        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(-120vh) rotate(720deg);
                opacity: 0;
            }
        }
        /* --- [END] DYNAMIC ORB BACKGROUND --- */


        /* --- CONTENT DESIGN (Retained) --- */
        .content-box {
            background: var(--lasallian-white); 
            border-radius: 20px; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.15); 
            padding: 50px 70px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative; 
            z-index: 1;
            opacity: 0; 
            animation: fadeIn 0.5s 0.2s forwards; 
        }

        .logo {
            width: 120px; 
            height: 120px; 
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--lasallian-green-accent); 
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); 
            margin-bottom: 1.5rem; 
            transition: transform 0.5s ease-in-out; 
            opacity: 0;
            animation: fadeInUp 0.5s 0.4s forwards;
        }
        
        .logo:hover {
            transform: rotate(360deg) scale(1.05); 
        }

        h1 {
            font-size: 2.8rem;
            font-weight: 900; 
            line-height: 1.1;
            margin-bottom: 0.5rem; 
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 3px;
            opacity: 0;
            animation: fadeInUp 0.5s 0.6s forwards;
        }
        
        .system-title {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            margin-top: 0.5rem; 
            margin-bottom: 3rem; 
            opacity: 0;
            animation: fadeInUp 0.5s 0.8s forwards;
        }

        .college-name {
            font-size: 0.9rem; 
            font-weight: 500;
            color: var(--text-light);
            letter-spacing: 1px; 
            text-transform: uppercase;
        }

        .system-name {
            font-size: 1.2rem; 
            font-weight: 800; 
            color: var(--text-dark);
            letter-spacing: 1px;
            text-transform: uppercase;
            position: relative;
            padding-top: 0; 
            margin-top: 5px; 
        }

        .system-name::before {
            display: none; 
        }

        .btn-home {
            display: inline-block;
            background: var(--lasallian-green-primary);
            color: var(--lasallian-white);
            padding: 22px 70px;
            border-radius: 12px; 
            font-size: 1.5rem;
            font-weight: 800;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 30px rgba(0, 107, 63, 0.3);
            border: none;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
            opacity: 0;
            animation: fadeInUp 0.5s 1.0s forwards;
        }
        
        .btn-home:hover {
            transform: scale(1.03) translateY(-2px);
            box-shadow: 0 15px 40px rgba(0, 107, 63, 0.5);
        }

        .btn-home::after {
            display: none;
        }

        .track-section-small {
    margin-top: 15px;
    display: flex;
    flex-direction: column;
    align-items: center;
    opacity: 0;
    animation: fadeInUp 0.5s 1.2s forwards; /* Slight delay after main button */
}

.track-section-small p {
    font-size: 0.8rem;  /* smaller text */
    color: var(--text-dark);
    margin-bottom: 5px;
    text-align: center;
    opacity: 0.9;
}

.btn-track-small {
    background: var(--lasallian-green-accent);
    color: var(--lasallian-white);
    padding: 8px 25px;  /* much smaller button */
    border-radius: 8px;
    font-size: 0.85rem;  /* small font */
    font-weight: 600;
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(0, 107, 63, 0.25);
    transition: all 0.3s ease;
    opacity: 0.95;
}

.btn-track-small:hover {
    transform: scale(1.05) translateY(-1px);
    box-shadow: 0 6px 18px rgba(0, 107, 63, 0.35);
}


        @keyframes new-pulse {
            0% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
            100% { opacity: 1; transform: scale(1); }
        }

        /* --- KEYFRAMES FOR ANIMATIONS --- */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @media (max-width: 768px) {
            .content-box {
                padding: 30px 20px;
                margin: 0 20px;
            }
            h1 {
                font-size: 2rem;
            }
            .logo {
                width: 100px;
                height: 100px;
            }
            .btn-home {
                padding: 18px 40px;
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>

   <div class="content-box" id="contentBox">
    <img src="images/dlsjbc logo.jpg" alt="DSJBC Logo" class="logo">
    <h1>
        Your Voice,<br>
        Our Future
    </h1>

    <div class="system-title">
        <span class="college-name">DE LA SALLE JOHN BOSCO COLLEGE</span>
        <span class="system-name">SUGGESTION AND FEEDBACK SYSTEM</span>
    </div>

    <a href="submit.php" class="btn-home">Submit Idea Now!</a>

    <!-- Subtle tracking section -->
    <div class="track-section-small">
        <p>Already submitted a suggestion? Track your suggestion here</p>
        <a href="response_track.php" class="btn-track-small">Track Suggestion</a>
    </div>
</div>
    </body>
</html>

    </body>
</html>