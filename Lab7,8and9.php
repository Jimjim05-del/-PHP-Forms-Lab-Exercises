<!DOCTYPE html>
<html>
<body>
    <form method="post" action="">
        Gender:
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female<br><br>

        Course:
        <select name="course">
            <option value="Computer Science">Computer Science</option>
            <option value="Information Technology">Information Technology</option>
        </select><br><br>

        Message:<br>
        <textarea name="message" rows="5" cols="40"></textarea><br><br>

        <input type="submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['gender'])) echo "Gender: " . htmlspecialchars($_POST['gender']) . "<br>";
        if (isset($_POST['course'])) echo "Course: " . htmlspecialchars($_POST['course']) . "<br>";
        if (!empty($_POST['message'])) echo "Message: " . htmlspecialchars($_POST['message']) . "<br>";
    }
    ?>
</body>
</html>