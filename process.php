<?php
header('Cache-Control: no-store');
date_default_timezone_set('Asia/Kolkata');
function value($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}
function esc($text) { return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$errors = [];
$name = value('fullname');
$id = strtoupper(value('studentid'));
$email = value('email');
$department = value('department');
$semester = value('semester');
$format = value('format');
$track = value('track');
$level = value('level');
$goal = value('goal');
$topics = isset($_POST['topics']) && is_array($_POST['topics'])
    ? array_values(array_unique(array_filter($_POST['topics'], 'is_string'))) : [];
$departments = ['Computer Science','Information Science','AI & Machine Learning','Electronics','Mechanical','Civil','Other'];
$allowedTopics = ['HTML/CSS','Python','JavaScript','Cloud'];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') $errors[] = 'Submit the registration form first.';
if (strlen($name) < 2 || strlen($name) > 80) $errors[] = 'Invalid full name.';
if (!preg_match('/^[A-Z0-9]{4,12}$/', $id)) $errors[] = 'Invalid student ID.';
if (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
if (!in_array($department, $departments, true)) $errors[] = 'Choose a valid department.';
if (!in_array($semester, ['1','2','3','4','5','6','7','8'], true)) $errors[] = 'Choose a valid semester.';
if (!in_array($format, ['In person','Online'], true)) $errors[] = 'Choose a valid format.';
if (!in_array($track, ['Web Development','AI & Data Science','Cloud & DevOps'], true)) $errors[] = 'Choose a valid track.';
if (!in_array($level, ['Beginner','Intermediate','Advanced'], true)) $errors[] = 'Choose a valid experience level.';
if (!$topics || array_diff($topics, $allowedTopics)) $errors[] = 'Select valid topics.';
if (strlen($goal) < 10 || strlen($goal) > 250) $errors[] = 'Learning goal must contain 10–250 characters.';
if (value('confirm') !== 'yes') $errors[] = 'Confirm the demo declaration.';
if ($errors) http_response_code(422);
else {
    $reference = 'TF-' . strtoupper(bin2hex(random_bytes(4)));
    $details = [
        'Registration ID' => $reference, 'Submitted (IST)' => date('d M Y, h:i A'),
        'Participant' => $name, 'Student ID' => $id, 'Email address' => $email,
        'Department' => $department, 'Semester' => $semester,
        'Preferred format' => $format, 'Workshop track' => $track,
        'Experience level' => $level, 'Topics' => implode(', ', $topics),
        'Learning goal' => $goal
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>TechForge | Registration Result</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="nav"><div class="brand"><span class="brand-mark">TF</span> techforge<span>.</span></div><span class="nav-tag">Workshop registration · 2026–27</span></header>
<main class="receipt"><section class="panel">
<span class="eyebrow" style="color:#147a69">REGISTRATION RESULT</span>
<?php if ($errors): ?>
<h1>Check your details</h1><p>Unable to complete the registration.</p>
<ul class="error-list"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul>
<a class="button primary" href="index.html">Back to registration</a>
<?php else: ?>
<h1>Confirmation slip</h1>
<div class="success"><span class="success-symbol">✓</span><div><h2>Registration successful</h2><p>Your demonstration details have been processed.</p></div></div>
<table class="receipt-table">
<?php foreach ($details as $label => $item): ?>
<tr><th scope="row"><?= esc($label) ?></th><td<?= $label === 'Registration ID' ? ' class="id"' : '' ?>><?= esc($item) ?></td></tr>
<?php endforeach; ?>
</table>
<div class="receipt-actions"><button class="primary" onclick="window.print()">Print confirmation</button><a class="button secondary" href="index.html">New registration</a></div>
<p class="privacy">Academic demo only. No registration records are stored.</p>
<?php endif; ?>
</section></main>
<footer>TechForge 2026–27 · Academic registration demonstration</footer>
</body></html>
