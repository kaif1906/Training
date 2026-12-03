<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php

$students = [
    [
        "name" => "kaif",
        "age" => 25,
        "email" => "kaif@gmail.com",
        "phone" => 972118877
    ],
    [
        "name" => "Hassan",
        "age" => 17,
        "email" => "hassan@gmail.com",
        "phone" => 857946121
    ],
    [
        "name" => "Ankit",
        "age" => 31,
        "email" => "ankit@gmail.com",
        "phone" => 879458214
    ],
    [
        "name" => "Raja",
        "age" => 23,
        "email" => "raja@gmail.com",
        "phone" => 7854956135
    ],
    [
        "name" => "Harshit",
        "age" => 19,
        "email" => "harshit@gmail.com",
        "phone" => 8975246633
    ]
]

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 2</title>
</head>
<body>

<?php

   echo "<h2>All Students Information</h2>";
   foreach($students as $student){
    echo "<p>";
    echo "Name: ". $student["name"]. "<br>";
    echo "Age: ". $student["age"]. "<br>";
    echo "Email: ". $student["email"]. "<br>";
    echo "Phone: ". $student["phone"]. "<br>";
   }


   echo "<h2>Students whose age is greater than 20</h2>";

   foreach($students as $student){
    if($student["age"]>20){
    echo "<p>";
    echo "Name: ". $student["name"]. "<br>";
    echo "Age: ". $student["age"]. "<br>";
    echo "Email: ". $student["email"]. "<br>";
    echo "Phone: ". $student["phone"]. "<br>";
    }
   }

   $count = 0;
   echo "<h2>Total Number Of Students</h2>";
   foreach($students as $student){
    $count++;
   }

   echo "Total: ". $count. " Students";



    


?>
    
</body>
</html>