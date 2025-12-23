<?php 
require 'layout.php'; 
require 'functions.php';
render_header("Add Student");

// Part 2: Handle submission and validation [cite: 12]
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try { 
        // We use try/catch to handle any errors that happen during saving 
        $name = formatName($_POST['name']);
        
        // Validate the email format [cite: 30]
        if (!validateEmail($_POST['email'])) {
            throw new Exception("Invalid email format!");
        }
        
        // Convert skills string into an array and save [cite: 13, 14]
        $skills = cleanSkills($_POST['skills']);
        saveStudent($name, $_POST['email'], $skills);
        
        echo "<p style='color:green;'>Student saved successfully!</p>";
    } catch (Exception $e) { 
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Skills (comma-separated): <input type="text" name="skills" required><br><br>
    <button type="submit">Submit Info</button>
</form>

<?php render_footer(); ?>