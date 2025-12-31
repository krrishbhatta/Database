<?php

include("db_connect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = $_POST["name"];
    $lastName = $_POST["lastName"];
    $course = $_POST["course"];
    $email = $_POST["email"];
    $dob = $_POST["dob"];
    $joining_date = $_POST["joining_date"];

    $sql = "INSERT INTO students(first_name, last_name,course,email,dob,joining_date) VALUES ('$firstName', '$lastName','$course', '$email', '$dob', '$joining_date')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Student registered successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

mysqli_close($conn);

?>