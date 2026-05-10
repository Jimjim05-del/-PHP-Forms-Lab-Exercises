<!DOCTYPE html>
<html>
<body>
    <form method="post" action="">
        Name: <input type="text" name="name">
        <input type="submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'])) {
        echo "Hello, " . $_POST['name'];
    }
    ?>
</body>
</html>