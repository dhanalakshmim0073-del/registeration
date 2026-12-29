<?php
/*
 * display.php - Registration success page.
 * Shows the details stored in the session by index.php, then removes them
 * from the session so that personal data is not kept on the server.
 */

session_start();
date_default_timezone_set('Asia/Kolkata');

$student = $_SESSION['student'] ?? null;
unset($_SESSION['student']);

// Escapes text before it is printed in HTML
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Prints one labelled detail box
function detail($label, $value, $wide = false)
{
    echo '<div class="detail' . ($wide ? ' wide' : '') . '">'
        . '<dt>' . e($label) . '</dt>'
        . '<dd>' . e($value) . '</dd>'
        . '</div>';
}

// Age in full years, calculated from the date of birth
function ageFrom($dob)
{
    return (new DateTime($dob))->diff(new DateTime('today'))->y;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details | Student Registration Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand">
            <span class="logo">SRP</span>
            <span>Student Registration Portal</span>
        </div>
    </div>
</header>

<main class="container">

<?php if ($student): ?>

    <section class="success-banner">
        <div class="tick">&#10003;</div>
        <div>
            <h1>Registration Successful!</h1>
            <p>Thank you, <?= e($student['fullname']) ?>. Your details have been submitted.</p>
        </div>
    </section>

    <section class="card result">
        <div class="result-meta">
            <span>Reference No: <strong><?= e($student['ref']) ?></strong></span>
            <span>Registered on: <strong><?= e($student['registered_at']) ?></strong></span>
        </div>

        <div class="profile">
            <div class="photo-frame">
                <img src="<?= e($student['photo']) ?>" alt="Photograph of <?= e($student['fullname']) ?>">
            </div>

            <div>
                <div class="section">
                    <h2>Personal Information</h2>
                    <dl class="details">
                        <?php
                        detail('Full Name', $student['fullname'], true);
                        detail('Date of Birth', date('d M Y', strtotime($student['dob'])));
                        detail('Age', ageFrom($student['dob']) . ' years');
                        detail('Gender', $student['gender']);
                        detail('Email Address', $student['email']);
                        detail('Mobile Number', $student['phone']);
                        ?>
                    </dl>
                </div>

                <div class="section">
                    <h2>Academic Details</h2>
                    <dl class="details">
                        <?php
                        detail('Course', $student['course']);
                        detail('Semester', $student['semester']);
                        detail('Department', $student['department'], true);
                        ?>
                    </dl>
                </div>

                <div class="section">
                    <h2>Address</h2>
                    <dl class="details">
                        <?php detail('Address', $student['address'], true); ?>
                    </dl>
                </div>
            </div>
        </div>

        <div class="actions">
            <a class="btn btn-primary" href="index.php">Register Another Student</a>
            <button class="btn btn-secondary" type="button" onclick="window.print()">Print Details</button>
        </div>
    </section>

<?php else: ?>

    <section class="card result empty">
        <h1>No registration found</h1>
        <p>Your details are shown only once after you submit the form, so that nothing stays stored on the server.</p>
        <div class="actions">
            <a class="btn btn-primary" href="index.php">Go to Registration Form</a>
        </div>
    </section>

<?php endif; ?>

</main>

<footer class="site-footer">
    <div class="container">&copy; <?= date('Y') ?> Student Registration Portal</div>
</footer>

</body>
</html>
