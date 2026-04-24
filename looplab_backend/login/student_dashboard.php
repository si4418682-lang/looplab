<?php
include "config.php";

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
}

$id = $_SESSION['student_id'];

$student = mysqli_query($conn,"SELECT * FROM students WHERE id=$id");
$data = mysqli_fetch_assoc($student);

$course = $data['course'];

// Fetch classes sorted by nearest first
$classes = mysqli_query($conn,"
    SELECT * FROM classes 
    WHERE course='$course' 
    ORDER BY class_date ASC, start_time ASC
");

date_default_timezone_set('Asia/Kolkata');
$currentDateTime = date("Y-m-d H:i:s");
?>

<!DOCTYPE html>
<html>
<head>

<title>LoopLab Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0e0e0e;
    color:white;
    font-family: 'Segoe UI', sans-serif;
}

.navbar{
    background:black;
}

.btn-orange{
    background:#ff6b00;
    color:white;
}

.dashboard-box{
    background:#1a1a1a;
    padding:20px;
    border-radius:10px;
}

.class-card{
    background:#111;
    padding:15px;
    border-radius:10px;
    margin-bottom:15px;
    border-left:5px solid #ff6b00;
    transition:0.3s;
}

.class-card:hover{
    transform:translateY(-3px);
}

.status{
    font-size:12px;
    padding:4px 10px;
    border-radius:20px;
}

.upcoming{ background:#ffc107; color:black; }
.live{ background:#28a745; }
.completed{ background:#6c757d; }

/* Chatbot Icon */
#chatbot-icon{
    position:fixed;
    bottom:20px;
    right:20px;
    width:60px;
    height:60px;
    background:linear-gradient(135deg, #ff6b00, #ff8c42);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    box-shadow:0 10px 25px rgba(0,0,0,0.5);
    z-index:999;
    transition:0.3s;
}

#chatbot-icon:hover{
    transform:scale(1.1);
}

#chatbot-icon i{
    width:28px;
    height:28px;
    color:white;
}

/* Chatbox */
#chatbot-box{
    position:fixed;
    bottom:90px;
    right:20px;
    width:340px;
    height:460px;
    background:#121212;
    border-radius:16px;
    display:none;
    flex-direction:column;
    overflow:hidden;
    z-index:999;
    box-shadow:0 20px 60px rgba(0,0,0,0.6);
    border:1px solid rgba(255,255,255,0.05);
}

#chatbot-header{
    background:linear-gradient(135deg, #ff6b00, #ff8c42);
    padding:14px 16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-weight:600;
    font-size:15px;
}

#chatbot-header button{
    background:rgba(255,255,255,0.15);
    border:none;
    color:white;
    width:30px;
    height:30px;
    border-radius:8px;
    cursor:pointer;
}

#chatbot-body{
    flex:1;
    padding:12px;
    overflow-y:auto;
    display:flex;
    flex-direction:column;
    gap:8px;
}

.message{
    max-width:75%;
    padding:10px 12px;
    border-radius:12px;
    font-size:13px;
}

.user{
    align-self:flex-end;
    background:#ff6b00;
    color:white;
}

.bot{
    align-self:flex-start;
    background:#1f1f1f;
    color:#ddd;
}

#chatbot-footer{
    display:flex;
    padding:10px;
    background:#0e0e0e;
    gap:8px;
}

#chatbot-footer input{
    flex:1;
    border:none;
    padding:10px;
    border-radius:10px;
    background:#1a1a1a;
    color:white;
}

#chatbot-footer button{
    background:#ff6b00;
    border:none;
    padding:10px 14px;
    color:white;
    border-radius:10px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container">
<a class="navbar-brand">LOOPLAB Student</a>
<a href="logout.php" class="btn btn-orange">Logout</a>
</div>
</nav>

<div class="container mt-5">

<div class="dashboard-box mb-4">
<h3>Welcome <?php echo $data['name']; ?></h3>
<p><b>Course:</b> <?php echo $course; ?></p>
</div>

<div class="dashboard-box">

<h4 class="mb-4">Class Schedule</h4>

<?php while($row = mysqli_fetch_assoc($classes)){ 

    $classStart = $row['class_date'] . " " . $row['start_time'];
    $classEnd = $row['class_date'] . " " . $row['end_time'];

    // Determine status
    if($currentDateTime < $classStart){
        $status = "Upcoming";
        $statusClass = "upcoming";
    }
    elseif($currentDateTime >= $classStart && $currentDateTime <= $classEnd){
        $status = "Live";
        $statusClass = "live";
    }
    else{
        $status = "Completed";
        $statusClass = "completed";
    }

?>

<div class="class-card">

<div class="d-flex justify-content-between align-items-center">

<div>
<h5><?php echo $row['class_title']; ?></h5>
<p class="mb-1">
<?php echo date("d M Y", strtotime($row['class_date'])); ?>
</p>
<small>
<?php echo date("h:i A", strtotime($row['start_time'])); ?> - 
<?php echo date("h:i A", strtotime($row['end_time'])); ?>
</small>
</div>

<div>
<span class="status <?php echo $statusClass; ?>">
<?php echo $status; ?>
</span>
</div>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- Chatbot Icon -->
<div id="chatbot-icon">
    <i data-lucide="message-circle"></i>
</div>

<!-- Chatbot Box -->
<div id="chatbot-box">

    <div id="chatbot-header">
        <div>
    <strong>LoopLab AI</strong><br>
    <small style="font-size:11px; opacity:0.8;">Ask your course queries</small>
</div>
        <button onclick="toggleChat()">✖</button>
    </div>

    <div id="chatbot-body"></div>

    <div id="chatbot-footer">
        <input type="text" id="chat-input" placeholder="Ask something..." />
        <button onclick="sendMessage()">Send</button>
    </div>

</div>

<script>

const course = "<?php echo $course; ?>";

document.getElementById("chatbot-icon").onclick = toggleChat;

function toggleChat(){
    let box = document.getElementById("chatbot-box");
    box.style.display = (box.style.display === "flex") ? "none" : "flex";
    box.style.flexDirection = "column";
    let chatBody = document.getElementById("chatbot-body");

if(chatBody.innerHTML === ""){
    chatBody.innerHTML += `<div class="message bot">Hi 👋 I'm your LoopLab assistant. Ask anything about your course.</div>`;
}
}

// Send message
function sendMessage(){

    let input = document.getElementById("chat-input");
    let message = input.value.trim();

    if(message === "") return;

    let chatBody = document.getElementById("chatbot-body");

    chatBody.innerHTML += `<div class="message user">${message}</div>`;

    input.value = "";

    fetch("chatbot.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `message=${message}&course=${course}`
    })
    .then(res => res.text())
    .then(data => {
        chatBody.innerHTML += `<div class="message bot">${data}</div>`;
        chatBody.scrollTop = chatBody.scrollHeight;
    });

}

</script>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
lucide.createIcons();
</script>

</body>
</html>