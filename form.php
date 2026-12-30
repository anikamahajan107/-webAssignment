
<!DOCTYPE html>
<html>
<head>
    <title>PHP Student Form</title>
</head>
<body>

    <h2>Student Registration Form</h2>

    <form method="POST" action="">
        Name:
        <input type="text" name="name">
        <br><br>

        Email:
        <input type="email" name="email">
        <br><br>

        <input type="submit" name="submit" value="Submit">
    </form>

    <?php
    if (isset($_POST['submit'])) {

        $name = trim($_POST['name']);
        $email = trim($_POST['email']);

        if (empty($name) || empty($email)) {
            echo "Please fill all fields.";
        }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Invalid email address.";
        }
        else {
            $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

            echo "<h3>Registration Successful!</h3>";
            echo "Name: " . $safeName . "<br>";
            echo "Email: " . $safeEmail;
        }
    }
    ?>

</body>
</html>
