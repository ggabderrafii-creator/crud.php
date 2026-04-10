<?php
if(isset($_POST["submit"])){
    $name = $_POST["name"];
    file_put_contents("students.txt" , $name . "\n" , FILE_APPEND);

    header("Location:index.php");
}
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method ="POST">
    <input type="text" name="name" placeholder="enter student name" required>
    <button type="submit" name="submit">Enter</button>
    </form>
    
</body>
</html>
