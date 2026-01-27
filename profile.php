<?php
/**
 * Profile Page - Professional Resume Builder
 * User profile management with resume list (Dark Theme)
 */
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include database configuration
require_once 'config/database.php';

// Get database connection
try {
    $pdo = Database::getInstance()->getConnection();
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

$user_id = $_SESSION['user_id'];
include("includes/functions.php");

// Get user data
$query = "SELECT * FROM users WHERE user_id = :user_id LIMIT 1";
$stmt = $pdo->prepare($query);
$stmt->execute([':user_id' => $user_id]);
$user_data = $stmt->fetch(PDO::FETCH_ASSOC);

$fname = $user_data['full_name'] ?? '';
$email = $user_data['email'] ?? '';

// Get user's resumes
$resumes = [];
try {
    // Unified Schema Query
    $resume_query = "SELECT id, resume_title, first_name, last_name, email, created_at, updated_at 
                     FROM resumes WHERE user_id = :user_id ORDER BY updated_at DESC";
    
    $resume_stmt = $pdo->prepare($resume_query);
    $resume_stmt->execute([':user_id' => $user_id]);
    $resumes = $resume_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Fail silently or log error, similar to previous behavior
    error_log("Resume fetch error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Resume Builder</title>
    <link rel="stylesheet" href="assets/css/dark-theme.css?v=1.5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .resume-list {
            margin-top: 2rem;
        }
        
        .resume-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            background: var(--bg-dark-tertiary);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            margin-bottom: 0.75rem;
            transition: all 0.3s ease;
        }
        
        .resume-item:hover {
            border-color: var(--accent-blue);
            transform: translateX(5px);
        }
        
        .resume-info {
            flex: 1;
        }
        
        .resume-name {
            font-weight: 600;
            color: var(--text-white);
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .resume-name i {
            color: var(--accent-blue);
        }
        
        .resume-meta {
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        
        .resume-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .action-btn.view {
            background: rgba(59, 130, 246, 0.2);
            color: var(--accent-blue);
        }
        
        .action-btn.view:hover {
            background: var(--accent-blue);
            color: white;
        }
        
        .action-btn.edit {
            background: rgba(16, 185, 129, 0.2);
            color: var(--accent-emerald);
        }
        
        .action-btn.edit:hover {
            background: var(--accent-emerald);
            color: white;
        }
        
        .action-btn.delete {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }
        
        .action-btn.delete:hover {
            background: #ef4444;
            color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-muted);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .empty-state h4 {
            color: var(--text-white);
            margin-bottom: 0.5rem;
        }
        
        .create-new-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
            background: var(--gradient-primary);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .create-new-btn:hover {
            box-shadow: var(--shadow-glow-blue);
            transform: translateY(-2px);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .resume-count {
            background: var(--accent-blue);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Delete Confirmation Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }
        
        .modal-overlay.show {
            display: flex;
        }
        
        .modal-content {
            background: var(--gradient-card);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2rem;
            max-width: 400px;
            width: 90%;
            text-align: center;
        }
        
        .modal-icon {
            font-size: 3rem;
            color: #ef4444;
            margin-bottom: 1rem;
        }
        
        .modal-title {
            color: var(--text-white);
            margin-bottom: 0.5rem;
        }
        
        .modal-text {
            color: var(--text-muted);
            margin-bottom: 1.5rem;
        }
        
        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .modal-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .modal-btn.cancel {
            background: var(--bg-dark-tertiary);
            color: var(--text-white);
        }
        
        .modal-btn.confirm {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .modal-btn:hover {
            transform: scale(1.05);
        }

        /* Mobile Menu Styles */
        .menu-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            z-index: 998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .menu-backdrop.active {
            opacity: 1;
            visibility: visible;
        }

        @media (max-width: 768px) {
            .navbar-menu {
                z-index: 999;
            }
        }
        @media (max-width: 768px) {
            .navbar-container {
                justify-content: flex-end !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="home.php" class="navbar-logo">
                <i class="fas fa-file-alt"></i> Resume Builder
            </a>
            <ul class="navbar-menu" id="navMenu">
                <li class="menu-close-container">
                    <button class="menu-close" onclick="toggleMenu(false)" aria-label="Close menu">
                        <i class="fas fa-times"></i>
                    </button>
                </li>
                <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="service.php#services"><i class="fas fa-concierge-bell"></i> Services</a></li>
                <li><a href="service.php#contact"><i class="fas fa-envelope"></i> Contact</a></li>
                <li><a href="service.php"><i class="fas fa-info-circle"></i> About</a></li>
            </ul>
            <div class="navbar-actions">
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>
    <div class="menu-backdrop" id="menuBackdrop" onclick="toggleMenu(false)"></div>

    <!-- Profile Section -->
    <section class="profile-section">
        <div class="profile-container animate-fade-in" style="max-width: 800px;">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <h1 class="profile-name"><?php echo htmlspecialchars($fname); ?></h1>
                    <p class="profile-email"><?php echo htmlspecialchars($email); ?></p>
                </div>

                <!-- My Resumes Section -->
                <div class="resume-list">
                    <div class="section-header">
                        <h2 class="profile-form-title" style="margin-bottom: 0; border: none; padding: 0;">
                            <i class="fas fa-file-alt"></i> My Resumes
                        </h2>
                        <span class="resume-count"><?php echo count($resumes); ?> Resume<?php echo count($resumes) !== 1 ? 's' : ''; ?></span>
                    </div>

                    <?php if (count($resumes) > 0): ?>
                        <?php foreach ($resumes as $resume): ?>
                            <div class="resume-item" data-id="<?php echo $resume['id']; ?>">
                                <div class="resume-info">
                                    <div class="resume-name">
                                        <i class="fas fa-file-alt"></i>
                                        <?php echo htmlspecialchars($resume['resume_title'] ?? 'Untitled Resume'); ?>
                                    </div>
                                    <div class="resume-meta">
                                        <i class="fas fa-user-tie"></i> <?php echo htmlspecialchars($resume['first_name'] . ' ' . $resume['last_name']); ?> 
                                        &nbsp;•&nbsp;
                                        <i class="fas fa-clock"></i> Updated <?php echo date('M j, Y', strtotime($resume['updated_at'] ?? $resume['created_at'])); ?>
                                    </div>
                                </div>
                                <div class="resume-actions">
                                    <a href="resume_view1.html?id=<?php echo $resume['id']; ?>" class="action-btn view" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="resume_create1.html?edit=<?php echo $resume['id']; ?>" class="action-btn edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="action-btn delete" title="Delete" onclick="confirmDelete(<?php echo $resume['id']; ?>, '<?php echo htmlspecialchars(addslashes($resume['resume_title'] ?? 'Untitled')); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div style="text-align: center; margin-top: 1.5rem;">
                            <a href="resume_create1.html" class="create-new-btn">
                                <i class="fas fa-plus"></i> Create New Resume
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-file-alt"></i>
                            <h4>No Resumes Yet</h4>
                            <p>Create your first professional resume to get started!</p>
                            <a href="resume_create1.html" class="create-new-btn">
                                <i class="fas fa-plus"></i> Create Your First Resume
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap;">
                    <a href="home.php" class="btn btn-secondary" style="flex: 1; justify-content: center;">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                    <a href="logout.php" class="btn btn-danger" style="flex: 1; justify-content: center;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 class="modal-title">Delete Resume?</h3>
            <p class="modal-text">Are you sure you want to delete "<span id="deleteResumeName"></span>"? This action cannot be undone.</p>
            <div class="modal-buttons">
                <button class="modal-btn cancel" onclick="closeModal()">Cancel</button>
                <button class="modal-btn confirm" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>

    <script>
        // Mobile Menu Functions
        function toggleMenu(show) {
            const navMenu = document.getElementById('navMenu');
            const backdrop = document.getElementById('menuBackdrop');
            const toggleIcon = document.querySelector('#menuToggle i');
            
            if (show === undefined) show = !navMenu.classList.contains('active');

            if (show) {
                navMenu.classList.add('active');
                backdrop.classList.add('active');
                toggleIcon.classList.replace('fa-bars', 'fa-times');
                document.body.style.overflow = 'hidden';
            } else {
                navMenu.classList.remove('active');
                backdrop.classList.remove('active');
                toggleIcon.classList.replace('fa-times', 'fa-bars');
                document.body.style.overflow = '';
            }
        }

        document.getElementById('menuToggle').addEventListener('click', () => toggleMenu());

        // Delete functionality
        let deleteResumeId = null;

        function confirmDelete(id, name) {
            deleteResumeId = id;
            document.getElementById('deleteResumeName').textContent = name;
            document.getElementById('deleteModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('deleteModal').classList.remove('show');
            deleteResumeId = null;
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
            if (!deleteResumeId) return;
            
            try {
                const response = await fetch('resume_delete.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ resumeId: deleteResumeId })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Remove the item from DOM
                    const item = document.querySelector(`.resume-item[data-id="${deleteResumeId}"]`);
                    if (item) {
                        item.style.opacity = '0';
                        item.style.transform = 'translateX(50px)';
                        setTimeout(() => {
                            item.remove();
                            // Update count
                            const countEl = document.querySelector('.resume-count');
                            const remaining = document.querySelectorAll('.resume-item').length;
                            countEl.textContent = remaining + ' Resume' + (remaining !== 1 ? 's' : '');
                            
                            // Show empty state if no resumes left
                            if (remaining === 0) {
                                location.reload();
                            }
                        }, 300);
                    }
                    closeModal();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Error deleting resume: ' + error.message);
            }
        });

        // Close modal on overlay click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
    <!-- Chatbot -->
    <div class="chatbot-container">
        <button class="chatbot-toggle" id="chatbotToggle">
            <i class="fas fa-robot"></i>
        </button>
        <div class="chatbot-window" id="chatbotWindow">
            <div class="chatbot-header">
                <h3><i class="fas fa-robot"></i> Resume AI</h3>
                <button class="chatbot-close" id="chatbotClose"><i class="fas fa-times"></i></button>
            </div>
            <div class="chatbot-messages" id="chatbotMessages">
                <div class="message bot">Hello! I'm your Resume AI assistant. How can I help you today?</div>
            </div>
            <div class="chatbot-input-area">
                <input type="text" class="chatbot-input" id="chatbotInput" placeholder="Type a message...">
                <button class="chatbot-send" id="chatbotSend"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>
    <script src="assets/js/resume-ai.js?v=1.5"></script>
</body>

</html>