<?php
/**
 * Delete Resume API
 * Deletes a resume owned by the current user
 */
session_start();

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

require_once 'config/database.php';

try {
    $pdo = Database::getInstance()->getConnection();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);

    $resumeId = $data['resumeId'] ?? $_GET['id'] ?? null;

    if (!$resumeId) {
        throw new Exception('Resume ID is required');
    }

    // Verify the resume belongs to this user before deleting
    $checkStmt = $pdo->prepare("SELECT id FROM resumes WHERE id = ? AND user_id = ?");
    $checkStmt->execute([$resumeId, $user_id]);
    
    if (!$checkStmt->fetch()) {
        throw new Exception('Resume not found or access denied');
    }

    // Delete the resume (cascades to experiences, educations, skills)
    $deleteStmt = $pdo->prepare("DELETE FROM resumes WHERE id = ? AND user_id = ?");
    $deleteStmt->execute([$resumeId, $user_id]);

    echo json_encode([
        'success' => true,
        'message' => 'Resume deleted successfully'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
