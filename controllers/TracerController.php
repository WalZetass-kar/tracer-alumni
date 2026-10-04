<?php
namespace Controllers;

require_once dirname(__DIR__) . '/models/TracerModel.php';

use Models\TracerModel;

class TracerController {
    private TracerModel $tracerModel;

    public function __construct() {
        $this->tracerModel = new TracerModel();
    }

    public function saveTracer(int $userId, string $status, array $data): array {
        $status = trim(strtolower($status));
        
        $allowedStatuses = ['bekerja', 'kuliah', 'wirausaha'];
        if (!in_array($status, $allowedStatuses)) {
            return ['success' => false, 'message' => 'Status alumni tidak valid. Pilih salah satu: Bekerja, Kuliah Lanjut, atau Wirausaha.'];
        }

        // Semua field opsional — validasi hanya status saja
        $success = $this->tracerModel->saveTracer($userId, $status, $data);
        if ($success) {
            // Recalculate progress for responsive updating
            $newProgress = $this->tracerModel->getCompletionPercentage();
            return [
                'success' => true, 
                'message' => 'Data tracer study berhasil disimpan!',
                'progress' => $newProgress
            ];
        }

        return ['success' => false, 'message' => 'Gagal menyimpan data tracer study. Silakan coba lagi.'];
    }
}
