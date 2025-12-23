<?php
// Function to show the header 
function render_header($title) {
    echo "<!DOCTYPE html>
    <html>
    <head><title>$title</title></head>
    <body>
        <nav>
            <a href='index.html'>Home</a> | 
            <a href='add_student.php'>Add Student</a> | 
            <a href='upload.php'>Upload Portfolio</a> | 
            <a href='students.php'>View Students</a>
        </nav>
        <hr>";
}

// Function to show the footer 
function render_footer() {
    echo "<hr><p>Student Portfolio Manager &copy; " . date("Y") . "</p>
    </body>
    </html>";
}
?>