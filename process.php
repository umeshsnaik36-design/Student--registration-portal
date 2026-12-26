<?php
// BCSL504 Assignment 2: server-side validation and formatted result display.
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}
function fail($message) {
    http_response_code(400);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Form error</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="result-wrap"><section class="result-card"><p class="eyebrow">SUBMISSION ERROR</p><h1>Please check your form</h1><p class="result-lead">' . clean($message) . '</p><a class="back-btn" href="index.html">← Return to form</a></section></main></body></html>';
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}
$fields = ['full_name','dob','gender','email','phone','usn','course','semester','college','address','city','pincode'];
$data = [];
foreach ($fields as $field) {
    $data[$field] = clean($_POST[$field] ?? '');
}
$required = ['full_name','dob','gender','email','phone','course','semester','college','address','city','pincode'];
foreach ($required as $field) {
    if ($data[$field] === '') fail('Please complete all required fields.');
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) fail('Please enter a valid email address.');
if (!preg_match('/^[0-9]{10}$/', $data['phone'])) fail('Mobile number must contain exactly 10 digits.');
if (!preg_match('/^[0-9]{6}$/', $data['pincode'])) fail('PIN code must contain exactly 6 digits.');
if (($_POST['declaration'] ?? '') !== 'yes') fail('Please accept the declaration before submitting.');
$applicationId = 'STU-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
$labels = [
 'full_name'=>'Full name','dob'=>'Date of birth','gender'=>'Gender','email'=>'Email address',
 'phone'=>'Mobile number','usn'=>'USN / Application ID','course'=>'Course','semester'=>'Current semester',
 'college'=>'College name','address'=>'Address','city'=>'City','pincode'=>'PIN code'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Application submitted</title><link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar"><a class="brand" href="index.html"><span class="brand-mark">SR</span><span>Student<span class="brand-light">Portal</span></span></a><span class="top-note">BCSL504 · Web Technology Lab</span></header>
<main class="result-wrap">
  <section class="result-card">
    <div class="success-icon">✓</div>
    <p class="eyebrow">APPLICATION RECEIVED</p>
    <h1>Thank you, <?= $data['full_name']; ?>!</h1>
    <p class="result-lead">Your registration form has been submitted successfully. Here is the formatted summary of the information you provided.</p>
    <div class="application-id"><span>APPLICATION REFERENCE</span><strong><?= clean($applicationId); ?></strong></div>
    <h2>Application details</h2>
    <div class="details-table">
      <?php foreach ($labels as $key => $label): ?>
        <div class="detail-row"><span><?= clean($label); ?></span><strong><?= $data[$key] !== '' ? nl2br($data[$key]) : 'Not provided'; ?></strong></div>
      <?php endforeach; ?>
    </div>
    <div class="result-actions"><button class="back-btn" onclick="window.print()">Print application</button><a class="back-btn secondary" href="index.html">← Back to home</a></div>
    <p class="privacy-note">This is a demonstration application. The submitted information is displayed for this response and is not saved to a database.</p>
  </section>
</main>
<footer>© 2026 Student Registration Portal <span>·</span> BCSL504 Web Technology Lab</footer>
</body></html>