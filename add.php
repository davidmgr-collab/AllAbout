<?php
include 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add user</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add user</h1>
    <div class="form-wrapper">
    <form action="action.php" method="POST">
        <label for="name">Name</label>
        <input type="text" name="name" placeholder="Enter your Names"><br><br>
         <label for="email">Email</label>
        <input type="email" name="email" placeholder="Enter your Email"><br><br>
         <label for="password">Password</label>
        <input type="pass" name="password" placeholder="Enter your Password"><br><br>
        <input type="submit" name="submit" value="Login" class="log" >
        <a href="index.php" class="cancel-btn">Cancel</a>

    </form>
    </div>
</body>
</html>