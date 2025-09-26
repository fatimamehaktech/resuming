<?php
include("connection.php");

if(isset($_POST["signup"])){
    $studentname = $_POST["stuname"];
    $stufathername =$_POST["fathername"];
    $studentemail = $_POST["stuemail"];
    $studentpassword =$_POST["stupass"]; 
    $studentaddress= $_POST["addre"];
  
    $qry = "INSERT INTO `registration` (`ID`, `name`, `fathername`, `email`, `password`, `address`, `Time`) VALUES (NULL, '$studentname', '$stufathername', '$studentemail', '$studentpassword', '$studentaddress', current_timestamp())";


    $run = mysqli_query($conn, $qry);
    
    
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        #head{
            width: 300px;
            margin: auto;
        }
        #main{
            width: 300px;
            margin: auto;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <h1 id="head">Create Account</h1>
    <div id="main">
        <form action="registration.php" method="POST">
            Name: <input type="text" name="stuname"> <br><br>
            Father Name: <input type="text" name="fathername"> <br><br>
            Email: <input type="email" name="stuemail"> <br><br>
            Password: <input type="password" name="stupass"> <br><br>
            Address: <input type="text" name="addre"> <br><br>
            <input type="submit" value="SignUp" name="signup">
            <a href="login.php">SignIn</a>
        </form>
    </div>
</body>
</html>