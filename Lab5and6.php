<!DOCTYPE html>
<html>
<body>
    <h3>Lab 5 & 6: XSS and Email Validation</h3>
    <form method="post" action="">
        Name: <input type="text" name="name"><br><br>
        Email: <input type="text" name="email"><br><br>
        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Lab 5: Prevent XSS
        $name = htmlspecialchars($_POST['name']);
        // Lab 6: Email Validation
        $email = htmlspecialchars($_POST['email']);

        echo "<br>Name: " . $name . "<br>";

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<span style='color:red;'>Invalid email format</span>";
        } else {
            echo "Email: " . $email;
        }
    }
    ?>
</body>
</html>