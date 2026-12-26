BCSL504 WEB TECHNOLOGY LAB – ASSIGNMENT 2
Project: Student Registration Portal

FILES
- index.html: responsive online student application form
- process.php: server-side validation and formatted submitted-data display
- assets/style.css: responsive dark glass-style UI and print styling
- assets/script.js: jQuery and JavaScript form validation

TECHNOLOGIES
HTML5, CSS3, JavaScript, jQuery 3.7.1 (CDN), PHP 7.4+.

RUN LOCALLY
PHP must be installed. Open a terminal in this project folder and run:
    php -S localhost:8000
Then visit:
    http://localhost:8000

HOSTING
Upload index.html, process.php and the complete assets folder to the public web root
of a PHP-supported host (for example, an account/plan that explicitly supports PHP).
Do not use GitHub Pages for this assignment: GitHub Pages serves static files and
does not execute PHP. Test the hosted form by submitting sample data.

NOTES
- No database is required by the assignment; process.php validates and displays the
  submitted values in a formatted page. It does not persist submissions.
- Use fictional/sample details for testing. Avoid entering sensitive personal data.
- jQuery and Google Fonts require an internet connection.
