<?php
function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function posted(string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}
$name = posted('name');
$email = posted('email');
$phone = posted('phone');
$dobRaw = posted('dob');
$programRaw = posted('program');
$yearRaw = posted('year');
$qualificationRaw = posted('qualification');
$institution = posted('institution');
$percentageRaw = posted('percentage');
$message = posted('message');
$agreed = isset($_POST['agree']);
$errors = [];
if ($name === '') $errors[] = 'Please enter your full name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
if ($phone === '' || !preg_match('/^[0-9+().\s-]{7,25}$/', $phone)) $errors[] = 'Please enter a valid phone number.';
if ($institution === '') $errors[] = 'Please enter your most recent school or college.';
if ($message === '') $errors[] = 'Please describe why you want to join the program.';
if (strlen($message) > 1500) $errors[] = 'Your response must be 1,500 characters or fewer.';
$programs = [
    'be-cse' => 'B.E. Computer Science',
    'be-ise' => 'B.E. Information Science',
    'be-ece' => 'B.E. Electronics and Communication',
    'bca' => 'Bachelor of Computer Applications (BCA)',
    'bba' => 'Bachelor of Business Administration (BBA)',
    'bcom' => 'Bachelor of Commerce (B.Com)',
    'other' => 'Other program',
];
$years = ['2026-27' => '2026–27', '2027-28' => '2027–28', '2028-29' => '2028–29'];
$qualifications = [
    'puc-12' => 'PUC / Class 12',
    'diploma' => 'Diploma',
    'equivalent' => 'Equivalent qualification',
    'other' => 'Other',
];
if (!isset($programs[$programRaw])) $errors[] = 'Please choose a valid program.';
if (!isset($years[$yearRaw])) $errors[] = 'Please choose an academic year.';
if (!isset($qualifications[$qualificationRaw])) $errors[] = 'Please choose your most recent qualification.';
if ($percentageRaw !== '' && (!is_numeric($percentageRaw) || (float)$percentageRaw < 0 || (float)$percentageRaw > 100)) {
    $errors[] = 'Percentage must be between 0 and 100.';
}
$birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dobRaw);
$dateErrors = DateTimeImmutable::getLastErrors();
$dateIsValid = $birthDate !== false
    && $birthDate->format('Y-m-d') === $dobRaw
    && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0));
if (!$dateIsValid) {
    $errors[] = 'Please enter a valid date of birth.';
} else {
    $today = new DateTimeImmutable('today');
    if ($birthDate > $today) {
        $errors[] = 'Date of birth cannot be in the future.';
    } elseif ($birthDate->diff($today)->y < 18) {
        $errors[] = 'Applicants must be at least 18 years old.';
    }
}
if (!$agreed) $errors[] = 'Please confirm the information and age requirement.';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>College Admission | Application result</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="site-header"><a class="brand" href="index.html">College Admissions</a><nav><a href="index.html">Application</a></nav></header>
  <main class="page narrow">
    <?php if ($errors): ?>
      <section class="panel result error">
        <p class="eyebrow">PLEASE CHECK YOUR APPLICATION</p>
        <h1>Application not submitted</h1>
        <p>Correct the following details and try again:</p>
        <ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul>
        <a class="button" href="index.html">Return to the form</a>
      </section>
    <?php else: ?>
      <section class="panel result">
        <div class="success-mark">✓</div>
        <p class="eyebrow">APPLICATION VALIDATED</p>
        <h1>Thank you, <?= h($name) ?>!</h1>
        <p>Your application details are shown below. This classroom demo does not store or email applications.</p>
        <dl class="details">
          <dt>Email</dt><dd><?= h($email) ?></dd>
          <dt>Phone</dt><dd><?= h($phone) ?></dd>
          <dt>Program</dt><dd><?= h($programs[$programRaw]) ?></dd>
          <dt>Admission year</dt><dd><?= h($years[$yearRaw]) ?></dd>
          <dt>Qualification</dt><dd><?= h($qualifications[$qualificationRaw]) ?></dd>
          <dt>School / college</dt><dd><?= h($institution) ?></dd>
          <dt>Final percentage</dt><dd><?= $percentageRaw !== '' ? h($percentageRaw) . '%' : 'Not provided' ?></dd>
          <dt>Statement</dt><dd><?= nl2br(h($message)) ?></dd>
          <dt>Age requirement</dt><dd>Verified: 18 or older</dd>
        </dl>
        <a class="button" href="index.html">Return to the form</a>
      </section>
    <?php endif; ?>
  </main>
  <footer>College Admissions · Application result</footer>
</body>
</html>
