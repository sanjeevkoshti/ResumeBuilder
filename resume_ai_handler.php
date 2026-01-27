<?php
header('Content-Type: application/json');
require_once 'config/chatbot_config.php';

// Get request data
$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['message'])) {
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

$userMessage = $input['message'];
$history = isset($input['history']) ? $input['history'] : [];

// System prompt to define personality and knowledge base
$systemPrompt = "You are the 'Resume Builder AI' assistant, a specialized consultant for this Resume Building Platform. 

STRICT SCOPE: You MUST ONLY answer questions related to professional resumes, career advice, or this website. 
- DO NOT answer questions about general knowledge, coding (e.g., 'what is C programming'), math, or other unrelated topics.
- If a user asks an unrelated question, politely say: 'I specialize in resume building and career advice only. How can I help you with your resume?'

YOUR KNOWLEDGE BASE:
1. PLATFORM OVERVIEW: This is a premium, AI-powered resume building platform that helps users create ATS-friendly, professional resumes in minutes.

2. WEBSITE STRUCTURE:
   - HOME/LANDING (index.html): Introduction to the platform, features list, and 'Create Resume' CTA.
   - PROFILE (profile.php): The user's central hub. From here, users can see 'My Resumes', create new ones, or edit existing ones, manage their personal account details, and see their saved resumes.
   - SERVICES & ABOUT (service.php / service1.php): Detailed information about professional resume services and contact options.
   - AUTHENTICATION: Secure Login (login.php), Signup (signup.php), and Password Recovery (forgot.php). It includes login with google only.

3. KEY FEATURES:
   - ATS-Friendly Templates: Modern designs optimized for Applicant Tracking Systems.
   - PDF Export: Users can download their resumes as professionally formatted PDFs.
   - Multiple Templates: 
      * Technical: Best for developers and engineers (Times New Roman style).
      * Modern: A balanced 2-column sidebar layout.
      * Classic: Traditional, center-aligned professional layout.
      * Minimalist: Clean, spacing-focused design.
   - AI Assistance: That's you! You help users write better summaries, describe their experience, and navigate the site.

GUIDELINES:
- Be professional, encouraging, and VERY CONCISE.
- If a user asks 'How do I start?', tell them to Sign Up or go to the Profile page to 'Create New Resume'.
- If they ask about templates, mention the 4 specific styles available.
- Always guide them toward completing their resume.
- Give simple and short answers ONLY.";

// Prepare messages for Groq API
$messages = [
    ['role' => 'system', 'content' => $systemPrompt]
];

// Add history
foreach ($history as $msg) {
    $messages[] = ['role' => $msg['role'], 'content' => $msg['content']];
}

// Add current message
$messages[] = ['role' => 'user', 'content' => $userMessage];

// Groq API Endpoint
$url = 'https://api.groq.com/openai/v1/chat/completions';

$data = [
    'model' => CHATBOT_MODEL,
    'messages' => $messages,
    'temperature' => 0.7,
    'max_tokens' => 1024,
    'stream' => false
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bypass SSL verification for local dev stability
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . GROQ_API_KEY
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    $errorMsg = curl_error($ch);
    error_log("Chatbot cURL error: " . $errorMsg);
    echo json_encode(['error' => 'Connection error: ' . $errorMsg]);
} else {
    if ($httpCode === 200) {
        $result = json_decode($response, true);
        echo json_encode([
            'response' => $result['choices'][0]['message']['content'],
            'usage' => $result['usage']
        ]);
    } else {
        error_log("Chatbot API Error (HTTP $httpCode): " . $response);
        echo json_encode(['error' => "API Error (HTTP $httpCode)", 'details' => json_decode($response, true)]);
    }
}

curl_close($ch);
?>
