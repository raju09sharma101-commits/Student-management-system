<?php
session_start();

class login{
    private $conn;

    public function __construct(){
        $this->conn = new mysqli('localhost', 'root', 'toor', 'Raju');
        if ($this->conn->connect_error) {
            die('Connection Failed: ' . $this->conn->connect_error);
        }
    }

    public function checklogin($login, $password){
        $sql = 'SELECT * FROM users WHERE username=? OR email=?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ss', $login, $login);
        $stmt->execute();

        $query = $stmt->get_result();
        if ($query->num_rows == 1) {
            $data = $query->fetch_assoc();
            if (password_verify($password, $data['password'])) {
                $_SESSION['user_id'] = $data['user_id'];
                $_SESSION['fullname'] = $data['fullname'];
                $_SESSION['username'] = $data['username'];
                header('location: student-info.php');
                exit();
            } else {
                return 'Password is incorrect';
            }
        } else {
            return 'Username/Email not found';
        }
    }
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $obj = new login();
    $msg = $obj->checklogin($login, $password);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
 @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap'); 

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Roboto', sans-serif;
}
body{
   background: linear-gradient(115deg, #f9ce34, #ee2a7b, #6228d7);
   background-repeat: no-repeat;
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
     margin-top: 20px;
    /* padding-top: 20px;  */
    border: none;
      height: 30px;
    width: 250px;
    border-radius: 5px;
    border: none;
    color: white;
    background-color: rgb(113, 47, 235);
}
#password{
    height: 30px;
    width: 250px;
    border-radius: 5px;
    border: none;
    color: white;
    background-color: rgb(113, 47, 235);

}
    </style>
</head>
<body>
    <div class="text">
          
    </div>
<div class="card">
    <h2>Welcome Admine</h2>
    <form action="" method="POST">
      <label for="">Username/email :</label>
      <input type="text" placeholder="username/email" name="login" id="email">
      <br><br>
      <label for="">Password :</label>
      <input type="password" name="password" id="password" placeholder="password">
      <br><br>
      <input type="submit" value="Login" id="login" >
      <input type="reset" id="reset">
    </form>
  <br>
  <a href="sign-up.php">SignUp</a>

  
    <p><?php echo $msg; ?></p>
    <br><br>
    </div>
</body>
</html>