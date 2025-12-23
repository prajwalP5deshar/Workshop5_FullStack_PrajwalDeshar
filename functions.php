<?php
// Part 4: Required Custom Functions 

function formatName($name) { 
    // Trims spaces and capitalizes the first letter of each word
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) { 
    // Validates if the email format is correct
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) { 
    // Converts comma-separated string into an array and trims whitespace
    return array_map('trim', explode(',', $string));
}

function saveStudent($name, $email, $skillsArray) { 
    // Joins the skills array into a single string separated by pipes |
    $skillsStr = implode("|", $skillsArray); 
    $data = "$name,$email,$skillsStr" . PHP_EOL;
    // Saves the student data line to the end of students.txt
    return file_put_contents('students.txt', $data, FILE_APPEND);
}

function uploadPortfolioFile($file) { 
    // Define allowed file types and max file size
    $allowed = ['application/pdf', 'image/jpeg', 'image/png']; 
    
    // Check if the file exceeds 2MB (2,000,000 bytes)
    if ($file['size'] > 2000000) {
        throw new Exception("Max size 2MB");
    }
    
    // Check if the file format is allowed
    if (!in_array($file['type'], $allowed)) {
        throw new Exception("Invalid format. Only PDF, JPG, and PNG are allowed.");
    }

    // Rename file using the current timestamp to ensure a unique name
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = "portfolio_" . time() . "." . $ext;
    
    // Move the file from temporary storage to the /uploads/ folder
    if (move_uploaded_file($file['tmp_name'], "uploads/" . $newName)) {
        return $newName;
    }
    
    throw new Exception("Directory or upload error occurred.");
}
?>