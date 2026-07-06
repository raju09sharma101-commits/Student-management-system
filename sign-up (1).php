<?php

class Register
{
    private $conn;
    public $msg = "";

    public function __construct()
    {
        $this->conn = new mysqli("localhost", "root", "toor", "Raju");

        if ($this->conn->connect_error) {
            die("Connection Failed : " . $this->conn->connect_error);
        }
    }

    public function createAccount()
    {
        if ($_SERVER['REQUEST_METHOD'] != "POST") {
            return;
        }

        if (empty($_POST['fullname'])) {
            $this->msg = "Please Enter Fullname";
            return;
        }

        if (empty($_POST['username'])) {
            $this->msg = "Please Enter Username";
            return;
        }

        if (empty($_POST['gender'])) {
            $this->msg = "Please Select a Gender";
            return;
        }

        if (empty($_POST['email'])) {
            $this->msg = "Please Enter Email";
            return;
        }

        if (empty($_POST['password'])) {
            $this->msg = "Please Enter Password";
            return;
        }

        $fullname = $_POST['fullname'];
        $username = $_POST['username'];
        $gender   = $_POST['gender'];
        $email    = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

       
        $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $data = $result->fetch_assoc();

            if ($data['username'] == $username) {
                $this->msg = "Username Already Taken";
            } else {
                $this->msg = "Email Already Registered";
            }

            return;
        }

       
        $sql = "INSERT INTO users(fullname, username, gender, email, password)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $fullname, $username, $gender, $email, $password);

        if ($stmt->execute()) {
            $this->msg = "Account Created";
        } else {
            $this->msg = "Something Went Wrong";
        }
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}

$register = new Register();
$register->createAccount();

$msg = $register->msg;

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
*{
    margin: 0;
    padding: 0;
    box-sizing: none;
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    
}
body{
   background: linear-gradient(115deg, #f9ce34, #ee2a7b, #6228d7);
   background-repeat: no-repeat;
   /* color:white; */
}
.card{
    height: 300px;
    width: 300px;
    margin: 150px auto;
    text-align: center;
   background-color: #94d2bd;
    background-size: cover;
    overflow: hidden;
    background-position: center;
    background-repeat: no-repeat;
    border-radius: 10px;
    box-shadow: black 2px 2px 4px;

}
#login{
    color: white;
    background-color: rgb(0, 98, 255);
    border: none;
    border-radius: 2px;
    height: 30px;
    width: 50px;
    margin-top: 30px;

}
#reset{
    color: white;
    background-color: rgb(255, 55, 0);
    border: none;
    border-radius: 2px;
   height: 30px;
    width: 50px;
    margin-top: 30px;
}
#email{
    margin-top: 5px;
    border: none;
    height: 35px;
    width: 250px;
    border-radius: 5px;
    color: white;
    background-color: rgb(113, 47, 235);
}
#password{
    height: 35px;
    width: 250px;
    border-radius: 5px;
    border: none;
    color: white;
    background-color: rgb(113, 47, 235);

}
#username{
       margin-top: 5px;
    border: none;
    height: 35px;
    width: 250px;
    border-radius: 5px;
    color: white;
    background-color: rgb(113, 47, 235);
}
#fullname{
      margin-top: 5px;
    border: none;
    height: 35px;
    width: 250px;
    border-radius: 5px;
    color: white;
    background-color: rgb(113, 47, 235);
}
#gender{
      margin-top: 5px;
    border: none;
    height: 20px;
     border-radius: 5px;
    color: white;
    background-color: rgb(113, 47, 235);
}






    </style>
</head>
<body>
<div class="card">
    <form action="" method="POST">
        <!-- <label for="">Fullname : </label> -->
        <input type="text" name="fullname" id="fullname" placeholder="fullname">

        

        <!-- <label for="">Username : </label> -->
        <input type="text" placeholder="username" name="username" id="username">

        <br>

        <label for="">Gender : </label>
        <select name="gender" id="gender">
            <option value="">Choose</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <br>

        <!-- <label for="">Email : </label> -->
        <input type="email" name="email" id="email" placeholder="email">

        <br><br>

        <!-- <label for="">Password : </label> -->
        <input type="password" name="password" id="password" placeholder="password">

        
        
        <input type="submit" value="SignUp" id="login">
        <input type="reset" id="reset">
    </form>
  
  <a href="login.php">Login</a>

  
    <p><?php echo $msg; ?></p>
    <br><br>
    </div>
</body>
</html>