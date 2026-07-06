<?php
session_start();

class main
{
    public function checkLogin()
    {
        if (!isset($_SESSION['username']) && !isset($_SESSION['fullname'])) {
            session_destroy();
            header('Location: login.php');
            exit();
        }
    }

    public function logout()
    {
        if (isset($_GET['logout'])) {
            session_destroy();
            header('Location: login.php');
            exit();
        }
    }

    public function getFullName()
    {
        return $_SESSION['fullname'];
    }

    public function getUsername()
    {
        return $_SESSION['username'];
    }
}

$obj = new main();

$obj->checkLogin();
$obj->logout();

$fullname = $obj->getFullName();
$username = $obj->getUsername();

$fullname = $_SESSION['fullname'];

$conn = mysqli_connect('localhost', 'root', 'toor', 'Raju');
if (!$conn) {
    die('DB Error: ' . mysqli_connect_error());
}

$id = $name = $dob = $gender = $email = $phone = $address = $course = $created_at = '';
$msg = '';
$show = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
    }

    if (isset($_POST['name']) && !empty($_POST['name'])) {
        $name = $_POST['name'];
    }

    if (isset($_POST['dob']) && !empty($_POST['dob'])) {
        $dob = $_POST['dob'];
    }

    if (isset($_POST['gender']) && !empty($_POST['gender'])) {
        $gender = $_POST['gender'];
    }

    if (isset($_POST['email']) && !empty($_POST['email'])) {
        $email = $_POST['email'];
    }

    if (isset($_POST['phone']) && !empty($_POST['phone'])) {
        $phone = $_POST['phone'];
    }

    if (isset($_POST['address']) && !empty($_POST['address'])) {
        $address = $_POST['address'];
    }

    if (isset($_POST['course']) && !empty($_POST['course'])) {
        $course = $_POST['course'];
    }

    if (isset($_POST['created_at']) && !empty($_POST['created_at'])) {
        $created_at = $_POST['created_at'];
    }

    if (!empty($created_at)) {
        $created_at = str_replace('T', ' ', $created_at);
        $created_at .= ':00';
    }

    if (isset($_POST['save'])) {
        $sql = 'INSERT INTO student_db
        (name, gender, dob, email, phone, address, course, created_at)
        VALUES
        (?,?,?,?,?,?,?,?)';

        $query = mysqli_query($conn, $sql);
        $stmt->bind_param('ssssssss', $name, $gender, $dob, $email, $phone, $address, $course, $created_at);

        if (!$query) {
            die('Insert Error: ' . mysqli_error($conn));
        }

        $msg = 'Record Added Successfully';
    }

    if (isset($_POST['update'])) {
        $sql = 'UPDATE student_db
SET name=?, gender=?, dob=?, email=?, phone=?, address=?, course=?, created_at=?
WHERE id=?';
$stmt->bind_param("ssssssssi", $name, $gender, $dob, $email, $phone, $address, $course, $created_at, $id);

        $query = mysqli_query($conn, $sql);

        if (!$query) {
            die('Update Error: ' . mysqli_error($conn));
        }

        header('location: ' . $_SERVER['PHP_SELF']);
        exit();
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM student_db WHERE id=?");
    header('location: ' . $_SERVER['PHP_SELF']);
    exit();
    $stmt->bind_param("i", $id);
}
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    $sql = "SELECT * FROM student_db WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = mysqli_fetch_assoc($result)) {
        $show = true;

        $id = $row['id'];
        $name = $row['name'];
        $dob = $row['dob'];
        $gender = $row['gender'];
        $email = $row['email'];
        $phone = $row['phone'];
        $address = $row['address'];
        $course = $row['course'];

        $created_at = str_replace(' ', 'T', substr($row['created_at'], 0, 16));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <style>
        body{
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 20px;
}

h2{
    color: #333;
}

a{
    text-decoration: none;
    color: #007bff;
}

a:hover{
    text-decoration: underline;
}

form{
    background: #fff;
    padding: 20px;
    border-radius: 5px;
    width: 500px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

input[type="text"],
input[type="email"],
input[type="date"],
input[type="datetime-local"],
select{
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

button{
    background-color: #28a745;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 4px;
    cursor: pointer;
}

button:hover{
    background-color: #218838;
}

p{
    color: green;
    font-weight: bold;
}

table{
    width: 100%;
    border-collapse: collapse;
    background: white;
}

table th{
    background-color: #343a40;
    color: white;
    padding: 10px;
}

table td{
    padding: 8px;
    text-align: center;
}

table tr:nth-child(even){
    background-color: #f2f2f2;
}

table tr:hover{
    background-color: #e9ecef;
}

hr{
    margin: 20px 0;
}
    </style>
</head>
<body>

<h2>Welcome, <?php echo $fullname; ?></h2>
<a href="?logout=1">Logout</a>

<hr>

<form method="POST">

    <input type="hidden" name="id" value="<?php echo $id; ?>">

    Name: <input type="text" name="name" value="<?php echo $name; ?>"><br><br>

    DOB: <input type="date" name="dob" value="<?php echo $dob; ?>"><br><br>

    Gender:
    <select name="gender">
        <option value="Male" <?php if ($gender == 'Male') echo 'selected'; ?>>Male</option>
        <option value="Female" <?php if ($gender == 'Female') echo 'selected'; ?>>Female</option>
    </select><br><br>

    Email: <input type="email" name="email" value="<?php echo $email; ?>"><br><br>

    Phone: <input type="text" name="phone" value="<?php echo $phone; ?>"><br><br>

    Address: <input type="text" name="address" value="<?php echo $address; ?>"><br><br>

    Course: <input type="text" name="course" value="<?php echo $course; ?>"><br><br>

    Created At: <input type="datetime-local" name="created_at" value="<?php echo $created_at; ?>"><br><br>

    <?php if ($show) { ?>
        <button name="update">Update</button>
    <?php } else { ?>
        <button name="save">Save</button>
    <?php } ?>

</form>

<p><?php echo $msg; ?></p>

<hr>


<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Gender</th>
    <th>DOB</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Course</th>
    <th>Created At</th>
    <th>Modify</th>
</tr>

<?php
$result = mysqli_query($conn, 'SELECT * FROM student_db');

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['gender']; ?></td>
    <td><?php echo $row['dob']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['address']; ?></td>
    <td><?php echo $row['course']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
    <td>
        <a href="?edit=<?php echo $row['id']; ?>">Edit</a> |
        <a href="?delete=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
