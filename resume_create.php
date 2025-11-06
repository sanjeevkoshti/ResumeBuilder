<?php
session_start();
// Backend PHP code to handle resume form submission and store data in MySQL

// Database configuration - adjust as needed
$host = 'localhost';
$dbname = 'resume_db';
$user = 'root';
$password = '';
$user_id = $_SESSION['user_id'];

// Enable error reporting (for development only, disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    // Connect to MySQL with PDO
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    // Create tables if they do not exist
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS resumes (
        id INT  PRIMARY KEY,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        address VARCHAR(255) NULL,
        linkedin VARCHAR(255) NULL,
        website VARCHAR(255) NULL,
        summary TEXT NULL,
        certifications TEXT NULL,
        languages TEXT NULL,
        projects TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $pdo->exec("
    CREATE TABLE IF NOT EXISTS experiences (
        id INT AUTO_INCREMENT PRIMARY KEY,
        resume_id INT NOT NULL,
        job_title VARCHAR(255) NULL,
        company VARCHAR(255) NULL,
        start_date DATE NULL,
        end_date DATE NULL,
        location VARCHAR(255) NULL,
        job_description TEXT NULL,
        FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $pdo->exec("
    CREATE TABLE IF NOT EXISTS educations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        resume_id INT NOT NULL,
        degree VARCHAR(255) NULL,
        institution VARCHAR(255) NULL,
        graduation_year YEAR NULL,
        gpa DECIMAL(3,2) NULL,
        location VARCHAR(255) NULL,
        FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $pdo->exec("
    CREATE TABLE IF NOT EXISTS skills (
        id INT AUTO_INCREMENT PRIMARY KEY,
        resume_id INT NOT NULL,
        skill VARCHAR(255) NOT NULL,
        FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Handle POST JSON input
    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);

    if (!$data) {
        throw new Exception('Invalid JSON input');
    }

    // Validate required fields
    $required = ['firstName', 'lastName', 'email', 'phone'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    $stmt = $pdo->query("SELECT * FROM resumes WHERE id = $user_id ORDER BY created_at DESC LIMIT 1");
    $resume = $stmt->fetch(PDO::FETCH_ASSOC);
    if($resume){
        $stmt = $pdo->query("DELETE FROM resumes WHERE id = $user_id");
        $resume = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt = $pdo->query("DELETE FROM educations WHERE resume_id = $user_id");
        $resume = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt = $pdo->query("DELETE FROM experiences WHERE resume_id = $user_id");
        $resume = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt = $pdo->query("DELETE FROM skills WHERE resume_id = $user_id");
        $resume = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // Insert into resumes table
    $stmt = $pdo->prepare("INSERT INTO resumes 
        (id, first_name, last_name, email, phone, address, linkedin, website, summary, certifications, languages, projects) 
        VALUES (:id, :first_name, :last_name, :email, :phone, :address, :linkedin, :website, :summary, :certifications, :languages, :projects)");

    $stmt->execute([
        ':id' => $user_id,
        ':first_name' => $data['firstName'],
        ':last_name' => $data['lastName'],
        ':email' => $data['email'],
        ':phone' => $data['phone'],
        ':address' => $data['address'] ?? null,
        ':linkedin' => $data['linkedin'] ?? null,
        ':website' => $data['website'] ?? null,
        ':summary' => $data['summary'] ?? null,
        ':certifications' => $data['certifications'] ?? null,
        ':languages' => $data['languages'] ?? null,
        ':projects' => $data['projects'] ?? null,
    ]);

    $resumeId = $pdo->lastInsertId();

    // Insert experiences (variable count)
    foreach ($data as $key => $value) {
        // match keys like jobTitle1, company1, startDate1, etc.
        // We'll collect all experience indexes by scanning keys that start with jobTitle
        // Then for each index, insert a row.
    }
    // Find experience indexes:
    $experienceIndexes = [];
    foreach ($data as $k => $v) {
        if (preg_match('/^jobTitle(\d+)$/', $k, $matches)) {
            $experienceIndexes[] = (int)$matches[1];
        }
    }
    $experienceIndexes = array_unique($experienceIndexes);
    sort($experienceIndexes);

    $stmtExp = $pdo->prepare("INSERT INTO experiences (resume_id, job_title, company, start_date, end_date, location, job_description) 
        VALUES (:resume_id, :job_title, :company, :start_date, :end_date, :location, :job_description)");

    foreach ($experienceIndexes as $index) {
        // Parse dates from month input YYYY-MM
        $startDateRaw = $data['startDate'.$index] ?? null;
        $endDateRaw = $data['endDate'.$index] ?? null;

        $startDate = null;
        $endDate = null;
        if ($startDateRaw && preg_match('/^\d{4}-\d{2}$/', $startDateRaw)) {
            $startDate = $startDateRaw . '-01';
        }
        if ($endDateRaw && preg_match('/^\d{4}-\d{2}$/', $endDateRaw)) {
            $endDate = $endDateRaw . '-01';
        }

        $stmtExp->execute([
            ':resume_id' => $user_id,
            ':job_title' => $data['jobTitle'.$index] ?? null,
            ':company' => $data['company'.$index] ?? null,
            ':start_date' => $startDate,
            ':end_date' => $endDate,
            ':location' => $data['location'.$index] ?? null,
            ':job_description' => $data['jobDescription'.$index] ?? null,
        ]);
    }

    // Insert educations
    $educationIndexes = [];
    foreach ($data as $k => $v) {
        if (preg_match('/^degree(\d+)$/', $k, $matches)) {
            $educationIndexes[] = (int)$matches[1];
        }
    }
    $educationIndexes = array_unique($educationIndexes);
    sort($educationIndexes);

    $stmtEdu = $pdo->prepare("INSERT INTO educations (resume_id, degree, institution, graduation_year, gpa, location) 
        VALUES (:resume_id, :degree, :institution, :graduation_year, :gpa, :location)");

    foreach ($educationIndexes as $index) {
        $gradYearRaw = $data['gradYear'.$index] ?? null;
        $graduationYear = null;
        if ($gradYearRaw && preg_match('/^\d{4}$/', $gradYearRaw) && (int)$gradYearRaw >= 1950 && (int)$gradYearRaw <= 2030) {
            $graduationYear = $gradYearRaw;
        }
        $gpaRaw = $data['gpa'.$index] ?? null;
        $gpa = null;
        if ($gpaRaw !== null && is_numeric($gpaRaw)) {
            $gpaVal = (float)$gpaRaw;
            if ($gpaVal >= 0 && $gpaVal <= 10) {
                $gpa = $gpaVal;
            }
        }

        $stmtEdu->execute([
            ':resume_id' => $user_id,
            ':degree' => $data['degree'.$index] ?? null,
            ':institution' => $data['institution'.$index] ?? null,
            ':graduation_year' => $graduationYear,
            ':gpa' => $gpa,
            ':location' => $data['eduLocation'.$index] ?? null,
        ]);
    }

    // Insert skills
    if (!empty($data['skills']) && is_array($data['skills'])) {
        $stmtSkill = $pdo->prepare("INSERT INTO skills (resume_id, skill) VALUES (:resume_id, :skill)");
        foreach ($data['skills'] as $skill) {
            $skill = trim($skill);
            if ($skill !== '') {
                $stmtSkill->execute([
                    ':resume_id' => $user_id,
                    ':skill' => $skill,
                ]);
            }
        }
    }

    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Resume saved successfully',
        'resumeId' => $resumeId,
    ]);
    exit;

} catch (Exception $e) {
    // Return error response
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
    ]);
    exit;
}
?>