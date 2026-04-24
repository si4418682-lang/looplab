
<?php
include "config.php";

if(!isset($_SESSION['admin'])){
header("Location: admin_login.php");
}

$students = mysqli_query($conn,"SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container">
<a class="navbar-brand">LOOPLAB Admin</a>
</div>
</nav>

<div class="container mt-5">

<div class="dashboard-box">

<h3 class="mb-4">Registered Students</h3>

<table class="table table-hover">

<thead>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($students)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>

<td>
<a class="btn btn-danger btn-sm" href="delete_student.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
<p class="text-center mt-3">
New student? <a href="register.php">Register</a>
</p>
</div>

</body>
</html>
