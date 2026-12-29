STUDENT REGISTRATION PORTAL
===========================

A responsive online student registration website.
Technologies: HTML5, CSS3, JavaScript, jQuery and PHP.
No database and no framework are used.


1. FOLDER STRUCTURE
-------------------
student-registration/
    index.php        Registration form (two columns), PHP validation and processing
    display.php      Success page that shows all the entered details
    css/style.css    Styles: navy blue, white and teal theme, responsive, animations
    js/script.js     JavaScript validation and jQuery effects
    README.txt       This file

All links and file paths are relative (css/style.css, js/script.js, display.php),
so the folder works in any location.


2. FEATURES
-----------
- Two-column registration form with Submit and Reset buttons
- Fields: Full Name, Email Address, Mobile Number (10 digits), Date of Birth,
  Gender, Course, Department, Semester, Address, Student Photograph
- Validation in two layers: JavaScript (instant feedback) and PHP (final check)
- Date of birth cannot be in the future
- Photo preview before submission; only JPG or PNG, maximum 2 MB
- Success page with all details and the photo, a reference number,
  a Print button and a "Register Another Student" button
- Nothing is stored permanently: no database, and the photo is never saved to disk


3. REQUIREMENTS
---------------
- PHP 7.4 or newer (PHP 8.x works too)
- An internet connection, because jQuery is loaded from https://code.jquery.com
  To work offline, download jquery-3.7.1.min.js into the js folder and change the
  jQuery line at the bottom of index.php to:
  <script src="js/jquery-3.7.1.min.js"></script>
- To change a rule, edit it in two places: index.php (validateStudent function)
  and js/script.js (rules object). The drop-down lists for course, department and
  semester are set at the top of index.php (COURSES, DEPARTMENTS, SEMESTERS).
- The mobile number rule accepts exactly 10 digits. To accept only numbers that start
  with 6 to 9 (Indian mobile format), change the pattern in both places.


4. RUNNING LOCALLY
------------------
Option A: XAMPP (Windows, Mac or Linux)
  1. Install XAMPP and start the Apache module from the XAMPP control panel.
  2. Copy the whole student-registration folder into the htdocs folder
     (on Windows this is usually C:\xampp\htdocs).
  3. Open a browser and go to:  http://localhost/student-registration/

Option B: PHP built-in server (no XAMPP needed)
  1. Install PHP from https://www.php.net/downloads
  2. Open a terminal inside the student-registration folder.
  3. Type:  php -S localhost:8000
  4. Open a browser and go to:  http://localhost:8000/


5. HOSTING ON INFINITYFREE (free PHP hosting)
---------------------------------------------
  1. Go to https://infinityfree.com and create a free account.
  2. Click "Create Account", choose a free domain (for example
     yourname.infinityfreeapp.com or any other domain offered) and wait until
     the hosting account is ready.
  3. Open the hosting account and click "Online File Manager". You can also use
     an FTP program such as FileZilla with the FTP details shown on the account page.
  4. Open the "htdocs" folder. This is the public website folder.
  5. Upload the project so that the website files can be reached. Choose one option:
     a) Website at the top address (yourdomain/):
        Upload the files so that index.php, display.php, css and js sit directly
        inside htdocs. Upload the four items inside the student-registration folder,
        not the folder itself.
     b) Website in a sub-folder (yourdomain/student-registration/):
        Create a folder named student-registration inside htdocs and upload
        everything into it.
     If you upload the ZIP file, use the file manager's Extract option (if shown)
     and then move the files as described above.
  6. Open your website address in a browser. A "Verifying your browser" page may
     appear for a few seconds the first time; it then opens the site automatically.
  7. If the control panel offers a PHP version setting, choose PHP 8.x.
  8. Test by submitting one sample registration.

  Note: InfinityFree does not show PHP error messages on screen. If the page is blank,
  test the same files locally first (section 4).


6. HOW THE CODE WORKS (useful for the viva)
-------------------------------------------
  1. script.js checks each field as the student types or leaves it, and again when
     Submit is pressed. A wrong field gets a red border and a message.
  2. The form is sent with the POST method to index.php.
  3. index.php checks all the data again on the server, because JavaScript can be
     turned off or bypassed.
  4. If there are errors, the same form is shown again with the messages and the
     values already typed (the photo has to be selected again).
  5. If everything is correct, the details are stored in $_SESSION (temporary memory
     for this visitor only) and the browser is redirected to display.php
     (the Post/Redirect/Get pattern).
  6. display.php shows the details and then deletes them from the session.
     Refreshing that page shows "No registration found", so personal details
     do not stay on the server.
  7. PHP reads the photo and keeps it only as text (base64) for that visit. PHP
     deletes the temporary upload file automatically after the request ends.


7. TESTING CHECKLIST
--------------------
  [ ] Press Submit on an empty form: every field shows an error.
  [ ] Mobile number 98765 or 98765abcde shows an error; 9876543210 is accepted.
  [ ] Email student@mail or studentmail.com shows an error.
  [ ] A date of birth in the future shows an error.
  [ ] A GIF file, or a file larger than 2 MB, shows an error.
  [ ] A JPG or PNG under 2 MB shows a preview before submitting.
  [ ] A valid form opens the success page with all details and the photo.
  [ ] "Register Another Student" returns to an empty form.
  [ ] Reset clears the fields, the messages and the photo preview.
  [ ] A narrow window (phone width) shows the form in one column.


8. VIVA POINTS
--------------
  HTML5      : semantic tags; input types email, tel, date and file; select; textarea
  CSS3       : Grid for the two-column form, Flexbox, media queries, transitions,
               @keyframes animations, hover effects
  JavaScript : regular expressions for validation, FileReader for the photo preview,
               form events (submit, reset)
  jQuery     : event handling, fadeIn and fadeOut, addClass and removeClass,
               animate (shake and smooth scroll to the first error)
  PHP        : $_POST, $_FILES, $_SESSION, preg_match, filter_var, checkdate,
               getimagesize (checks the real image type), header() redirect
  Security   : htmlspecialchars() stops script injection; validation on the server;
               the file type is checked from its content, not only its name
