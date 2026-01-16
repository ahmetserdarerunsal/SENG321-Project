<?php
class FeedbackService {
    public function generate(int $score): string {
        if ($score >= 90) return "Excellent work! Highly accurate performance.";
        if ($score >= 70) return "Good job! Review missed items to improve further.";
        if ($score >= 50) return "Fair attempt. Focus on weak areas and try again.";
        return "Needs improvement. Please review the material and practice more.";
    }
}
