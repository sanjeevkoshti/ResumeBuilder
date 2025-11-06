<?php
session_start();
// Backend PHP script to fetch all resume data from MySQL database
// Outputs JSON with all stored resume data including experiences, education, and skills.

// Database configuration - adjust as needed
$host = 'localhost';
$dbname = 'resume_db';
$user = 'root';
$password = '';
$user_id = $_SESSION['user_id'];

// Enable error reporting (for development only - disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    // Connect to MySQL with PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Fetch all resumes - here we fetch only one resume for demonstration,
    // or you can extend this to fetch multiple resumes if needed.
    // Assuming fetching the latest resume inserted.
    $stmt = $pdo->query("SELECT * FROM resumes WHERE id = $user_id ORDER BY created_at DESC LIMIT 1");
    $resume = $stmt->fetch(PDO::FETCH_ASSOC);
    // $stmt = $pdo->query("SELECT * FROM resumes ORDER BY created_at DESC LIMIT 1");
    // $resume = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$resume) {
        // No resume found
        echo json_encode([
            'success' => false,
            'message' => 'No resume data found',
        ]);
        exit;
    }

    $resumeId = $user_id;

    // Fetch related experiences
    $stmtExp = $pdo->prepare("SELECT job_title, company, DATE_FORMAT(start_date, '%Y-%m') AS startDate, DATE_FORMAT(end_date, '%Y-%m') AS endDate, location, job_description AS description FROM experiences WHERE resume_id = :resume_id ORDER BY start_date DESC, id DESC");
    $stmtExp->execute([':resume_id' => $resumeId]);
    $experiences = $stmtExp->fetchAll(PDO::FETCH_ASSOC);

    // Fetch related education
    $stmtEdu = $pdo->prepare("SELECT degree, institution, graduation_year AS gradYear_raw, gpa, location FROM educations WHERE resume_id = :resume_id ORDER BY graduation_year DESC, id DESC");
    $stmtEdu->execute([':resume_id' => $resumeId]);
    $educationRaw = $stmtEdu->fetchAll(PDO::FETCH_ASSOC);

    // Normalize gradYear field to string (some column named graduation_year)
    $education = [];
    foreach ($educationRaw as $edu) {
        $gradYear = $edu['gradYear_raw'] ?? null;
        if (!$gradYear && isset($edu['graduation_year'])) {
            $gradYear = $edu['graduation_year'];
        }
        $education[] = [
            'degree' => $edu['degree'],
            'institution' => $edu['institution'],
            'gradYear' => $gradYear ? (string)$gradYear : '',
            'gpa' => $edu['gpa'],
            'location' => $edu['location'],
        ];
    }

    // Fetch skills
    $stmtSkills = $pdo->prepare("SELECT skill FROM skills WHERE resume_id = :resume_id ORDER BY id ASC");
    $stmtSkills->execute([':resume_id' => $resumeId]);
    $skillsData = $stmtSkills->fetchAll(PDO::FETCH_COLUMN);
    // skillsData is an array of skill strings

    // Prepare final data object
    $response = [
        'success' => true,
        // Map columns from resumes table to expected keys in frontend
        'firstName' => $resume['first_name'],
        'lastName' => $resume['last_name'],
        'email' => $resume['email'],
        'phone' => $resume['phone'],
        'address' => $resume['address'],
        'linkedin' => $resume['linkedin'],
        'website' => $resume['website'],
        'summary' => $resume['summary'],
        'certifications' => $resume['certifications'],
        'languages' => $resume['languages'],
        'projects' => $resume['projects'],

        'skills' => $skillsData,
        'experience' => $experiences,
        'education' => $education,
    ];

    echo json_encode($response);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage(),
    ]);
    exit;
}
?>