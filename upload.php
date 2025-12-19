<?php
include 'header.php';
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (!isset($_FILES['portfolio'])) {
            throw new Exception("No file uploaded.");
        }

        $uploadedFile = uploadPortfolioFile($_FILES['portfolio']);
        echo "<p>File uploaded successfully as: $uploadedFile</p>";
    } catch (Exception $e) {
        echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<h2>Upload Portfolio File</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Select File (PDF, JPG, PNG | Max 2MB):</label>
    <input type="file" name="portfolio" required>
    <button type="submit">Upload</button>
</form>

<?php include 'footer.php'; ?>
