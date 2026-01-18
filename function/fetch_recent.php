<?php
require_once __DIR__ . '/../config/config.php';

$event_id = $_POST['event_id'] ?? 0;
$status = $_POST['status'] ?? 'IN';

// 1. Determine the filter and ordering based on status
// If status is OUT, we only want people who have a time_out value.
$statusFilter = ($status === 'OUT') ? "AND a.time_out IS NOT NULL" : "AND a.time_in IS NOT NULL";
$orderBy = ($status === 'OUT') ? "a.time_out DESC" : "a.time_in DESC";

// 2. Updated SQL with dynamic filter
$sql = "SELECT s.first_name, s.last_name, c.course_acronym, s.profile_id,
               a.time_in, a.time_out
        FROM attendance_logs a
        INNER JOIN student_profile s ON a.profile_id = s.profile_id
        LEFT JOIN course c ON s.course_id = c.course_id
        WHERE a.event_id = ? 
        AND DATE(a.time_in) = CURDATE()
        $statusFilter 
        ORDER BY $orderBy 
        LIMIT 15";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $fullName = htmlspecialchars($row['first_name'] . ' ' . $row['last_name']);
        $initial = strtoupper(substr($row['first_name'], 0, 1));
        $course = $row['course_acronym'];
        ?>

        <div
            class="student-entry flex items-center justify-between p-4 bg-white border border-regBorder rounded-xl shadow-sm animate-in fade-in duration-500">
            <div class="flex items-center space-x-4">
                <div
                    class="h-10 w-10 bg-slate-100 text-regBlue flex items-center justify-center rounded-full font-bold border border-slate-200">
                    <?= $initial ?>
                </div>
                <div>
                    <h4 class="font-bold text-regBlue"><?= $fullName ?></h4>
                    <p class="text-[10px] text-slate-400 font-medium uppercase tracking-tighter"><?= $course ?></p>
                </div>
            </div>

            <button disabled
                class="flex items-center px-4 py-2 rounded-lg font-bold text-xs transition-all bg-emerald-500 text-white opacity-80 cursor-default">
                <span><?= ($status === 'IN') ? 'Registered' : 'Finished' ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1.5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </button>
        </div>

        <?php
    }
} else {
    // This will now correctly trigger if no one has Timed Out yet when status is 'OUT'
    $message = ($status === 'OUT') ? "No one has timed out yet..." : "Waiting for registrations...";
    echo '<div class="text-center py-20 text-slate-300 italic text-sm">' . $message . '</div>';
}
?>