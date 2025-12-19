<?php 
include 'header.php';
include 'functions.php';

$name = $email = $skills = "";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skills = $_POST['skills'];

        if (empty($name)) $errors['name'] = "Name is required.";
        if (!validateEmail($email)) $errors['email'] = "Invalid email address.";
        if (empty($skills)) $errors['skills'] = "Skills required.";

        if (empty($errors)) {
            $skillsArray = cleanSkills($skills);
            saveStudent($name, $email, $skillsArray);
            echo "<p>Student saved successfully!</p>";
            $name = $email = $skills = "";
        }
    } catch (Exception $e) {
        echo "<p class='error'>Error: ".$e->getMessage()."</p>";
    }
}
?>

<h2>Add Student Info</h2>
<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
    <span class="error"><?= $errors['name'] ?? '' ?></span>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
    <span class="error"><?= $errors['email'] ?? '' ?></span>

    <label>Skills (comma separated):</label>
    <input type="text" name="skills" value="<?= htmlspecialchars($skills) ?>">
    <span class="error"><?= $errors['skills'] ?? '' ?></span>

    <button type="submit">Save Student</button>
</form>

<?php include 'footer.php'; ?>
