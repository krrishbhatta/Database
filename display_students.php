<?php
include "db_connect.php";

$sql = "SELECT * FROM record";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table border="1" cellpadding='5'>
        <thead>
            <tr>
                <th>SN</th>
                <th>Name</th>
                <th>Course</th>
                <TH>Email</TH>
                <th colspan="2">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $count = 1;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr >";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td> " . $row['name'] . "</td>";
                    echo "<td>" . $row['course'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td> <a href='edit.php?id={$row['id']}'>Edit</a> </td>";
                    echo "<td> <a href='display_students.php?id={$row['id']}'>Delete</a> </td>";
                    echo "</tr>";

                    $count++;
                }
            } else {
                echo "<tr>";
            }

            mysqli_close($conn);

            ?>
        </tbody>
    </table>
</body>

</html>