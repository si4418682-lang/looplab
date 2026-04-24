<?php
include "config.php";

$message = strtolower($_POST['message']);
$course = $_POST['course'];

// Simple logic (you can improve later with AI API)

if(strpos($message, "class") !== false){
    echo "Your upcoming classes are shown on your dashboard.";
}
elseif(strpos($message, "time") !== false){
    echo "Check class schedule section for timings.";
}
elseif(strpos($message, "course") !== false){
    echo "You are enrolled in: " . $course;
}
elseif(strpos($message, "help") !== false){
    echo "You can ask about classes, course, or schedule.";
}
else{
    echo "I am your LoopLab assistant. Ask course-related queries.";
}
?>