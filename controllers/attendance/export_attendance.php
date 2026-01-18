<?php
ini_set('memory_limit', '512M');
set_time_limit(120);

require_once __DIR__ . "/../../vendor/autoload.php";
require_once __DIR__ . "/attendance_controller.php";

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$eventId = isset($_GET['e']) ? intval($_GET['e']) : 0;
if ($eventId === 0)
    die("Invalid Event ID");

$studentController = new AttendanceController($conn);
$students = $studentController->getAllAttendanceLogsByEvent($eventId);

if (empty($students))
    die("No data found to export.");

// --- 1. DATA GROUPING ---
$groupedSheets = [];
foreach ($students as $row) {
    $course = !empty($row['course_acronym']) ? trim($row['course_acronym']) : (!empty($row['course_name']) ? trim($row['course_name']) : 'No Course');
    $section = !empty($row['section_name']) ? trim($row['section_name']) : 'No Section';
    $groupKey = $course . " | " . $section;
    $groupedSheets[$groupKey][] = $row;
}

ksort($groupedSheets);
foreach ($groupedSheets as $key => &$list) {
    usort($list, function ($a, $b) {
        return strcasecmp($a['last_name'] ?? '', $b['last_name'] ?? '');
    });
}

// --- 2. SETUP SPREADSHEET ---
$templatePath = __DIR__ . "/templates/export-internship-template.xlsx";

if (file_exists($templatePath)) {
    $spreadsheet = IOFactory::load($templatePath);
} else {
    $spreadsheet = new Spreadsheet();
    $spreadsheet->getActiveSheet()->setCellValue('A1', 'Attendance Report');
    $spreadsheet->getActiveSheet()->setCellValue('A2', 'Name')->setCellValue('B2', 'Course')->setCellValue('C2', 'Section');
}

// We identify the first sheet as our "Clean Template"
// We will NOT write any data to this specific sheet index
$masterTemplate = $spreadsheet->getSheet(0);
$masterTemplate->setTitle('TEMP_MASTER');

// --- 3. GENERATE THE DATA ---
$usedTitles = [];

foreach ($groupedSheets as $groupName => $studentList) {

    // STEP A: Internal Clone (This is safer than External Clone)
    $newSheet = clone $masterTemplate;

    // STEP B: Sanitize and handle titles
    $sanitizedTitle = substr(preg_replace('/[\\\\\/*?\[\]:]/', '', $groupName), 0, 31);
    $finalTitle = $sanitizedTitle;
    $count = 1;
    while (in_array(strtolower($finalTitle), $usedTitles)) {
        $suffix = " ($count)";
        $finalTitle = substr($sanitizedTitle, 0, 31 - strlen($suffix)) . $suffix;
        $count++;
    }
    $usedTitles[] = strtolower($finalTitle);

    $newSheet->setTitle($finalTitle);

    // STEP C: Add the cloned sheet to the same spreadsheet object
    $spreadsheet->addSheet($newSheet);

    // STEP D: Write data to the new sheet
    $currentRow = 3;
    foreach ($studentList as $student) {
        $newSheet->setCellValue('A' . $currentRow, mb_strtoupper($student['full_name']));
        $newSheet->setCellValue('B' . $currentRow, $student['course_name'] ?? $student['course_acronym'] ?? 'N/A');
        $newSheet->setCellValue('C' . $currentRow, $student['section_name'] ?? 'N/A');
        $currentRow++;
    }

    // STEP E: Apply Formatting
    $lastRow = $currentRow - 1;
    if ($lastRow >= 3) {
        $newSheet->getStyle("A3:C{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
    }

    // Autofit column widths
    foreach (range('A', 'C') as $col) {
        $newSheet->getColumnDimension($col)->setAutoSize(true);
    }
}

// --- 4. CLEANUP ---
// Remove the original "TEMP_MASTER" sheet so it's not in the final download
// It's at index 0 because it was the first sheet loaded
$spreadsheet->removeSheetByIndex(0);

// Set the first generated section as the active tab
$spreadsheet->setActiveSheetIndex(0);

// --- 5. EXPORT ---
$eventName = $students[0]['event_name'] ?? "Attendance";
$safeEventName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $eventName);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $safeEventName . '_Report.xlsx"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit;