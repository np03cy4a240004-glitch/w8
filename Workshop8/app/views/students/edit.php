<!DOCTYPE html>
<html>
<body>

<h2>Edit Student</h2>

<form method="POST" action="index.php?action=update">
    <input type="hidden" name="id" value="<?= $student['id'] ?>">

    Name:
    <input type="text" name="name"
        value="<?= htmlspecialchars($student['name']) ?>" required><br><br>

    Email:
    <input type="email" name="email"
        value="<?= htmlspecialchars($student['email']) ?>" required><br><br>

    Course:
    <input type="text" name="course"
        value="<?= htmlspecialchars($student['course']) ?>" required><br><br>

    <button type="submit">Update</button>
</form>

<a href="index.php">Back</a>

</body>
</html>
