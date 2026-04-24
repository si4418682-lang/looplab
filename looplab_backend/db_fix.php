<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "looplab_db");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$queries = [
    "CREATE TABLE IF NOT EXISTS batches (
        id INT AUTO_INCREMENT PRIMARY KEY,
        course_name VARCHAR(100),
        batch_name VARCHAR(50),
        meet_link TEXT
    )",
    "ALTER TABLE students ADD COLUMN IF NOT EXISTS batch_id INT NULL"
];

foreach ($queries as $q) {
    if(!mysqli_query($conn, $q)) {
        echo "Error: " . mysqli_error($conn) . "\n";
    }
}

$courses = ['AI Development', 'AI Automation', 'Graphic Design'];
$batches = ['Batch 1', 'Batch 2', 'Batch 3'];

foreach ($courses as $c) {
    foreach ($batches as $b) {
        $check = mysqli_query($conn, "SELECT id FROM batches WHERE course_name='$c' AND batch_name='$b'");
        if(mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO batches (course_name, batch_name, meet_link) VALUES ('$c', '$b', '')");
        }
    }
}
echo "Database setup fixed.";
?>
