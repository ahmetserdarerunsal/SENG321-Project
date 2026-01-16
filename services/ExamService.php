<?php
require_once __DIR__ . "/../repositories/ExamRepository.php";
require_once __DIR__ . "/../services/NotificationService.php";
require_once __DIR__ . "/../repositories/UserRepository.php";

class ExamService {
    public function listExamsByType(string $type): array {
        $repo = new ExamRepository();
        return $repo->listExamsByType($type);
    }

    public function getExamWithAllData(int $examId): ?array {
        $repo = new ExamRepository();
        return $repo->getExamWithAllData($examId);
    }

   
    public function createExam(array $payload, int $teacherId): bool {
        $title = trim($payload["title"] ?? "");
        $type = $payload["exam_type"] ?? "mcq";
        if ($title === "" || !in_array($type, ["mcq","matching","dialog"])) return false;

        $repo = new ExamRepository();
        $ok = $repo->createExam($payload, $teacherId);

        if ($ok) {
           
            $userRepo = new UserRepository();
            $students = $userRepo->listByRole("student");
            $ns = new NotificationService();
            foreach ($students as $s) {
                $ns->notify((int)$s["id"], "New exam created: {$title} (".strtoupper($type).")");
            }
        }
        return $ok;
    }
}
