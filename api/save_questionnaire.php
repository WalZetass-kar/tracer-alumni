<?php
/**
 * API - Alumni Tracer Study Questionnaire Handler
 */

header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__) . '/config/session.php';

if (session_status() === PHP_SESSION_NONE) {
    startAppSession();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Sesi kedaluwarsa. Silakan login kembali.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak diizinkan.']);
    exit;
}

verifyCsrfOrDie();

require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/QuestionnaireModel.php';
require_once dirname(__DIR__) . '/models/TracerModel.php';

use Models\QuestionnaireModel;
use Models\TracerModel;

$userId = (int) $_SESSION['user_id'];
$questionnaireModel = new QuestionnaireModel();
$tracerModel = new TracerModel();

// Check if Tracer Study full questionnaire payload is submitted
if (isset($_POST['is_tracer_study']) && $_POST['is_tracer_study'] == '1') {
    $identitas = $_POST['identitas'] ?? [];
    $answers   = $_POST['kuesioner'] ?? [];

    // Calculate answered questions
    $requiredCount = 15;
    $answeredCount = 0;

    if (!empty($answers['status_saat_ini'])) $answeredCount++;
    if (!empty($answers['dapat_kerja_6_bulan'])) $answeredCount++;
    if (!empty($answers['jenis_perusahaan']) || !empty($answers['studi_lanjut_perguruan_tinggi'])) $answeredCount++;
    if (!empty($answers['sumber_dana_kuliah'])) $answeredCount++;
    if (!empty($answers['hubungan_bidang_studi'])) $answeredCount++;
    if (!empty($answers['tingkat_pendidikan_sesuai'])) $answeredCount++;
    if (!empty($answers['kapan_mulai_cari_kerja'])) $answeredCount++;
    if (!empty($answers['cara_cari_kerja'])) $answeredCount++;
    if (!empty($answers['status_pencarian_kerja'])) $answeredCount++;
    if (!empty($answers['kompetensi'])) $answeredCount++;
    if (!empty($answers['metode_pembelajaran'])) $answeredCount++;
    if (!empty($identitas['provinsi'])) $answeredCount++;
    if (!empty($identitas['nim'])) $answeredCount++;
    if (!empty($answers['alasan_tidak_sesuai'])) $answeredCount++;
    $answeredCount++; // base

    $percent = min(100, max(50, (int) round(($answeredCount / $requiredCount) * 100)));

    $saved = $questionnaireModel->saveTracerKuesioner($userId, $identitas, $answers, 100);

    if ($saved) {
        // Sync user phone, nik, npwp if provided
        try {
            $db = \Config\Database::getConnection();
            $upFields = [];
            $params = [':uid' => $userId];

            if (!empty($identitas['telp'])) {
                $upFields[] = "`phone` = :telp";
                $params[':telp'] = trim($identitas['telp']);
            }
            if (!empty($identitas['nik'])) {
                $upFields[] = "`nik` = :nik";
                $params[':nik'] = trim($identitas['nik']);
            }

            if (!empty($upFields)) {
                $sqlUser = "UPDATE `users` SET " . implode(', ', $upFields) . " WHERE `id` = :uid";
                $stmtU = $db->prepare($sqlUser);
                $stmtU->execute($params);
            }

            // Sync to tracer_study table if applicable
            $statusMapping = [
                'Bekerja (full time/part time)' => 'bekerja',
                'Wiraswasta' => 'wirausaha',
                'Melanjutkan Pendidikan' => 'kuliah',
                'Tidak Bekerja Tetapi Sedang Mencari Kerja' => 'mencari_kerja',
                'Belum Memungkinkan Bekerja' => 'lainnya'
            ];
            $tracerStatus = $statusMapping[$answers['status_saat_ini'] ?? ''] ?? 'bekerja';

            $tracerModel->saveTracer($userId, $tracerStatus, [
                'perusahaan' => $answers['nama_perusahaan'] ?? null,
                'posisi' => $answers['jabatan'] ?? null,
                'gaji' => $answers['pendapatan_per_bulan'] ?? null,
                'universitas' => $answers['studi_lanjut_perguruan_tinggi'] ?? null,
                'program_studi' => $answers['studi_lanjut_prodi'] ?? null,
                'nama_usaha' => ($tracerStatus === 'wirausaha' ? ($answers['nama_perusahaan'] ?? null) : null)
            ]);
        } catch (\Exception $e) {
            error_log("Tracer sync error: " . $e->getMessage());
        }

        writeSystemLog("Fill Tracer Questionnaire", "Alumni submitted standard Dikti Tracer Study questionnaire", $userId);

        echo json_encode([
            'success' => true,
            'message' => 'Kuesioner Tracer Study Alumni berhasil disimpan secara lengkap. Terima kasih atas kontribusi Anda!',
            'progress' => 100
        ]);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data kuesioner ke basis data.']);
        exit;
    }
}

// ── Fallback for legacy dynamic questions ──────────────────────
$questions = $questionnaireModel->getAllQuestions();
$submittedAnswers = $_POST['answers'] ?? [];

$validatedAnswers = [];
foreach ($questions as $q) {
    $qId = $q['id'];
    $ans = $submittedAnswers[$qId] ?? '';
    
    if ($q['type'] === 'rating') {
        $val = filter_var($ans, FILTER_VALIDATE_INT);
        if ($val === false || $val < 1 || $val > 5) {
            echo json_encode(['success' => false, 'message' => 'Penilaian untuk "' . htmlspecialchars($q['question_text']) . '" wajib diisi (skala 1-5).']);
            exit;
        }
        $validatedAnswers[$qId] = $val;
    } else {
        $validatedAnswers[$qId] = trim((string)$ans);
    }
}

$success = $questionnaireModel->saveAnswers($userId, $validatedAnswers);

if ($success) {
    writeSystemLog("Fill Questionnaire", "User submitted questionnaire answers", $userId);
    echo json_encode([
        'success' => true,
        'message' => 'Kuesioner berhasil disimpan. Terima kasih atas kontribusi Anda!',
        'progress' => $questionnaireModel->getCompletionPercentage()
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Gagal menyimpan kuesioner. Silakan coba lagi.']);
exit;
