<?php
session_start();

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

header('Content-Type: application/json');

require_once 'config/database.php';

try {
    $pdo = Database::getInstance()->getConnection();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if a specific resume ID is requested
    $resumeId = $_GET['id'] ?? null;
    
    if ($resumeId) {
        // Fetch specific resume by ID (must belong to the user)
        $stmt = $pdo->prepare("SELECT * FROM resumes WHERE id = ? AND user_id = ? LIMIT 1");
        $stmt->execute([$resumeId, $user_id]);
        $resume = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        // Fetch the latest resume for the user
        $stmt = $pdo->prepare("SELECT * FROM resumes WHERE user_id = ? ORDER BY updated_at DESC, created_at DESC LIMIT 1");
        $stmt->execute([$user_id]);
        $resume = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$resume) {
        echo json_encode([
            'success' => false,
            'message' => 'No resume data found',
        ]);
        exit;
    }

    $fetchedResumeId = $resume['id'];

    // Fetch related experiences
    $stmtExp = $pdo->prepare("SELECT job_title, company, DATE_FORMAT(start_date, '%Y-%m-%d') AS start_date, DATE_FORMAT(end_date, '%Y-%m-%d') AS end_date, location, job_description FROM experiences WHERE resume_id = :resume_id ORDER BY start_date DESC, id DESC");
    $stmtExp->execute([':resume_id' => $fetchedResumeId]);
    $experiencesRaw = $stmtExp->fetchAll(PDO::FETCH_ASSOC);
    $experiences = [];
    foreach ($experiencesRaw as $exp) {
        $experiences[] = array_merge($exp, [
            'jobTitle' => $exp['job_title'],
            'startDate' => $exp['start_date'],
            'endDate' => $exp['end_date'],
            'description' => $exp['job_description'],
            'jobDescription' => $exp['job_description'],
        ]);
    }

    // Fetch related education
    $stmtEdu = $pdo->prepare("SELECT degree, institution, start_year, graduation_year, gpa, location, description FROM educations WHERE resume_id = :resume_id ORDER BY graduation_year DESC, id DESC");
    $stmtEdu->execute([':resume_id' => $fetchedResumeId]);
    $educationRaw = $stmtEdu->fetchAll(PDO::FETCH_ASSOC);

    $education = [];
    foreach ($educationRaw as $edu) {
        $education[] = [
            'degree' => $edu['degree'],
            'institution' => $edu['institution'],
            'start_year' => $edu['start_year'] ? (string)$edu['start_year'] : '',
            'startYear' => $edu['start_year'] ? (string)$edu['start_year'] : '',
            'gradYear' => $edu['graduation_year'] ? (string)$edu['graduation_year'] : '',
            'graduation_year' => $edu['graduation_year'] ? (string)$edu['graduation_year'] : '',
            'graduationYear' => $edu['graduation_year'] ? (string)$edu['graduation_year'] : '',
            'gpa' => $edu['gpa'],
            'location' => $edu['location'],
            'description' => $edu['description'],
        ];
    }

    // Fetch skills with category
    $stmtSkills = $pdo->prepare("SELECT skill, category FROM skills WHERE resume_id = :resume_id ORDER BY category, id ASC");
    $stmtSkills->execute([':resume_id' => $fetchedResumeId]);
    $skillsRaw = $stmtSkills->fetchAll(PDO::FETCH_ASSOC);
    
    // Group skills by category
    $skillsData = [];
    foreach ($skillsRaw as $row) {
        $category = $row['category'] ?? 'Soft Skills';
        if (!isset($skillsData[$category])) {
            $skillsData[$category] = [];
        }
        $skillsData[$category][] = $row['skill'];
    }

    // Fetch certifications
    $stmtCerts = $pdo->prepare("SELECT name, issued_by, url, DATE_FORMAT(issue_date, '%Y-%m') AS issue_date, description FROM certifications WHERE resume_id = :resume_id ORDER BY issue_date DESC, id DESC");
    $stmtCerts->execute([':resume_id' => $fetchedResumeId]);
    $certsRaw = $stmtCerts->fetchAll(PDO::FETCH_ASSOC);
    $certifications = [];
    foreach ($certsRaw as $cert) {
        $certifications[] = array_merge($cert, [
            'issuedBy' => $cert['issued_by'],
            'issueDate' => $cert['issue_date'],
        ]);
    }

    // Fetch languages
    $stmtLangs = $pdo->prepare("SELECT language, proficiency FROM resume_languages WHERE resume_id = :resume_id ORDER BY id ASC");
    $stmtLangs->execute([':resume_id' => $fetchedResumeId]);
    $languages = $stmtLangs->fetchAll(PDO::FETCH_ASSOC);

    // Fetch projects
    $stmtProjs = $pdo->prepare("SELECT name, hosted_url, description, tech_stack, github_url FROM projects WHERE resume_id = :resume_id ORDER BY id ASC");
    $stmtProjs->execute([':resume_id' => $fetchedResumeId]);
    $projectsRaw = $stmtProjs->fetchAll(PDO::FETCH_ASSOC);
    $projects = [];
    foreach ($projectsRaw as $proj) {
        $projects[] = array_merge($proj, [
            'hostedUrl' => $proj['hosted_url'],
            'githubUrl' => $proj['github_url'],
            'techStack' => $proj['tech_stack'],
        ]);
    }

    // Prepare final data object
    $response = [
        'success' => true,
        'id' => $resume['id'],
        'resume_title' => $resume['resume_title'] ?? 'Untitled Resume',
        'first_name' => $resume['first_name'],
        'last_name' => $resume['last_name'],
        'firstName' => $resume['first_name'],
        'lastName' => $resume['last_name'],
        'email' => $resume['email'],
        'phone' => $resume['phone'],
        'address' => $resume['address'],
        'linkedin' => $resume['linkedin'],
        'website' => $resume['website'],
        'github_url' => $resume['github_url'],
        'githubUrl' => $resume['github_url'],
        'summary' => $resume['summary'],
        'certifications' => $certifications,
        'languages' => $languages,
        'projects' => $projects,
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