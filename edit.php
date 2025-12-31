<?php
include "db_connect.php";

if (isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    mysqli_query($conn, query:"UPDATE record 
    SET name='$name' , email='$email', phone = '$phone'
    where id= $id");
    mysqli_close($conn);
    header (header:"Location:view.php");
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Update Table</h2>
    <form action =""method ="post">
            <label for="firstName">First Name:</label>
        <input type="text" id="firstName" name="firstName" required><br>
        <label for="lastName">Last Name: </label>
        <input type="text" id="lastName" name="lastName" required><br>
        <label for="course">Course: </label>
        <input type="text" id="course" name="course" required><br>
        <label for="email">Email: </label>
        <input type="email" id="email" name="email" required><br>
        <label for="dob">Date of Birth: </label>
        <input type="date" id="dob" name="dob"><br>
        <label for="joining_date">Joining Date: </label>
        <input type="date" name="joining_date" id="joining_date"><br>
        
        <button type="submit" name="submit">Submit</button>
    </form>

</body>
</html>
