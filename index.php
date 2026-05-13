<?php
include 'conn.php';
$query=mysqli_query($conn,"SELECT * FROM student");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <h1>Add user</h1>
   <a href="add.php">Add user</a> 
   <table border="2">
    <tr>
        <th>No.</th>
        <th>name</th>
        <th>email</th>
        <th>password</th>
        <th>action</th>
    </tr>
    <?php
    $No=1;
    while($user=mysqli_fetch_assoc($query)):
    ?>
    <tr>
        <td><?= $No++?></td>
        <td><?= $user['name']?></td>
        <td><?= $user['email']?></td>
        <td><?= $user['password']?></td>
        <td>
            <a href="edit.php?id=<?= $user['id']?>" class="btn-edit">Update</a>
            <a href="delete.php?id=<?= $user['id']?>" class="btn-delete">Delete</a>
        </td>
    </tr>
    <?php
    endwhile;
    ?>
   </table>
</body>
</html>