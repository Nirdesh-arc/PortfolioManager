<?php
// Format student name (capitalize each word)
function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Clean skills string and convert to array
function cleanSkills($string) {
    $skills = explode(',', $string);
    return array_map('trim', $skills);
}

// Save student info into students.txt
function saveStudent($name, $email, $skillsArray) {
    $line = $name . "|" . $email . "|" . implode(',', $skillsArray) . PHP_EOL;
    file_put_contents('students.txt', $line, FILE_APPEND);
}

// Handle file upload
function uploadPortfolioFile($file) {
    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if ($file['error'] !== 0) {
        throw new Exception("File upload error.");
    }

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception("Invalid file type. Only PDF, JPG, PNG allowed.");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File exceeds 2MB.");
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = "portfolio_" . time() . "." . $ext;

    if (!is_dir('uploads')) {
        mkdir('uploads', 0755, true);
    }

    $destination = "uploads/" . $newName;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception("Failed to move uploaded file.");
    }

    return $newName;
}
?>
