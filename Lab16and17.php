<!DOCTYPE html>
<html>
<body>
    <form method="post" action="">
        Age (18-99): <input type="number" name="age" required><br><br>
        <input type="submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $age = $_POST['age'];
        // Lab 16: Number Input Validation
        if (is_numeric($age) && $age >= 18 && $age <= 99) {
            echo "Valid age: " . htmlspecialchars($age);
        } else {
            echo "Error: Age must be a number between 18 and 99.";
        }
    }
    ?>
</body>
</html>