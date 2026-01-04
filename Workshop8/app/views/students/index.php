<!DOCTYPE html>
<html>
<body>

<h2>Student List</h2>
<a href="index.php?action=create">Add Student</a>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php foreach ($students as $s): ?>
<tr>
    <td><?= htmlspecialchars($s['name']) ?></td>
    <td><?= htmlspecialchars($s['email']) ?></td>
    <td><?= htmlspecialchars($s['course']) ?></td>
    <td>
        <a href="index.php?action=edit&id=<?= $s['id'] ?>">Edit</a>
        <a href="index.php?action=delete&id=<?= $s['id'] ?>"
           onclick="return confirm('Delete this student?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</body>
</html>
