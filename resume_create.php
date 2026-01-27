<?php
session_start();

$host = 'localhost';
$dbname = 'airesume';
$user = 'root';
$password = '';
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

require_once 'config/database.php';

try {
    // Correctly get the PDO connection from the Singleton
    $pdo = Database::getInstance()->getConnection();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if expected tables exist
    try {
        $pdo->query("SELECT 1 FROM resumes LIMIT 1");
    } catch (PDOException $e) {
        throw new Exception("Database schema is missing 'resumes' table. Please run init_db_unified.php.");
    }

    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);

    if (!$data) {
        throw new Exception('Invalid JSON input');
    }

    $required = ['firstName', 'lastName', 'email', 'phone'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    // Get resume title or generate default
    $resumeTitle = $data['resumeTitle'] ?? ($data['firstName'] . "'s Resume");

    // Check if we're updating an existing resume
    $existingResumeId = $data['resumeId'] ?? null;
    
    if ($existingResumeId) {
        // Verify the resume belongs to this user
        // Unified schema uses 'id'
        $checkStmt = $pdo->prepare("SELECT id FROM resumes WHERE id = ? AND user_id = ?");
        $checkStmt->execute([$existingResumeId, $user_id]);
        if (!$checkStmt->fetch()) {
            throw new Exception('Resume not found or access denied');
        }
        
        // Delete old related data
        $pdo->prepare("DELETE FROM experiences WHERE resume_id = ?")->execute([$existingResumeId]);
        $pdo->prepare("DELETE FROM educations WHERE resume_id = ?")->execute([$existingResumeId]);
        $pdo->prepare("DELETE FROM skills WHERE resume_id = ?")->execute([$existingResumeId]);
        $pdo->prepare("DELETE FROM certifications WHERE resume_id = ?")->execute([$existingResumeId]);
        $pdo->prepare("DELETE FROM resume_languages WHERE resume_id = ?")->execute([$existingResumeId]);
        $pdo->prepare("DELETE FROM projects WHERE resume_id = ?")->execute([$existingResumeId]);
        
        // Update existing resume
        $stmt = $pdo->prepare("UPDATE resumes SET 
            resume_title = :resume_title,
            first_name = :first_name, 
            last_name = :last_name, 
            email = :email, 
            phone = :phone, 
            address = :address, 
            linkedin = :linkedin, 
            website = :website, 
            github_url = :github_url,
            summary = :summary
            WHERE id = :id AND user_id = :user_id");

        $stmt->execute([
            ':id' => $existingResumeId,
            ':user_id' => $user_id,
            ':resume_title' => $resumeTitle,
            ':first_name' => $data['firstName'],
            ':last_name' => $data['lastName'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':address' => $data['address'] ?? null,
            ':linkedin' => $data['linkedin'] ?? null,
            ':website' => $data['website'] ?? null,
            ':github_url' => $data['github_url'] ?? null,
            ':summary' => $data['summary'] ?? null,
        ]);
        
        $resumeId = $existingResumeId;
    } else {
        // Create new resume
        $stmt = $pdo->prepare("INSERT INTO resumes 
            (user_id, resume_title, first_name, last_name, email, phone, address, linkedin, website, github_url, summary) 
            VALUES (:user_id, :resume_title, :first_name, :last_name, :email, :phone, :address, :linkedin, :website, :github_url, :summary)");

        $stmt->execute([
            ':user_id' => $user_id,
            ':resume_title' => $resumeTitle,
            ':first_name' => $data['firstName'],
            ':last_name' => $data['lastName'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':address' => $data['address'] ?? null,
            ':linkedin' => $data['linkedin'] ?? null,
            ':website' => $data['website'] ?? null,
            ':github_url' => $data['github_url'] ?? null,
            ':summary' => $data['summary'] ?? null,
        ]);

        $resumeId = $pdo->lastInsertId();
    }

    // Insert experiences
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
        $jobTitle = trim($data['jobTitle'.$index] ?? '');
        $company = trim($data['company'.$index] ?? '');

        // Only insert if job title or company is provided
        if ($jobTitle !== '' || $company !== '') {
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
                ':resume_id' => $resumeId,
                ':job_title' => $jobTitle,
                ':company' => $company,
                ':start_date' => $startDate,
                ':end_date' => $endDate,
                ':location' => $data['location'.$index] ?? null,
                ':job_description' => $data['jobDescription'.$index] ?? null,
            ]);
        }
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

        $stmtEdu = $pdo->prepare("INSERT INTO educations (resume_id, degree, institution, start_year, graduation_year, gpa, location, description) 
        VALUES (:resume_id, :degree, :institution, :start_year, :graduation_year, :gpa, :location, :description)");

    foreach ($educationIndexes as $index) {
        $degree = trim($data['eduDegree'.$index] ?? $data['degree'.$index] ?? '');
        $institution = trim($data['eduInstitution'.$index] ?? $data['institution'.$index] ?? '');

        // Only insert if degree or institution is provided
        if ($degree !== '' || $institution !== '') {
            $startYearRaw = $data['startYear'.$index] ?? null;
            $startYear = null;
            if ($startYearRaw && preg_match('/^\d{4}$/', $startYearRaw)) {
                $startYear = $startYearRaw;
            }

            $gradYearRaw = $data['gradYear'.$index] ?? null;
            $isCurrent = isset($data['isCurrent'.$index]) && ($data['isCurrent'.$index] === 'on' || $data['isCurrent'.$index] === true);
            
            $graduationYear = null;
            if ($isCurrent) {
                $graduationYear = 'Present';
            } elseif ($gradYearRaw && preg_match('/^\d{4}$/', $gradYearRaw)) {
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
                ':resume_id' => $resumeId,
                ':degree' => $degree,
                ':institution' => $institution,
                ':start_year' => $startYear,
                ':graduation_year' => $graduationYear,
                ':gpa' => $gpa,
                ':location' => $data['eduLocation'.$index] ?? null,
                ':description' => $data['eduDescription'.$index] ?? null,
            ]);
        }
    }

    // Insert skills (handle both object and array formats)
    if (!empty($data['skills'])) {
        $stmtSkill = $pdo->prepare("INSERT INTO skills (resume_id, skill, category) VALUES (:resume_id, :skill, :category)");
        
        if (is_array($data['skills']) && !isset($data['skills'][0])) {
            // Object format with categories: {"Programming Languages": ["Java", "Python"], ...}
            foreach ($data['skills'] as $category => $skillList) {
                if (is_array($skillList)) {
                    foreach ($skillList as $skill) {
                        $skill = trim($skill);
                        if ($skill !== '') {
                            $stmtSkill->execute([
                                ':resume_id' => $resumeId,
                                ':skill' => $skill,
                                ':category' => $category,
                            ]);
                        }
                    }
                }
            }
        } else if (is_array($data['skills'])) {
            // Old array format - default to "Soft Skills" category
            foreach ($data['skills'] as $skill) {
                $skill = trim($skill);
                if ($skill !== '') {
                    $stmtSkill->execute([
                        ':resume_id' => $resumeId,
                        ':skill' => $skill,
                        ':category' => 'Soft Skills',
                    ]);
                }
            }
        }
    }

    // Insert certifications
    if (!empty($data['certifications']) && is_array($data['certifications'])) {
        $stmtCert = $pdo->prepare("INSERT INTO certifications (resume_id, name, issued_by, url, issue_date, description) VALUES (:resume_id, :name, :issued_by, :url, :issue_date, :description)");
        foreach ($data['certifications'] as $cert) {
            $name = trim($cert['name'] ?? '');
            if ($name !== '') {
                $issueDateRaw = $cert['issue_date'] ?? null;
                $issueDate = null;
                if ($issueDateRaw && preg_match('/^\d{4}-\d{2}$/', $issueDateRaw)) {
                    $issueDate = $issueDateRaw . '-01';
                }
                $stmtCert->execute([
                    ':resume_id' => $resumeId,
                    ':name' => $name,
                    ':issued_by' => $cert['issued_by'] ?? null,
                    ':url' => $cert['url'] ?? null,
                    ':issue_date' => $issueDate,
                    ':description' => $cert['description'] ?? null,
                ]);
            }
        }
    }

    // Insert languages
    if (!empty($data['languages']) && is_array($data['languages'])) {
        $stmtLang = $pdo->prepare("INSERT INTO resume_languages (resume_id, language, proficiency) VALUES (:resume_id, :language, :proficiency)");
        foreach ($data['languages'] as $lang) {
            $language = trim($lang['language'] ?? '');
            if ($language !== '') {
                $proficiency = $lang['proficiency'] ?? null;
                // Validate proficiency value
                $validProficiencies = ['Native', 'Fluent', 'Advanced', 'Intermediate', 'Beginner'];
                if ($proficiency && !in_array($proficiency, $validProficiencies)) {
                    $proficiency = null;
                }
                $stmtLang->execute([
                    ':resume_id' => $resumeId,
                    ':language' => $language,
                    ':proficiency' => $proficiency,
                ]);
            }
        }
    }

    // Insert projects
    if (!empty($data['projects']) && is_array($data['projects'])) {
        $stmtProj = $pdo->prepare("INSERT INTO projects (resume_id, name, hosted_url, description, tech_stack, github_url) VALUES (:resume_id, :name, :hosted_url, :description, :tech_stack, :github_url)");
        foreach ($data['projects'] as $proj) {
            $name = trim($proj['name'] ?? '');
            if ($name !== '') {
                $stmtProj->execute([
                    ':resume_id' => $resumeId,
                    ':name' => $name,
                    ':hosted_url' => $proj['hosted_url'] ?? null,
                    ':description' => $proj['description'] ?? null,
                    ':tech_stack' => $proj['tech_stack'] ?? null,
                    ':github_url' => $proj['github_url'] ?? null,
                ]);
            }
        }
    }

    echo json_encode([
        'success' => true,
        'message' => $existingResumeId ? 'Resume updated successfully' : 'Resume created successfully',
        'resumeId' => $resumeId,
    ]);
    exit;

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
    ]);
    exit;
}
?>