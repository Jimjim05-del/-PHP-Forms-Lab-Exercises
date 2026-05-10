<!DOCTYPE html>
<html>
<body>
    <form method="post" action="">
        Password: <input type="password" name="password"><br><br>

        Hobbies:<br>
        <input type="checkbox" name="hobbies[]" value="Reading"> Reading
        <input type="checkbox" name="hobbies[]" value="Coding"> Coding
        <input type="checkbox" name="hobbies[]" value="Sports"> Sports<br><br>

        <input type="submit"> 
        <input type="reset" value="Clear Form">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "Password submitted but hidden for security.<br>";
        
        if (!empty($_POST['hobbies'])) {
            echo "Hobbies selected: ";
            foreach ($_POST['hobbies'] as $hobby) {
                echo htmlspecialchars($hobby) . " ";
            }
        }
    }
    ?>
</body>
</html>