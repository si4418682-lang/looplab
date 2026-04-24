
<?php
include "config.php";

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM students WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

$row = mysqli_fetch_assoc($result);

$_SESSION['student_id'] = $row['id'];

header("Location: student_dashboard.php");

}else{
$error="Invalid login";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>LoopLab Login</title>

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

<h3 class="text-center mb-4">Student Login</h3>

<?php if(isset($error)){ ?>
<div class="alert alert-danger"><?php echo $error ?></div>
<?php } ?>

<form method="POST">

<input class="form-control mb-3" type="email" name="email" placeholder="Email">

<input class="form-control mb-3" type="password" name="password" placeholder="Password">

<button class="btn btn-orange w-100" name="login">Login</button>

</form>



</div>

</div>

</div>

</div>

</body>
</html>
