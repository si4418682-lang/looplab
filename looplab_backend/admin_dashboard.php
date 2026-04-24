<?php
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch students
$students = mysqli_query($conn, "SELECT * FROM students");

// Fetch new enrollment requests
$enrollments = mysqli_query($conn, "SELECT * FROM enrollments ORDER BY created_at DESC");

if (!$students || !$enrollments) {
    die(mysqli_error($conn));
}

// Fetch all batches
$batch_map = [];
$batches_all = mysqli_query($conn, "SELECT * FROM batches");

if (!$batches_all) {
    die("Query Failed: " . mysqli_error($conn));
}

while ($b = mysqli_fetch_assoc($batches_all)) {
    $batch_map[$b['course_name']][] = $b;
}

// FIXED COURSES (IMPORTANT)
$courses = [
    "AI Development",
    "AI Automation",
    "Graphic Design"
];

// FIXED BATCH NAMES
$batch_names = ["Batch 1", "Batch 2", "Batch 3"];
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #000;
        }

        .dashboard-box {
            background: #111;
            padding: 20px;
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 0 10px rgba(255, 165, 0, 0.1);
        }

        .navbar {
            background: #000;
        }

        .btn-warning {
            background: orange;
            border: none;
            color: #000;
            font-weight: 500;
        }

        .table {
            color: #fff;
        }

        select,
        input {
            background: #222 !important;
            color: #fff !important;
            border: 1px solid #444 !important;
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand">LOOPLAB Admin</a>
        </div>
    </nav>

    <div class="container mt-5">

        <!-- SUCCESS MESSAGE -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Updated successfully!</div>
        <?php endif; ?>

        <!-- ================= BATCH LINK MANAGEMENT ================= -->
        <div class="dashboard-box mb-4">
            <h3 class="mb-4">Manage Batch Links</h3>

            <?php foreach ($courses as $course): ?>

                <h5 class="mt-3"><?php echo $course; ?></h5>

                <div class="row g-3 mb-3">

                    <?php
                    $course_batches = $batch_map[$course] ?? [];

                    foreach ($batch_names as $bname) {

                        $found = null;

                        foreach ($course_batches as $b) {
                            if ($b['batch_name'] === $bname) {
                                $found = $b;
                                break;
                            }
                        }
                        ?>

                        <div class="col-md-4 col-12">

                            <form action="update_batch_link.php" method="POST">

                                <input type="hidden" name="batch_id" value="<?php echo $found['id'] ?? 0; ?>">

                                <div class="input-group">
                                    <span class="input-group-text"><?php echo $bname; ?></span>

                                    <input type="text" name="meet_link" class="form-control"
                                        placeholder="Paste Google Meet Link"
                                        value="<?php echo htmlspecialchars($found['meet_link'] ?? ''); ?>">

                                    <button type="submit" class="btn btn-warning">Save</button>
                                </div>

                            </form>

                        </div>

                    <?php } ?>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- ================= ENROLLMENT REQUESTS ================= -->
        <div class="dashboard-box mb-4">
            <h3 class="mb-4">New Enrollment Requests</h3>
            <div class="table-responsive">
                <table class="table table-hover table-dark">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($erow = mysqli_fetch_assoc($enrollments)) { ?>
                            <tr>
                                <td><?php echo $erow['id']; ?></td>
                                <td><?php echo htmlspecialchars($erow['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($erow['age']); ?></td>
                                <td><?php echo htmlspecialchars($erow['email']); ?></td>
                                <td><?php echo htmlspecialchars($erow['phone']); ?></td>
                                <td><?php echo htmlspecialchars($erow['course']); ?></td>
                                <td><?php echo date('d M, Y', strtotime($erow['created_at'])); ?></td>
                                <td>
                                    <a class="btn btn-outline-info btn-sm" href="mailto:<?php echo htmlspecialchars($erow['email']); ?>">Contact</a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (mysqli_num_rows($enrollments) == 0): ?>
                            <tr><td colspan="8" class="text-center text-white py-4">No new enrollment requests</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ================= STUDENT ASSIGNMENT ================= -->
        <div class="dashboard-box">

            <h3 class="mb-4">Assign Students to Batches</h3>

            <div class="table-responsive">
                <table class="table table-hover table-dark">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Batch</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($row = mysqli_fetch_assoc($students)) { ?>

                            <tr>

                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['course']); ?></td>

                                <td>
                                    <form action="assign_batch.php" method="POST" class="d-flex">
                                        <input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">

                                        <select name="batch_id" class="form-select form-select-sm me-2" required>

                                            <option value="">Select Batch</option>

                                            <?php
                                            $course_batches = $batch_map[$row['course']] ?? [];

                                            foreach ($course_batches as $b_row) {
                                                $selected = (!empty($row['batch_id']) && $row['batch_id'] == $b_row['id']) ? "selected" : "";
                                                echo "<option value='{$b_row['id']}' $selected>{$b_row['batch_name']}</option>";
                                            }
                                            ?>

                                        </select>

                                        <button type="submit" class="btn btn-success btn-sm">Assign</button>

                                    </form>
                                </td>

                                <td>
                                    <a class="btn btn-danger btn-sm" href="delete_student.php?id=<?php echo $row['id']; ?>">
                                        Delete
                                    </a>
                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>
            </div>

        </div>

        <p class="text-center mt-3 text-white">
            New student? <a href="register.php">Register</a>
        </p>

    </div>

</body>

</html>