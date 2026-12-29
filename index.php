<?php
/*
 * index.php - Student Registration Portal (registration form and server-side processing)
 *
 * Flow:
 *  1. The form is shown (GET).
 *  2. When Submit is pressed, the browser sends the data here (POST).
 *  3. PHP checks every field again, because JavaScript checks can be bypassed.
 *  4. If there are errors, the form is shown again with messages.
 *  5. If everything is valid, the details are kept in the PHP session
 *     (temporary, no database) and the user is redirected to display.php.
 */

session_start();
date_default_timezone_set('Asia/Kolkata');

// ----- Settings and fixed lists -----
const MAX_PHOTO_SIZE = 2097152;                      // 2 MB in bytes
const ALLOWED_MIME   = ['image/jpeg', 'image/png'];   // only JPG and PNG

const GENDERS = ['Male', 'Female', 'Other'];
const COURSES = ['B.E.', 'B.Tech', 'M.E.', 'M.Tech', 'BCA', 'MCA'];
const DEPARTMENTS = [
    'Computer Science & Engineering',
    'Information Science & Engineering',
    'Electronics & Communication Engineering',
    'Electrical & Electronics Engineering',
    'Mechanical Engineering',
    'Civil Engineering',
    'Artificial Intelligence & Machine Learning',
];
const SEMESTERS = [
    '1st Semester', '2nd Semester', '3rd Semester', '4th Semester',
    '5th Semester', '6th Semester', '7th Semester', '8th Semester',
];

// ----- Helper functions -----

// Escapes text before it is printed in HTML (prevents script injection)
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Reads a text value sent by the form ('' if it is missing)
function postText($key)
{
    return (isset($_POST[$key]) && is_string($_POST[$key])) ? trim($_POST[$key]) : '';
}

// Builds the <option> list of a <select>, keeping the earlier choice selected
function options(array $list, $selected, $placeholder)
{
    $html = '<option value="">' . e($placeholder) . '</option>';
    foreach ($list as $item) {
        $isSelected = ($item === $selected) ? ' selected' : '';
        $html .= '<option value="' . e($item) . '"' . $isSelected . '>' . e($item) . '</option>';
    }
    return $html;
}

// Adds the red "invalid" class to a field that has an error
function fieldClass(array $errors, $key)
{
    return isset($errors[$key]) ? ' invalid' : '';
}

/*
 * Server-side validation. Returns an array of field => error message.
 * An empty array means that all the data is valid.
 */
function validateStudent(array $data, $photo)
{
    $errors = [];

    if (!preg_match('/^[A-Za-z][A-Za-z .\'-]{1,59}$/', $data['fullname'])) {
        $errors['fullname'] = 'Enter a valid name (2 to 60 letters, spaces allowed).';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address, e.g. name@example.com.';
    }
    if (!preg_match('/^[0-9]{10}$/', $data['phone'])) {
        $errors['phone'] = 'Mobile number must be exactly 10 digits.';
    }

    // Date of birth: must be a real date and cannot be in the future.
    // YYYY-MM-DD text can be compared directly with today's date.
    $isRealDate = false;
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $data['dob'], $m)) {
        $isRealDate = checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
    }
    if (!$isRealDate) {
        $errors['dob'] = 'Enter a valid date of birth.';
    } elseif ($data['dob'] > date('Y-m-d')) {
        $errors['dob'] = 'Date of birth cannot be in the future.';
    }

    if (!in_array($data['gender'], GENDERS, true)) {
        $errors['gender'] = 'Please select a gender.';
    }
    if (!in_array($data['course'], COURSES, true)) {
        $errors['course'] = 'Please select a course.';
    }
    if (!in_array($data['department'], DEPARTMENTS, true)) {
        $errors['department'] = 'Please select a department.';
    }
    if (!in_array($data['semester'], SEMESTERS, true)) {
        $errors['semester'] = 'Please select a semester.';
    }

    $length = strlen($data['address']);
    if ($length < 10 || $length > 250) {
        $errors['address'] = 'Address must be between 10 and 250 characters.';
    }

    // Photograph: must be uploaded, at most 2 MB, and a real JPG or PNG image
    if ($photo === null || $photo['error'] === UPLOAD_ERR_NO_FILE) {
        $errors['photo'] = 'Please upload your photograph (JPG or PNG).';
    } elseif ($photo['error'] === UPLOAD_ERR_INI_SIZE || $photo['error'] === UPLOAD_ERR_FORM_SIZE
              || $photo['size'] > MAX_PHOTO_SIZE) {
        $errors['photo'] = 'Photograph must be 2 MB or smaller.';
    } elseif ($photo['error'] !== UPLOAD_ERR_OK) {
        $errors['photo'] = 'The photograph could not be uploaded. Please try again.';
    } else {
        // getimagesize() reads the file content itself, so a renamed file is rejected
        $info = @getimagesize($photo['tmp_name']);
        if ($info === false || !in_array($info['mime'], ALLOWED_MIME, true)) {
            $errors['photo'] = 'Only JPG and PNG images are allowed.';
        }
    }

    return $errors;
}

// ----- Main logic -----
$fields = ['fullname', 'email', 'phone', 'dob', 'gender', 'course', 'department', 'semester', 'address'];
$old    = array_fill_keys($fields, '');   // values shown in the form
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $field) {
        $old[$field] = postText($field);
    }

    $photo  = $_FILES['photo'] ?? null;
    $errors = validateStudent($old, $photo);

    if (empty($errors)) {
        // Turn the image into text so that display.php can show it.
        // PHP deletes the temporary upload file automatically after this request.
        $info      = getimagesize($photo['tmp_name']);
        $photoData = 'data:' . $info['mime'] . ';base64,'
                   . base64_encode(file_get_contents($photo['tmp_name']));

        // Keep the record only in this visitor's session (temporary memory)
        $_SESSION['student'] = [
            'ref'           => 'SRP-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3))),
            'fullname'      => $old['fullname'],
            'email'         => $old['email'],
            'phone'         => $old['phone'],
            'dob'           => $old['dob'],
            'gender'        => $old['gender'],
            'course'        => $old['course'],
            'department'    => $old['department'],
            'semester'      => $old['semester'],
            'address'       => $old['address'],
            'photo'         => $photoData,
            'registered_at' => date('d M Y, h:i A'),
        ];

        // Redirect (Post/Redirect/Get) so that the success page has its own URL
        header('Location: display.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | Student Registration Portal</title>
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

<section class="hero">
    <div class="container">
        <h1>Student Registration</h1>
        <p>Fill in your details below. Fields marked <span class="required">*</span> are required.</p>
    </div>
</section>

<main class="container">
    <section class="card">
        <h2 class="card-title">Registration Form</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert" role="alert">
                Please correct the highlighted fields. For security reasons, please select your photograph again.
            </div>
        <?php endif; ?>

        <form id="registrationForm" action="index.php" method="post" enctype="multipart/form-data" novalidate>
            <div class="form-grid">

                <div class="field<?= fieldClass($errors, 'fullname') ?>">
                    <label for="fullname">Full Name <span class="required">*</span></label>
                    <input class="input" type="text" id="fullname" name="fullname" maxlength="60"
                           placeholder="e.g. Ananya Rao" value="<?= e($old['fullname']) ?>">
                    <span class="error-msg" id="err-fullname"><?= e($errors['fullname'] ?? '') ?></span>
                </div>

                <div class="field<?= fieldClass($errors, 'email') ?>">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input class="input" type="email" id="email" name="email" maxlength="100"
                           placeholder="name@example.com" value="<?= e($old['email']) ?>">
                    <span class="error-msg" id="err-email"><?= e($errors['email'] ?? '') ?></span>
                </div>

                <div class="field<?= fieldClass($errors, 'phone') ?>">
                    <label for="phone">Mobile Number <span class="required">*</span></label>
                    <input class="input" type="tel" id="phone" name="phone" inputmode="numeric" maxlength="10"
                           placeholder="10-digit mobile number" value="<?= e($old['phone']) ?>">
                    <span class="error-msg" id="err-phone"><?= e($errors['phone'] ?? '') ?></span>
                </div>

                <div class="field<?= fieldClass($errors, 'dob') ?>">
                    <label for="dob">Date of Birth <span class="required">*</span></label>
                    <input class="input" type="date" id="dob" name="dob" max="<?= date('Y-m-d') ?>"
                           value="<?= e($old['dob']) ?>">
                    <span class="error-msg" id="err-dob"><?= e($errors['dob'] ?? '') ?></span>
                </div>

                <div class="field<?= fieldClass($errors, 'gender') ?>">
                    <label for="gender">Gender <span class="required">*</span></label>
                    <select class="input" id="gender" name="gender">
                        <?= options(GENDERS, $old['gender'], '-- Select gender --') ?>
                    </select>
                    <span class="error-msg" id="err-gender"><?= e($errors['gender'] ?? '') ?></span>
                </div>

                <div class="field<?= fieldClass($errors, 'course') ?>">
                    <label for="course">Course <span class="required">*</span></label>
                    <select class="input" id="course" name="course">
                        <?= options(COURSES, $old['course'], '-- Select course --') ?>
                    </select>
                    <span class="error-msg" id="err-course"><?= e($errors['course'] ?? '') ?></span>
                </div>

                <div class="field<?= fieldClass($errors, 'department') ?>">
                    <label for="department">Department <span class="required">*</span></label>
                    <select class="input" id="department" name="department">
                        <?= options(DEPARTMENTS, $old['department'], '-- Select department --') ?>
                    </select>
                    <span class="error-msg" id="err-department"><?= e($errors['department'] ?? '') ?></span>
                </div>

                <div class="field<?= fieldClass($errors, 'semester') ?>">
                    <label for="semester">Semester <span class="required">*</span></label>
                    <select class="input" id="semester" name="semester">
                        <?= options(SEMESTERS, $old['semester'], '-- Select semester --') ?>
                    </select>
                    <span class="error-msg" id="err-semester"><?= e($errors['semester'] ?? '') ?></span>
                </div>

                <div class="field full<?= fieldClass($errors, 'address') ?>">
                    <label for="address">Address <span class="required">*</span></label>
                    <textarea class="input" id="address" name="address" rows="3" maxlength="250"
                              placeholder="House number, street, area, city, state and PIN code"><?= e($old['address']) ?></textarea>
                    <span class="error-msg" id="err-address"><?= e($errors['address'] ?? '') ?></span>
                    <span class="counter" id="addressCount">0 / 250</span>
                </div>

                <div class="field full<?= fieldClass($errors, 'photo') ?>">
                    <label for="photo">Student Photograph <span class="required">*</span>
                        <span class="hint">(JPG or PNG, maximum 2 MB)</span></label>
                    <div class="photo-box">
                        <div class="photo-upload">
                            <input class="file-input" type="file" id="photo" name="photo" accept="image/jpeg,image/png">
                            <p class="hint">Use a clear, front-facing photograph.</p>
                        </div>
                        <div class="photo-preview">
                            <img id="photoImg" alt="Preview of the selected photograph" style="display:none">
                            <span id="photoPlaceholder">Photo preview</span>
                        </div>
                    </div>
                    <span class="error-msg" id="err-photo"><?= e($errors['photo'] ?? '') ?></span>
                </div>

                <div class="form-actions full">
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <button type="submit" class="btn btn-primary">Submit Registration</button>
                </div>

            </div>
        </form>
    </section>
</main>

<footer class="site-footer">
    <div class="container">&copy; <?= date('Y') ?> Student Registration Portal</div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
