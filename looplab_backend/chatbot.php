<?php
include "config.php";

$message = $_POST['message'];
$course = $_POST['course'];

// Add your Gemini API Key here
$apiKey = "AIzaSyDG8Tr5vld_3TfhWekZ2eqlg3j9oW_XFO8";
$apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

$looplabContext = "
About LoopLab:
- LoopLab is an AI Automation Career Accelerator focusing on building real, production-ready AI systems.
- Core philosophy: Real capability, technical validation. Capstone projects are manually reviewed by real engineers, not auto-graded. We have built 100+ systems.
- Programs Offered (3-Month Duration):
  1. AI Automation: Turn manual workflows into intelligent pipelines.
  2. AI Development: Build real-time decision engines and full-stack AI apps.
  3. Visual Design Systems: Create modern visual systems for AI-era brand identities.
- Certification Path: 01 Foundation -> 02 Systems -> 03 Capstone -> 04 Assessment -> Certified AI Developer.
- Upcoming Live Event: Master AI Development Live Webinar on 28 Feb 2026 (2 Hours). Limited seats, Price: ₹1,999.
- Contact: We reply within 24 hours.
";

$systemInstruction = "You are the LoopLab AI Assistant. The user is a student currently enrolled in the '$course' course. 
$looplabContext
Your Instructions:
1. ONLY answer queries related to LoopLab, the student's '$course' course, class schedules, or AI automation.
2. Use the provided LoopLab facts to answer questions accurately. Do not make up dummy facts about LoopLab's pricing, courses, or events not listed.
3. If the user asks anything outside of these topics (e.g., general knowledge, recipes), politely decline and steer the conversation back to their course and LoopLab. Keep your answers concise, friendly, and professional.";

$data = [
    "systemInstruction" => [
        "parts" => [
            ["text" => $systemInstruction]
        ]
    ],
    "contents" => [
        [
            "parts" => [
                ["text" => $message]
            ]
        ]
    ],
    "generationConfig" => [
        "temperature" => 0.2
    ]
];

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

$responseData = json_decode($response, true);

if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
    $reply = $responseData['candidates'][0]['content']['parts'][0]['text'];
    
    // Basic Markdown to HTML conversion for the chatbot UI
    $reply = htmlspecialchars($reply);
    $reply = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $reply);
    $reply = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $reply);
    
    echo nl2br($reply);
} else {
    // Log the actual error for the developer
    error_log("Gemini API Error: " . $response);
    echo "Sorry, I am having trouble connecting to the AI system right now. Please tell the administrator to check the API configuration.";
}
?>