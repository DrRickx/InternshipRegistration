<?php
require_once __DIR__ . '/../config/config.php';

$nameInput = isset($_POST['name']) ? strtoupper(trim($_POST['name'])) : '';
$courseInput = isset($_POST['course']) ? trim($_POST['course']) : '';
$eventId = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;
$statusMode = isset($_POST['status']) ? $_POST['status'] : 'IN';

if (empty($nameInput) && empty($courseInput)) {
    echo '<div class="text-center py-10 text-slate-400 italic font-sans">Start typing your name or select a course...</div>';
    exit;
}

/** 
 * UPDATED SQL: 
 * active_log_id: Exists if student is currently clocked IN (time_out IS NULL)
 * completed_log_id: Exists if student has already clocked OUT (time_out IS NOT NULL)
 */
$sql = "SELECT s.profile_id, s.first_name, s.middle_name, s.last_name,
               sec.section_name, sec.section_acronym, c.course_name,
               (SELECT attendance_id FROM attendance_logs 
                WHERE profile_id = s.profile_id AND event_id = ? 
                AND time_out IS NULL LIMIT 1) as active_log_id,
               (SELECT attendance_id FROM attendance_logs 
                WHERE profile_id = s.profile_id AND event_id = ? 
                AND time_out IS NOT NULL LIMIT 1) as completed_log_id
        FROM student_profile s
        JOIN course c ON s.course_id = c.course_id
        LEFT JOIN section sec ON s.section_id = sec.section_id
        WHERE 1=1";

$params = [$eventId, $eventId]; // Passed twice for the two subqueries
$types = "ii";

if (!empty($nameInput)) {
    $sql .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR s.middle_name LIKE ?)";
    $searchTerm = "%$nameInput%";
    array_push($params, $searchTerm, $searchTerm, $searchTerm);
    $types .= "sss";
}

if (!empty($courseInput)) {
    $sql .= " AND c.course_name = ?";
    $params[] = $courseInput;
    $types .= "s";
}

$sql .= " ORDER BY s.last_name ASC LIMIT 20";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pid = $row['profile_id'];
            $isAlreadyIn = !empty($row['active_log_id']);
            $isAlreadyOut = !empty($row['completed_log_id']);

            // LOGIC FOR BUTTON TEXT AND COLOR
            if ($statusMode === 'IN') {
                if ($isAlreadyIn) {
                    $btnLabel = "Registered";
                    $btnClass = "bg-emerald-500 cursor-default opacity-80";
                    $btnIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>';
                    $onClick = "return false;";
                } elseif ($isAlreadyOut) {
                    // Case: They already finished the whole cycle
                    $btnLabel = "Done";
                    $btnClass = "bg-slate-500 cursor-default opacity-80";
                    $btnIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>';
                    $onClick = "return false;";
                } else {
                    $btnLabel = "Register";
                    $btnClass = "bg-regBlue hover:bg-goldPrimary shadow-md";
                    $btnIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>';
                    $onClick = "registerStudent(this, $pid)";
                }
            } else {
                // STATUS MODE IS "OUT"
                if ($isAlreadyOut) {
                    // They have already clicked leave
                    $btnLabel = "Finished";
                    $btnClass = "bg-emerald-600 cursor-default opacity-80";
                    $btnIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>';
                    $onClick = "return false;";
                } elseif ($isAlreadyIn) {
                    // They are currently in and CAN click Leave
                    $btnLabel = "Leave";
                    $btnClass = "bg-rose-500 hover:bg-rose-600 shadow-md";
                    $btnIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7" /></svg>';
                    $onClick = "registerStudent(this, $pid)";
                } else {
                    // They haven't even registered yet
                    $btnLabel = "No Entry";
                    $btnClass = "bg-slate-300 text-slate-500 cursor-not-allowed";
                    $btnIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4z" /></svg>';
                    $onClick = "return false;";
                }
            }
            ?>

            <div
                class="student-entry group flex items-center justify-between p-3.5 bg-white rounded-2xl border border-slate-100 hover:border-goldPrimary/50 transition-all duration-300">
                <div class="flex items-center gap-3.5">
                    <!-- Avatar -->
                    <div
                        class="flex-shrink-0 h-10 w-10 flex items-center justify-center rounded-xl bg-slate-100 text-slate-600 group-hover:bg-goldPrimary group-hover:text-white font-bold transition-colors">
                        <?= substr($row['first_name'], 0, 1); ?>
                    </div>

                    <div>
                        <h4 class="font-bold text-slate-800 text-sm">
                            <?= htmlspecialchars("{$row['last_name']}, {$row['first_name']}"); ?>
                        </h4>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span
                                class="text-[9px] font-black bg-slate-100 px-1.5 py-0.5 rounded text-slate-500 uppercase tracking-tight">
                                <?= htmlspecialchars($row['course_name']); ?>
                            </span>
                            <span class="text-[10px] font-bold text-slate-400">
                                <?= htmlspecialchars($row['section_acronym'] ?? 'N/A') ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- ACTION BUTTON -->
                <button onclick="<?= $onClick ?>"
                    class="flex-shrink-0 flex items-center justify-center h-9 px-4 rounded-xl font-bold text-xs text-white transition-all duration-200 active:scale-95 <?= $btnClass ?>">
                    <span><?= $btnLabel ?></span>
                    <?= $btnIcon ?>
                </button>
            </div>

            <?php
        }
    } else {
        echo '<div class="text-center py-12 text-slate-500 italic">No students found.</div>';
    }
}
?>