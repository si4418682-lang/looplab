
<?php
include "config.php";

if(isset($_POST['register'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = md5($_POST['password']);
$course = $_POST['course'];

$sql = "INSERT INTO students(name,email,password,course)
VALUES('$name','$email','$password','$course')";

mysqli_query($conn,$sql);

header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>LoopLab Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container">
<a class="navbar-brand">LOOPLAB</a>
</div>
</nav>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card p-4">

<h3 class="text-center mb-4">Student Registration</h3>

<form method="POST">

<input class="form-control mb-3" type="text" name="name" placeholder="Full Name" required>

<input class="form-control mb-3" type="email" name="email" placeholder="Email" required>

<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>

<select class="form-control mb-3" name="course">

<option>AI Automation</option>
<option>Graphic Design</option>

</select>

<button class="btn btn-orange w-100" name="register">Register</button>

</form>

<p class="text-center mt-3">
Already registered? <a href="login.php">Login</a>
</p>

</div>

</div>

</div>

</div>

</body>
</html>
