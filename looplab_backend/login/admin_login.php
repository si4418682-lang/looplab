
<?php
include "config.php";

if(isset($_POST['login'])){

$user = $_POST['username'];
$pass = md5($_POST['password']);

$sql = "SELECT * FROM admins WHERE username='$user' AND password='$pass'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

$_SESSION['admin'] = $user;

header("Location: admin_dashboard.php");

}else{
$error="Wrong login";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card p-4">

<h3 class="text-center mb-4">LoopLab Admin</h3>

<?php if(isset($error)){ ?>
<div class="alert alert-danger"><?php echo $error ?></div>
<?php } ?>

<form method="POST">

<input class="form-control mb-3" type="text" name="username" placeholder="Username">

<input class="form-control mb-3" type="password" name="password" placeholder="Password">

<button class="btn btn-orange w-100" name="login">Login</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>
