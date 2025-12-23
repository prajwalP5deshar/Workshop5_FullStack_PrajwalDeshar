<?php 
require 'layout.php'; 
render_header("View Students"); 

if (file_exists('students.txt')) {
    $fileLines = file('students.txt'); 
    foreach ($fileLines as $line) {
        $parts = explode(',', $line);
        $name = $parts[0]; 
        $email = $parts[1]; 
        $skills = explode('|', $parts[2]); 

        echo "<h3>$name</h3>";
        echo "Email: $email<br>";
        echo "Skills: " . implode(", ", $skills) . "<hr>";
    }
} else {
    echo "No student records found.";
}

render_footer(); 
?>