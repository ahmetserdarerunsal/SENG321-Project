<?php
require_once __DIR__ . "/../repositories/ExamRepository.php";

class GradingService {

    public function grade(int $examId, array $answers, array $matching): array {
        $repo = new ExamRepository();
        $exam = $repo->getExamWithAllData($examId);
        if (!$exam) return ["score"=>0, "details"=>[]];

        if ($exam["exam_type"] === "matching") {
            return $this->gradeMatching($exam, $matching);
        }

        // mcq or dialog
        return $this->gradeMCQ($exam, $answers);
    }

    // Logic for multiple-choice and dialog assessment
    private function gradeMCQ(array $exam, array $answers): array {
        $details = [];
        $correct = 0;
        $total = 0;

        foreach ($exam["questions"] as $q) {
            $total++;
            $qid = (int)$q["id"];
            $given = isset($answers[$qid]) ? (string)$answers[$qid] : "";
            $isCorrect = ($given !== "" && $given === (string)$q["correct_option"]);
            if ($isCorrect) $correct++;

            $details[] = [
                "question_id" => $qid,
                "topic"       => $q["topic"] ?? "General",
                "given"       => $given,
                "correct"     => (string)$q["correct_option"],
                "is_correct"  => $isCorrect
            ];
        }

        $score = (int)round(($correct / max(1,$total)) * 100);
        return ["score"=>$score, "details"=>$details];
    }

    // Logic for matching questions
    private function gradeMatching(array $exam, array $matching): array {
        $details = [];
        $correct = 0;
        $total = 0;

        foreach ($exam["questions"] as $q) {
            foreach ($q["pairs"] as $p) {
                $total++;
                $pid = (int)$p["id"];
                $given = isset($matching[$pid]) ? (string)$matching[$pid] : "";
                $isCorrect = ($given !== "" && $given === (string)$p["right_item"]);
                if ($isCorrect) $correct++;

                $details[] = [
                    "pair_id"    => $pid,
                    "topic"      => $q["topic"] ?? "General",
                    "left"       => $p["left_item"],
                    "given"      => $given,
                    "correct"    => $p["right_item"],
                    "is_correct" => $isCorrect
                ];
            }
        }

        $score = (int)round(($correct / max(1,$total)) * 100);
        return ["score"=>$score, "details"=>$details];
    }

    
    // FEATURE: Weak Topic Detection
    
    public function analyzeWeakTopics(array $details): array {
        $topicErrors = [];

        foreach ($details as $d) {
            if (isset($d["is_correct"]) && !$d["is_correct"]) {
                $topic = $d["topic"] ?? "General";
                $topicErrors[$topic] = ($topicErrors[$topic] ?? 0) + 1;
            }
        }

        if (empty($topicErrors)) {
            return [];
        }

        arsort($topicErrors);

        // return top 2 weakest topics
        return array_slice(array_keys($topicErrors), 0, 2);
    }
}
