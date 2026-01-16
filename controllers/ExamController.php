<?php

require_once __DIR__ . "/../services/ExamService.php";
require_once __DIR__ . "/../services/GradingService.php";
require_once __DIR__ . "/../services/FeedbackService.php";
require_once __DIR__ . "/../repositories/ResultRepository.php";
require_once __DIR__ . "/../repositories/UserRepository.php";

class ExamController {

 
    // Lists exams based on their category
    public function listExamsByType(string $type): array {           
        $svc = new ExamService();                                      
        return $svc->listExamsByType($type);  
    }

    
    public function getExamWithAllData(int $examId): ?array {
        $svc = new ExamService();
        return $svc->getExamWithAllData($examId);
    }

    // Teacher creates an exam
    public function createExam(array $payload, int $teacherId): bool {
        $svc = new ExamService();
        return $svc->createExam($payload, $teacherId);
    }

       

    public function submitExam(
        int $examId,
        int $studentId,
        array $answers,
        array $matching
    ): array {

        //  Grade the exam
        $gradingService = new GradingService();
        $result = $gradingService->grade($examId, $answers, $matching);

        $score   = $result["score"];
        $details = $result["details"];

        // Detect weak topics
        $weakTopics = $gradingService->analyzeWeakTopics($details);

        //   feedback
        $feedbackService = new FeedbackService();
        $aiFeedback = $feedbackService->generate($score, $weakTopics);

        //  Save result to database
        $resultRepo = new ResultRepository();
        $resultId = $resultRepo->create([
            "student_id"  => $studentId,
            "exam_id"     => $examId,
            "score"       => $score,
            "feedback"    => $aiFeedback,
            "weak_topics" => json_encode($weakTopics)
        ]);

        //  At risk student detection
        if ($resultRepo->checkStudentRisk($studentId)) {
            $userRepo = new UserRepository();
            $userRepo->updateRiskStatus($studentId, "at_risk");
        }

        
        return [
            "result_id"   => $resultId,
            "score"       => $score,
            "details"     => $details,
            "weak_topics" => $weakTopics,
            "feedback"    => $aiFeedback
        ];
    }
}
