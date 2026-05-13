<?php
include 'conn.php';
$query=mysqli_query($conn,"SELECT * FROM student");
$user=mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit user</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit user</h1>
    <div class="form-wrapper">
    <form action="action.php" method="POST" id= $id>
        <label for="name">Name</label>
        <input type="text" name="name" value="<?= $user['name']?>" placeholder="Edit your Names"><br><br>
         <label for="email">Email</label>
        <input type="email" name="email" value="<?= $user['email']?>" placeholder="Edit your Email"><br><br>
         <label for="password">Password</label>
        <input type="password" name="password" value="<?= $user['password']?>" placeholder="Edit your Password"><br><br>
        <input type="submit" name="submit" value="login" class="log">
        <a href="index.php" class="cancel-btn">Cancel</a>
    </form>
</div>
</body>
</html>