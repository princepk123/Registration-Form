<?php
// Simple helper to safely fetch POST values
function field($name)
{
    return isset($_POST[$name]) ? trim($_POST[$name]) : '';
}

$fullName = field('fullName');
$email = field('email');
$phone = field('phone');
$dob = field('dob');
$gender = field('gender');
$course = field('course');
$address = field('address');
$comments = field('comments');
$termsAccepted = isset($_POST['terms']);

$hasError = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($fullName === '') {
        $errors['fullName'] = 'Full name is required.';
    }
    if ($email === '') {
        $errors['email'] = 'Email is required.';
    }
    if ($phone === '') {
        $errors['phone'] = 'Phone number is required.';
    }
    if ($dob === '') {
        $errors['dob'] = 'Date of birth is required.';
    }
    if ($gender === '') {
        $errors['gender'] = 'Gender is required.';
    }
    if ($course === '') {
        $errors['course'] = 'Course / program is required.';
    }
    if ($address === '') {
        $errors['address'] = 'Address is required.';
    }
    if (!$termsAccepted) {
        $errors['terms'] = 'You must confirm the information is accurate.';
    }

    $hasError = !empty($errors);
} else {
    $hasError = true;
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Application Summary</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <header class="site-header">
      <h1>Application Summary</h1>
      <p>
        <?php if ($hasError): ?>
          There was a problem with your submission.
        <?php else: ?>
          Your application has been submitted successfully.
        <?php endif; ?>
      </p>
    </header>

    <main class="container">
      <?php if ($hasError): ?>
        <div class="card">
          <h2 class="card-title">Submission Error</h2>
          <p>Please go back and correct the following issues:</p>
          <ul>
            <?php foreach ($errors as $msg): ?>
              <li><?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
          </ul>
          <div class="result-actions">
            <button class="btn btn-secondary" onclick="history.back()">Go Back</button>
          </div>
        </div>
      <?php else: ?>
        <section class="result-card">
          <h2>Applicant Details</h2>
          <div class="result-grid">
            <div class="result-item">
              <span class="result-label">Full Name:</span><br />
              <span class="result-value">
                <?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>
              </span>
            </div>
            <div class="result-item">
              <span class="result-label">Email:</span><br />
              <span class="result-value">
                <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>
              </span>
            </div>
            <div class="result-item">
              <span class="result-label">Phone Number:</span><br />
              <span class="result-value">
                <?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>
              </span>
            </div>
            <div class="result-item">
              <span class="result-label">Date of Birth:</span><br />
              <span class="result-value">
                <?php echo htmlspecialchars($dob, ENT_QUOTES, 'UTF-8'); ?>
              </span>
            </div>
            <div class="result-item">
              <span class="result-label">Gender:</span><br />
              <span class="result-value">
                <?php echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'); ?>
              </span>
            </div>
            <div class="result-item">
              <span class="result-label">Course / Program:</span><br />
              <span class="result-value">
                <?php echo htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?>
              </span>
            </div>
            <div class="result-item" style="grid-column: 1 / -1;">
              <span class="result-label">Address:</span><br />
              <span class="result-value">
                <?php echo nl2br(htmlspecialchars($address, ENT_QUOTES, 'UTF-8')); ?>
              </span>
            </div>
            <?php if ($comments !== ''): ?>
              <div class="result-item" style="grid-column: 1 / -1;">
                <span class="result-label">Additional Information:</span><br />
                <span class="result-value">
                  <?php echo nl2br(htmlspecialchars($comments, ENT_QUOTES, 'UTF-8')); ?>
                </span>
              </div>
            <?php endif; ?>
          </div>
          <div class="result-actions">
            <a href="index.php" class="btn btn-secondary">Submit Another Application</a>
          </div>
        </section>
      <?php endif; ?>
    </main>

    <footer class="site-footer">
      <p>&copy; <?php echo date('Y'); ?> Online Application Form</p>
    </footer>
  </body>
</html>


