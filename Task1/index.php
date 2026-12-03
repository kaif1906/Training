<?php

$name = "";
$email = "";
$phone = "";
$course = "";

$errors = [];
$success = false;

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $course = trim($_POST["course"]);

    if(empty($name)){
        $errors[] = "Student Name is Required";
    }

    if(empty($email)){
        $errors[] = "Email Address is Required";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Invalid Email address";
    }


    if(empty($phone)){
        $errors[] = "Phone Number is Required";
    }

    if(empty($course)){
        $errors[] = "Course Name is Required";
    }

    if(empty($errors)){
        $success = true;
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information Form</title>
</head>
<body>

    <h2>Student Information Form</h2>
    <form method="POST" action="">
        <label for="name">Student Name:</label>
        <input type="text" name="name" id = "name">
        <br><br>


        <label for="email">Email Address:</label>
        <input type="email" name="email" id = "email">
        <br><br>

        <label for="phone">Phone Number:</label>
        <input type="number" name="phone" id = "phone">
        <br><br>

        <label for="course">Course Name:</label>
        <input type="text" name="course" id = "course">
        <br><br>

        <button style='background: #3f1bef'  type="submit" >Submit</button>

    </form>


    <?php

        if(!empty($errors)){
            foreach($errors as $error){
                echo "<p style='color:red;'>$error<p/>";
            }
        }


        if($success){
            echo "<h3>Student Information Submitted SuccessFully!</h3>";

            echo "Student Name: " . htmlspecialchars($name) . "<br>";
            echo "Email: " . htmlspecialchars($email) . "<br>";
            echo "Phone: " . htmlspecialchars($phone) . "<br>";
            echo "Course: " . htmlspecialchars($course) . "<br>";
        }

    ?>

</body>
</html>


