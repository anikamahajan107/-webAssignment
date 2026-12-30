
<?php
$conn = new mysqli("localhost", "root", "", "college");

if ($conn->connect_error) {
    die("Connection failed");
}

// Insert student
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare(
        "INSERT INTO students (name, email) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $name, $email);
    $stmt->execute();
}

// Delete student
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Update student
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare(
        "UPDATE students SET name=?, email=? WHERE id=?"
    );
    $stmt->bind_param("ssi", $name, $email, $id);
    $stmt->execute();
}
?>

<h2>Student Management System</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Student Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit" name="add">Add Student</button>
</form>

<h3>Student Records</h3>

<?php
$result = $conn->query("SELECT * FROM students");

while ($row = $result->fetch_assoc()) {
    echo $row['id'] . " - ";
    echo htmlspecialchars($row['name']) . " - ";
    echo htmlspecialchars($row['email']);

    echo " <a href='?delete=" . $row['id'] . "'>Delete</a>";

    echo "<br>";
}
?>

</body>
</html>
