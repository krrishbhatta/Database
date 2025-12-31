<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="insert.php" method="post">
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