<?php 
require 'layout.php'; 
require 'functions.php';
render_header("Upload Portfolio");

// Part 3: Handle submission and validation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['portfolio'])) {
    try { 
        // We call the function from functions.php to handle the logic
        $fileName = uploadPortfolioFile($_FILES['portfolio']);
        echo "<p style='color:green;'>Uploaded successfully as: $fileName</p>";
    } catch (Exception $e) { 
        // Part 3: Error handling for invalid format or directory errors
        echo "<p style='color:red;'>Upload Error: " . $e->getMessage() . "</p>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <label>Select Portfolio (PDF, JPG, PNG - Max 2MB):</label><br><br>
    <input type="file" name="portfolio" required><br><br>
    <button type="submit">Upload File</button>
</form>

<?php render_footer(); ?>