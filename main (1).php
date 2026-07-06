<?php
session_start();
if(isset($_SESSION['username']) && isset($_SESSION['fullname'])){
    $username =$_SESSION['username'];
    $fullname = $_SESSION['fullname'];
}else{
    session_destroy();
    header('location:login.php');
    exit();

}
if(isset($_GET['logout'])){
    session_destroy();
    header('location:login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>main page</title>
    <style>
        *{
    margin: 0;
    padding: 0;
    box-sizing: none;
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    
}
body{
   background: linear-gradient(115deg, #f9ce34, #ee2a7b, #6228d7);
   
}
.card{
    height: 300px;
    width: 300px;
    margin: 150px auto;
    text-align: center;
   background-color: linear-gradient(115deg, #f9ce34, #ee2a7b, #6228d7);;
    background-size: cover;
    overflow: hidden;
    background-position: center;
    background-repeat: no-repeat;
    border-radius: 10px;
    box-shadow: black 2px 2px 4px;

}
#logout{
    color: white;
   background-color: linear-gradient(115deg, #f9ce34, #ee2a7b, #6228d7);;
    border: none;
    border-radius: 2px;
    height: 30px;
    width: 50px;
    margin-top: 30px;

}
    </style>
</head>
<body>
    <div  class="card">
    <h1>Hello , <?php  echo $fullname; ?></h1>
    <br>
    <a href="?logout=1" id="logout">Logout</a>
    </div>
    <meta charset="UTF-8">
</body>
</html>