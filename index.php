<?php
/**
 * Alumni Portal - Main Dashboard Entry Point (SPA Layout Coordinator)
 * PHP 8+ PDO Prepared Statements
 */

// Enable full error reporting for reliable troubleshooting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Import Config, Models, and Controllers
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/Settings.php';

// Check for maintenance mode
if (\Config\Database::$maintenance_mode) {
    if (session_status() === PHP_SESSION_NONE) {
        require_once __DIR__ . '/config/session.php';
        \startAppSession();
    }
    if (($_SESSION['role'] ?? '') !== 'admin') {
        include __DIR__ . '/maintenance.php';
        exit;
    }
}

require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/NewsModel.php';
require_once __DIR__ . '/models/JobModel.php';
require_once __DIR__ . '/models/TracerModel.php';
require_once __DIR__ . '/models/QuestionnaireModel.php';
require_once __DIR__ . '/models/ForumModel.php';
require_once __DIR__ . '/controllers/AuthController.php';

use Controllers\AuthController;
use Models\UserModel;
use Models\JobModel;
use Models\TracerModel;
use Models\QuestionnaireModel;
use Models\ForumModel;

// Check for session
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/config/session.php';
    \startAppSession();
}

// 1. If admin is logged in, redirect to admin dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && ($_SESSION['role'] ?? '') === 'admin') {
    header("Location: admin/index.php");
    exit;
}

// 2. If visitor is NOT logged in as alumni, load the institutional home portal directly on domain root
// (staying cleanly on domain root without redirecting to login.php or redirecting to home.php URL)
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'alumni') {
    include __DIR__ . '/home.php';
    exit;
}

$userId = $_SESSION['user_id'];

// 2. Initialize Models
$userModel = new UserModel();
$jobModel = new JobModel();
$tracerModel = new TracerModel();
$questionnaireModel = new QuestionnaireModel();

// 3. Fetch user profile
$currentUser = $userModel->getUserById($userId);
if (!$currentUser) {
    // If session user_id is corrupt, trigger logout
    header("Location: logout.php");
    exit;
}

// 4. Retrieve dynamic dashboard stats
$alumniCount = $userModel->getAlumniCount();
$jobsCount = $jobModel->getJobsCount();

// Fetch trends (dynamic statistics from DB)
$db = \Config\Database::getConnection();

// Count alumni joined in last 30 days
$stmt = $db->query("SELECT COUNT(*) FROM `users` WHERE `created_at` >= NOW() - INTERVAL 30 DAY");
$newAlumniCount = (int) $stmt->fetchColumn();

// Count jobs added in last 7 days
$stmt = $db->query("SELECT COUNT(*) FROM `jobs` WHERE `created_at` >= NOW() - INTERVAL 7 DAY");
$newJobsCount = (int) $stmt->fetchColumn();

// Fetch recent feeds
$recentJobs = $jobModel->getRecentJobs(3);

// Fetch all listings
$allJobs = $jobModel->getAllJobs();

// Fetch applied jobs with status and job info for current user
$appliedJobsMap = [];
try {
    $stmtApplied = $db->prepare("SELECT ja.`job_id`, ja.`status`, ja.`applied_at`, j.title, j.company, j.location 
                                 FROM `job_applications` ja 
                                 JOIN `jobs` j ON ja.job_id = j.id 
                                 WHERE ja.`user_id` = :user_id");
    $stmtApplied->execute(['user_id' => $userId]);
    foreach ($stmtApplied->fetchAll() as $row) {
        $appliedJobsMap[$row['job_id']] = [
            'status' => $row['status'],
            'applied_at' => $row['applied_at'],
            'title' => $row['title'],
            'company' => $row['company'],
            'location' => $row['location']
        ];
    }
} catch (\PDOException $e) {
    // Fallback if table doesn't exist yet
    $appliedJobsMap = [];
}





// Fetch tracer data & overall completion progress percentage
$tracerData = $tracerModel->getTracerByUserId($userId);
$tracerProgress = $tracerModel->getCompletionPercentage();

// Fetch questionnaire data & overall completion progress percentage
$questionnaireQuestions = $questionnaireModel->getAllQuestions();
$questionnaireAnswers = $questionnaireModel->getAnswersByUserId($userId);
$tracerKuesionerRecord = $questionnaireModel->getTracerKuesionerByUserId($userId);
$tkIdentitas = $tracerKuesionerRecord ? json_decode($tracerKuesionerRecord['identitas'], true) : [];
$tkAnswers   = $tracerKuesionerRecord ? json_decode($tracerKuesionerRecord['answers'], true) : [];
$questionnaireProgress = $tracerKuesionerRecord ? (int)($tracerKuesionerRecord['completion_percent'] ?? 100) : $questionnaireModel->getCompletionPercentage();

// Fetch forum statistics for overview header
$forumModel = new ForumModel();
$forumStats = $forumModel->getForumOverviewStats();

// 5. Build presentation layer using includes
include __DIR__ . '/includes/header.php';
include __DIR__ . '/views/dashboard.php';
include __DIR__ . '/views/profile.php';
include __DIR__ . '/views/akun.php';
include __DIR__ . '/views/lowongan.php';
include __DIR__ . '/views/kuesioner.php';
include __DIR__ . '/views/forum.php';
include __DIR__ . '/views/logout.php';
include __DIR__ . '/includes/footer.php';
