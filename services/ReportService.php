<?php
require_once __DIR__ . "/../repositories/ExamRepository.php";
 // Generate and download class report
class ReportService
{
    public function downloadWithAI(int $examId, string $format, array $rows): void
    {
        $format = strtolower($format);
        if (!in_array($format, ["pdf", "word"])) {
            $format = "word";
        }

        $examRepo = new ExamRepository();
        $exam = $examRepo->getExamBasic($examId);
        if (!$exam) {
            die("Exam not found.");
        }
        // Calculate class average score
        $avg = 0;
        if (!empty($rows)) {
            $sum = 0;
            foreach ($rows as $r) {
                $sum += (int)$r["score"];
            }
            $avg = (int)round($sum / count($rows));
        }
          // Build HTML and export report
        $html = $this->buildClassHtml($exam, $rows, $avg);
        $this->export($html, $format, "class_report_{$examId}");
    }
     // Generate and download individual student report
    public function downloadStudentWithAI(int $examId, array $r, string $format): void
    {
        $format = strtolower($format);
        if (!in_array($format, ["pdf", "word"])) {
            $format = "pdf";
        }

        $riskLabel = (($r["risk_status"] ?? "") === "at_risk")
            ? "<p style='color:red;font-weight:bold'>AT RISK STUDENT</p>"
            : "";

        $weeklyTopic = $this->generateWeeklyTopic($r["score"]);

        $html = "
        <html>
        <head><meta charset='utf-8'></head>
        <body>
        <h1>Exam Report</h1>

        <p>
            <b>Student:</b> " . htmlspecialchars($r["full_name"]) . "<br>
            <b>Exam:</b> " . htmlspecialchars($r["exam_title"]) . "<br>
            <b>Score:</b> {$r["score"]}/100
        </p>

        <h3>Weekly Recommendation</h3>
        <ul><li>{$weeklyTopic}</li></ul>

        {$riskLabel}
        </body>
        </html>";

        $this->export($html, $format, "my_report_{$examId}");
    }

    private function buildClassHtml(array $exam, array $rows, int $avg): string
    {
        $tableRows = "";

        foreach ($rows as $r) {
            $name = htmlspecialchars(trim(($r["first_name"] ?? "") . " " . ($r["last_name"] ?? "")));

            $risk = (($r["risk_status"] ?? "") === "at_risk")
                ? "<br><span style='color:red;font-weight:bold;'>AT RISK STUDENT</span>"
                : "";

            $weeklyTopic = $this->generateWeeklyTopic($r["score"]);

            $tableRows .= "
            <tr>
                <td>{$name}{$risk}</td>
                <td>{$r["score"]}/100</td>
                <td><ul><li>{$weeklyTopic}</li></ul></td>
            </tr>";
        }

        return "
        <html>
        <head><meta charset='utf-8'></head>
        <body>

        <h1>Class Report</h1>
        <p><b>Average:</b> {$avg}/100</p>

        <table border='1' width='100%' cellpadding='6'>
            <tr>
                <th>Student</th>
                <th>Score</th>
                <th>Weekly Topic</th>
            </tr>
            {$tableRows}
        </table>

        </body>
        </html>";
    }

    
    private function generateWeeklyTopic(int $score): string
    {
        if ($score >= 100) {
            return "No deficiencies – Excellent performance";
        } elseif ($score >= 67) {
            return "General Revision";
        } elseif ($score >= 34) {
            return "General Knowledge";
        } else {
            return "General Knowledge & Previous Topics";
        }
    }

    private function export(string $html, string $format, string $filename): void
    {
        if ($format === "word") {
            header("Content-Type: application/msword; charset=utf-8");
            header("Content-Disposition: attachment; filename={$filename}.doc");
            echo $html;
            exit;
        }

        require_once __DIR__ . "/../vendor/autoload.php";
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->render();

        header("Content-Type: application/pdf");
        header("Content-Disposition: attachment; filename={$filename}.pdf");
        echo $dompdf->output();
        exit;
    }
}
