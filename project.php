<?php
$name = $email = $gender = $course = $message = "";
$nameErr = $emailErr = $genderErr = $courseErr = "";
$hobbies = [];
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isValid = true;

    if (empty($_POST["name"])) {
        $nameErr = "Name is required"; $isValid = false;
    } else { $name = htmlspecialchars($_POST["name"]); }

    if (empty($_POST["email"])) {
        $emailErr = "Email is required"; $isValid = false;
    } else {
        $email = htmlspecialchars($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format"; $isValid = false;
        }
    }

    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required"; $isValid = false;
    } else { $gender = htmlspecialchars($_POST["gender"]); }

    if (empty($_POST["course"])) {
        $courseErr = "Course selection is required"; $isValid = false;
    } else { $course = htmlspecialchars($_POST["course"]); }

    if (!empty($_POST["hobbies"])) { $hobbies = $_POST["hobbies"]; }
    if (!empty($_POST["message"])) { $message = htmlspecialchars($_POST["message"]); }

    if ($isValid) {
        $successMessage = "<h3>Registration Successful!</h3>";
        $successMessage .= "Name: $name <br> Email: $email <br> Gender: $gender <br> Course: $course <br> Hobbies: ";
        $successMessage .= !empty($hobbies) ? implode(", ", array_map('htmlspecialchars', $hobbies)) : "None";
        $successMessage .= "<br> Message: $message <br>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><style> .error { color: red; } </style></head>
<body>
<h2>Student Registration Form</h2>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">  
    Name: <input type="text" name="name" value="<?php echo $name;?>">
    <span class="error">* <?php echo $nameErr;?></span><br><br>
    
    Email: <input type="text" name="email" value="<?php echo $email;?>">
    <span class="error">* <?php echo $emailErr;?></span><br><br>
    
    Gender:
    <input type="radio" name="gender" <?php if (isset($gender) && $gender=="Female") echo "checked";?> value="Female">Female
    <input type="radio" name="gender" <?php if (isset($gender) && $gender=="Male") echo "checked";?> value="Male">Male
    <span class="error">* <?php echo $genderErr;?></span><br><br>

    Course:
    <select name="course">
        <option value="">Select a Course</option>
        <option value="Computer Science" <?php if($course=="Computer Science") echo "selected"; ?>>Computer Science</option>
        <option value="Information Technology" <?php if($course=="Information Technology") echo "selected"; ?>>Information Technology</option>
    </select>
    <span class="error">* <?php echo $courseErr;?></span><br><br>

    Hobbies:
    <input type="checkbox" name="hobbies[]" value="Reading" <?php if(in_array("Reading", $hobbies)) echo "checked"; ?>> Reading
    <input type="checkbox" name="hobbies[]" value="Coding" <?php if(in_array("Coding", $hobbies)) echo "checked"; ?>> Coding<br><br>

    Message:<br><textarea name="message" rows="5" cols="40"><?php echo $message;?></textarea><br><br>
    <input type="submit" name="submit" value="Register">
</form>

<?php echo $successMessage; ?>
</body>
</html>