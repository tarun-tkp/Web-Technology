<?php
// Basic server-side validation and display
$required = ['fullName', 'email', 'phone', 'dob', 'gender', 'address', 'course'];
$errors = [];

foreach ($required as $field) {
    if (empty($_POST[$field])) {
        $errors[] = ucfirst($field) . ' is required.';
    }
}

if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format.';
}

if (!preg_match('/^\d{10}$/', $_POST['phone'] ?? '')) {
    $errors[] = 'Phone must be exactly 10 digits.';
}

$photoPath = null;
if (!empty($_FILES['photo']['name'])) {
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    $type = $_FILES['photo']['type'];
    $size = $_FILES['photo']['size'];

    if (!array_key_exists($type, $allowed)) {
        $errors[] = 'Photo must be PNG or JPG.';
    } elseif ($size > 2 * 1024 * 1024) {
        $errors[] = 'Photo must be ≤ 2MB.';
    } elseif ($_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = $allowed[$type];
        $targetDir = __DIR__ . '/uploads/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $photoPath = 'uploads/' . uniqid('photo_', true) . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath);
    } else {
        $errors[] = 'Photo upload failed.';
    }
}

if (!empty($errors)) {
    echo '<script>alert("Submission failed: ' . implode(' | ', $errors) . '");window.history.back();</script>';
    exit;
}

$data = [
    'Full Name' => htmlspecialchars($_POST['fullName']),
    'Email' => htmlspecialchars($_POST['email']),
    'Phone Number' => htmlspecialchars($_POST['phone']),
    'Date of Birth' => htmlspecialchars($_POST['dob']),
    'Gender' => htmlspecialchars($_POST['gender']),
    'Address' => nl2br(htmlspecialchars($_POST['address'])),
    'Course / Program' => htmlspecialchars($_POST['course']),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Application Submitted</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <style>
    body { background: #0f172a; }
    .result-card {
      max-width: 720px;
      margin: 4rem auto;
      background: #fff;
      border-radius: 1.5rem;
      padding: 2.5rem;
      box-shadow: 0 25px 50px rgba(15, 23, 42, 0.4);
      display: none;
    }
    .result-card h2 {
      margin-top: 0;
      color: #2563eb;
      font-size: 2rem;
    }
    .detail-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 1.2rem;
      border-bottom: 1px dashed #e2e8f0;
      padding-bottom: 0.6rem;
      gap: 1rem;
    }
    .detail-row span:first-child {
      font-weight: 600;
      color: #475569;
      min-width: 180px;
    }
    .detail-row span:last-child {
      color: #0f172a;
      flex: 1;
      text-align: right;
    }
    .photo-preview {
      text-align: center;
      margin-top: 1.5rem;
    }
    .photo-preview img {
      width: 140px;
      height: 140px;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid #2563eb;
    }
    .back-link {
      display: inline-block;
      margin-top: 2rem;
      text-decoration: none;
      padding: 0.75rem 1.25rem;
      background: #2563eb;
      color: #fff;
      border-radius: 0.75rem;
      transition: background 0.2s ease;
    }
    .back-link:hover { background: #1e3a8a; }
  </style>
</head>
<body>
  <section class="result-card" id="resultCard">
    <h2>Application Received</h2>
    <p class="subtitle">Thank you for applying. Here are your details:</p>

    <?php foreach ($data as $label => $value): ?>
      <div class="detail-row">
        <span><?php echo $label; ?></span>
        <span><?php echo $value; ?></span>
      </div>
    <?php endforeach; ?>

    <?php if ($photoPath): ?>
      <div class="photo-preview">
        <p>Uploaded Photo</p>
        <img src="<?php echo htmlspecialchars($photoPath); ?>" alt="Applicant Photo">
      </div>
    <?php endif; ?>

    <a class="back-link" href="index.html">Submit another response</a>
  </section>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    $(function () {
      $('#resultCard').fadeIn(500);
    });
  </script>
</body>
</html>

