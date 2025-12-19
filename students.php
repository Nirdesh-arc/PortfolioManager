<?php
include 'header.php';

if (file_exists('students.txt')) {
    $students = file('students.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
} else {
    $students = [];
}
?>

<h2>Students List</h2>
<?php if (empty($students)): ?>
    <p>No students added yet.</p>
<?php else: ?>
    <table border="1" cellpadding="5" cellspacing="0" style="width:100%">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Skills</th>
        </tr>
        <?php foreach ($students as $student): 
            list($name, $email, $skills) = explode('|', $student);
            $skillsArray = explode(',', $skills);
        ?>
        <tr>
            <td><?= htmlspecialchars($name) ?></td>
            <td><?= htmlspecialchars($email) ?></td>
            <td>
                <ul>
                    <?php foreach ($skillsArray as $skill): ?>
                        <li><?= htmlspecialchars($skill) ?></li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php include 'footer.php'; ?>
