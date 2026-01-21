<?php
require_once __DIR__ . "/../controllers/attendance/attendance_controller.php";
require_once __DIR__ . '/../function/course.php';

$eventId = isset($_GET['e']) ? intval($_GET['e']) : 0;
$studentController = new AttendanceController($conn);
$students = $studentController->getAllAttendanceLogsByEvent($eventId);

$eventName = !empty($students) ? $students[0]['event_name'] : "Event Participants";

// Show all the courses
$courses = getAllCourses();

// --- DATA MAPPING FOR LINKED DROPDOWNS ---
$courseSectionMap = [];
$allUniqueSections = [];

foreach ($students as $row) {
    $cAcronym = $row['course_acronym'] ?? $row['course_name'] ?? 'N/A';
    $sName = $row['section_name'] ?? 'N/A';

    if (!isset($courseSectionMap[$cAcronym])) {
        $courseSectionMap[$cAcronym] = [];
    }
    if (!in_array($sName, $courseSectionMap[$cAcronym])) {
        $courseSectionMap[$cAcronym][] = $sName;
    }
    if (!in_array($sName, $allUniqueSections)) {
        $allUniqueSections[] = $sName;
    }
}
sort($allUniqueSections);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Attendance | Portal</title>
    <script src="./assets/js/jquery-3.7.1.min.js"></script>
    <script src="./assets/js/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="./output.css">
    <style>
        .custom-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .student-row {
            transition: all 0.2s ease;
            border-left: 4px solid transparent;
        }

        .row-selected {
            background-color: #f0fdf4 !important;
            border-left-color: #10b981 !important;
        }

        #bulk-action-bar {
            transform: translate(-50%, 100px);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            opacity: 0;
            visibility: hidden;
        }

        #bulk-action-bar.active {
            transform: translate(-50%, 0);
            opacity: 1;
            visibility: visible;
        }

        .status-present {
            background-color: #f0fdf4;
            color: #166534;
            border: 1px solid #dcfce7;
        }

        .exclude-dropdown {
            position: absolute;
            bottom: 100%;
            margin-bottom: 10px;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
            border: 1px solid #e2e8f0;
            min-width: 200px;
            display: none;
            overflow: hidden;
            z-index: 60;
        }

        .exclude-dropdown.show {
            display: block;
            animation: slideIn 0.2s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="bg-regBg font-sans text-regBlue antialiased h-screen overflow-hidden flex flex-col">

    <header class="bg-white border-b border-regBorder px-6 py-4 shadow-sm shrink-0">
        <?php include "./includes/navbar.php" ?>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto p-4 md:p-6 flex flex-col min-h-0 relative">
        <div class="flex items-center justify-between mb-3 w-full max-w-7xl m-auto">
            <div class="flex items-center gap-5">
                <a href="events.php"
                    class="p-2 hover:bg-slate-50 rounded-full transition-colors text-slate-400 hover:text-regBlue border border-transparent hover:border-slate-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="font-heading text-xl font-extrabold text-regBlue leading-none">
                            <?= htmlspecialchars($eventName) ?>
                        </h1>
                        <span
                            class="px-2 py-0.5 rounded bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-widest border border-blue-100">Attendance
                            Log</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="../controllers/attendance/export_attendance.php?e=<?= $eventId ?>"
                    class="hidden md:flex items-center gap-2 px-4 h-10 bg-white border-2 border-regBorder rounded-xl text-xs font-bold text-slate-600 hover:border-regBlue transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Export List (Excel)
                </a>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 xl:grid-cols-[1fr_auto] gap-4 items-center">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <div class="relative col-span-1 sm:col-span-2 lg:col-span-1">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>
                    <input type="text" id="studentSearch" placeholder="Search name..."
                        class="h-11 w-full pl-11 pr-4 border-2 border-slate-200 rounded-xl focus:border-regBlue outline-none text-sm transition-all">
                </div>

                <select id="courseFilter"
                    class="h-11 px-4 border-2 border-slate-200 rounded-xl focus:border-regBlue outline-none text-sm font-bold text-slate-600 bg-white">
                    <option value="ALL">All Courses</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= htmlspecialchars($course['course_acronym']) ?>">
                            <?= htmlspecialchars($course['course_acronym']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select id="sectionFilter"
                    class="h-11 px-4 border-2 border-slate-200 rounded-xl focus:border-regBlue outline-none text-sm font-bold text-slate-600 bg-white">
                    <option value="ALL">All Sections</option>
                    <?php foreach ($allUniqueSections as $section): ?>
                        <option value="<?= htmlspecialchars($section) ?>"><?= htmlspecialchars($section) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex justify-start xl:justify-end">
                <div
                    class="flex items-center gap-2 text-xs font-bold text-slate-500 uppercase tracking-widest bg-slate-100 px-4 py-2 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span id="filtered-count"><?= count($students) ?></span> Participants
                </div>
            </div>
        </div>

        <div class="flex-1 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden flex flex-col mb-4">
            <div class="flex-1 overflow-x-auto">
                <div class="min-w-[1000px] flex flex-col h-full">
                    <div
                        class="grid grid-cols-12 gap-4 px-6 py-4 bg-slate-50 border-b border-slate-100 sticky top-0 z-10">
                        <div class="col-span-1 flex items-center justify-center">
                            <input type="checkbox" id="selectAll"
                                class="w-4 h-4 rounded border-slate-300 text-regBlue focus:ring-regBlue cursor-pointer">
                        </div>
                        <div class="col-span-2 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Student
                            Name</div>
                        <div class="col-span-2 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Course
                        </div>
                        <div class="col-span-2 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Section
                        </div>
                        <div class="col-span-2 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Status
                        </div>
                        <div class="col-span-1 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">In
                        </div>
                        <div class="col-span-1 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Out
                        </div>
                        <div
                            class="col-span-1 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">
                            Actions</div>
                    </div>

                    <div class="flex-1 overflow-y-auto custom-scroll" id="log-table-body">
                        <!-- Empty state placeholder (hidden by default) -->
                        <div id="filter-placeholder"
                            class="hidden flex flex-col items-center justify-center h-64 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-12 mb-3 opacity-20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <p class="font-bold text-sm">No students found matching filters</p>
                        </div>

                        <?php foreach ($students as $row):
                            $statusUpper = strtoupper($row['status'] ?? 'IN');
                            $courseVal = $row['course_acronym'] ?? $row['course_name'] ?? 'N/A';
                            $sectionVal = $row['section_name'] ?? 'N/A';
                            $statusClass = ($statusUpper === 'IN') ? "status-present" : "bg-slate-100 text-slate-600 border-slate-200";
                            ?>
                            <div id="log-row-<?= $row['attendance_id'] ?>" data-course="<?= htmlspecialchars($courseVal) ?>"
                                data-section="<?= htmlspecialchars($sectionVal) ?>"
                                class="student-row grid grid-cols-12 gap-4 px-6 py-4 border-b border-slate-50 items-center hover:bg-slate-50/80 group">

                                <div class="col-span-1 flex items-center justify-center selection-cell">
                                    <?php if ($statusUpper === 'IN'): ?>
                                        <input type="checkbox" value="<?= $row['attendance_id'] ?>"
                                            class="student-checkbox w-4 h-4 rounded border-slate-300 text-regBlue focus:ring-regBlue cursor-pointer">
                                    <?php else: ?>
                                        <div class="w-4 h-4 flex items-center justify-center text-slate-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                                class="size-4">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-span-2 flex items-center gap-3">
                                    <div
                                        class="h-8 w-8 rounded-lg bg-slate-100 flex items-center justify-center font-bold text-slate-600 text-[10px] capitalize shrink-0">
                                        <?= substr($row['first_name'] ?? 'U', 0, 1) . substr($row['last_name'] ?? 'N', 0, 1) ?>
                                    </div>
                                    <div class="truncate">
                                        <p class="font-bold text-sm text-slate-800 leading-tight truncate">
                                            <?= htmlspecialchars($row['full_name']) ?>
                                        </p>
                                        <p class="text-[9px] text-slate-400 uppercase tracking-tighter">ID:
                                            <?= $row['attendance_id'] ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="col-span-2">
                                    <span
                                        class="px-2 py-1 rounded bg-slate-100 text-slate-600 font-bold text-[10px] uppercase border border-slate-200"><?= htmlspecialchars($courseVal) ?></span>
                                </div>
                                <div class="col-span-2 text-xs font-semibold text-slate-600">
                                    <?= htmlspecialchars($sectionVal) ?>
                                </div>
                                <div class="col-span-2">
                                    <span
                                        class="status-badge col-status px-2 py-1 rounded-md text-[10px] font-black uppercase tracking-wider <?= $statusClass ?>"><?= htmlspecialchars($statusUpper) ?></span>
                                </div>
                                <div class="col-span-1 text-xs font-medium text-slate-600 col-time-in">
                                    <?= $row['time_in'] ? date('h:i A', strtotime($row['time_in'])) : '--:--' ?>
                                </div>
                                <div class="col-span-1 text-xs font-medium text-slate-600 col-time-out">
                                    <?= $row['time_out'] ? date('h:i A', strtotime($row['time_out'])) : '--:--' ?>
                                </div>

                                <div class="col-span-1 text-right flex items-center justify-end gap-1">
                                    <?php if ($statusUpper === 'IN'): ?>
                                        <button type="button" onclick="quickTimeOut(<?= $row['attendance_id'] ?>)"
                                            class="p-2 text-emerald-500 hover:bg-emerald-50 rounded-lg transition-colors cursor-pointer"><svg
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" class="size-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                            </svg></button>
                                    <?php endif; ?>
                                    <button type="button" data-id="<?= $row['attendance_id'] ?>"
                                        data-timein="<?= $row['time_in'] ?>" data-status="<?= $statusUpper ?>"
                                        onclick="openEditLogModal(this)"
                                        class="p-2 text-slate-400 hover:text-regBlue cursor-pointer"><svg
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg></button>
                                    <button type="button" onclick="deleteAttendance(<?= $row['attendance_id'] ?>)"
                                        class="p-2 text-slate-400 hover:text-red-500 transition-colors cursor-pointer"><svg
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- BULK ACTION BAR -->
        <div id="bulk-action-bar"
            class="fixed bottom-8 left-1/2 -translate-x-1/2 z-50 flex items-center gap-6 px-6 py-3 bg-regBlue text-white rounded-2xl shadow-2xl border border-white/10">
            <div class="flex flex-col">
                <span class="text-[10px] uppercase tracking-widest opacity-60 font-bold">Selected Records</span>
                <span class="text-lg font-black leading-none"><span id="selected-count">0</span> Students</span>
            </div>
            <div class="h-8 w-px bg-white/20"></div>
            <div class="flex items-center gap-3 relative">
                <button id="excludeMenuBtn"
                    class="flex items-center gap-2 px-4 py-2 text-xs font-bold hover:bg-white/10 rounded-xl transition-colors text-emerald-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg> Exclude Course
                </button>
                <div id="excludeDropdown" class="exclude-dropdown py-2 text-slate-800">
                    <p
                        class="px-4 py-2 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50 mb-1">
                        Click to deselect</p>
                    <div id="exclusion-list"></div>
                </div>
                <button onclick="clearSelection()"
                    class="px-4 py-2 text-xs font-bold hover:bg-white/10 rounded-xl transition-colors">Deselect
                    All</button>
                <button onclick="executeBulkTimeOut()"
                    class="flex items-center gap-2 px-5 py-2.5 bg-emerald-500 hover:bg-emerald-400 text-white rounded-xl text-xs font-black transition-all shadow-lg shadow-emerald-900/40">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg> BULK TIME OUT
                </button>
            </div>
        </div>
    </main>

    <!-- Modal for Edit -->
    <dialog id="edit-attendance-modal"
        class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent border-none p-0">
        <div class="fixed inset-0 bg-regBlue/60 backdrop-blur-sm z-40"></div>
        <div class="relative z-50 flex min-h-full items-center justify-center p-4">
            <div class="reg-card w-full max-w-md bg-white p-6 rounded-2xl shadow-2xl">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-heading text-xl font-bold text-regBlue">Edit Attendance</h3>
                    <button type="button" onclick="document.getElementById('edit-attendance-modal').close()"
                        class="text-slate-400 hover:text-red-500 cursor-pointer p-2"><svg
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg></button>
                </div>
                <form id="editAttendanceForm" class="space-y-5">
                    <input type="hidden" name="log_id" id="modal-log-id">
                    <input type="hidden" name="time_out" id="modal-time-out-val">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Clock
                            In Time</label>
                        <input type="datetime-local" name="time_in" id="modal-time-in"
                            class="w-full border-2 border-slate-100 rounded-xl p-3 outline-none focus:border-regBlue"
                            required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Current
                            Status</label>
                        <select name="status" id="modal-status"
                            class="w-full border-2 border-slate-100 rounded-xl p-3 outline-none focus:border-regBlue font-bold text-slate-700"
                            onchange="checkStatusLogic(this)">
                            <option value="IN">IN</option>
                            <option value="OUT">OUT</option>
                        </select>
                    </div>
                    <div class="flex gap-3 pt-4"><button type="submit"
                            class="flex-1 h-12 bg-regBlue text-white font-bold rounded-xl hover:bg-slate-800 transition-all shadow-lg shadow-regBlue/20">Save
                            Changes</button></div>
                </form>
            </div>
        </div>
    </dialog>

    <script>
        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });

        $(document).ready(function () {
            const courseSectionMap = <?php echo json_encode($courseSectionMap); ?>;
            const allSectionsList = <?php echo json_encode($allUniqueSections); ?>;

            // --- 1. Filter Logic ---
            function applyFilters() {
                const searchText = $('#studentSearch').val().toLowerCase();
                const courseFilter = $('#courseFilter').val();
                const sectionFilter = $('#sectionFilter').val();
                const placeholder = $('#filter-placeholder');
                let visibleCount = 0;

                $('.student-row').each(function () {
                    const row = $(this);
                    const rowText = row.text().toLowerCase();
                    const rowCourse = row.attr('data-course');
                    const rowSection = row.attr('data-section');

                    const matchesSearch = rowText.indexOf(searchText) > -1;
                    // If filter is "ALL", it matches everything
                    const matchesCourse = (courseFilter === 'ALL' || rowCourse === courseFilter);
                    const matchesSection = (sectionFilter === 'ALL' || rowSection === sectionFilter);

                    if (matchesSearch && matchesCourse && matchesSection) {
                        row.show();
                        visibleCount++;
                    } else {
                        row.hide();
                        row.find('.student-checkbox').prop('checked', false);
                    }
                });

                if (visibleCount > 0) {
                    placeholder.addClass('hidden');
                } else {
                    placeholder.removeClass('hidden');
                }

                $('#filtered-count').text(visibleCount);
                updateBulkBtnVisibility();
            }

            // --- Linked Dropdown Logic ---
            $('#courseFilter').on('change', function () {
                const selectedCourse = $(this).val();
                const sectionSelect = $('#sectionFilter');

                sectionSelect.empty();
                sectionSelect.append('<option value="ALL">All Sections</option>');

                let sectionsToShow = [];
                if (selectedCourse === 'ALL') {
                    sectionsToShow = allSectionsList;
                } else if (courseSectionMap[selectedCourse]) {
                    sectionsToShow = courseSectionMap[selectedCourse];
                }

                sectionsToShow.forEach(section => {
                    sectionSelect.append(`<option value="${section}">${section}</option>`);
                });

                applyFilters();
            });

            $('#studentSearch').on('keyup', applyFilters);
            $('#sectionFilter').on('change', applyFilters);

            // --- Selection Handlers ---
            $('#selectAll').on('change', function () {
                const isChecked = $(this).is(':checked');
                $('.student-row:visible .student-checkbox').prop('checked', isChecked);
                updateBulkBtnVisibility();
            });

            $(document).on('change', '.student-checkbox', function () {
                updateBulkBtnVisibility();
                const totalVisible = $('.student-row:visible .student-checkbox').length;
                const checkedVisible = $('.student-row:visible .student-checkbox:checked').length;
                $('#selectAll').prop('checked', totalVisible > 0 && totalVisible === checkedVisible);
            });

            $(document).on('click', function (e) {
                if (!$(e.target).closest('#excludeMenuBtn, #excludeDropdown').length) {
                    $('#excludeDropdown').removeClass('show');
                }
            });

            $('#excludeMenuBtn').on('click', function () { $('#excludeDropdown').toggleClass('show'); });

            // --- Modal AJAX ---
            $('#editAttendanceForm').on('submit', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();
                const logId = $('#modal-log-id').val();
                const submitBtn = $(this).find('button[type="submit"]');

                submitBtn.prop('disabled', true).text('Saving...');
                $.ajax({
                    url: '../controllers/attendance/update_attendance.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            handleUIUpdate(logId, response);
                            document.getElementById('edit-attendance-modal').close();
                            Toast.fire({ icon: 'success', title: 'Attendance updated' });
                        }
                    },
                    complete: function () { submitBtn.prop('disabled', false).text('Save Changes'); }
                });
            });
        });

        function updateBulkBtnVisibility() {
            const selectedCheckboxes = $('.student-checkbox:checked');
            const count = selectedCheckboxes.length;
            const actionBar = $('#bulk-action-bar');
            $('#selected-count').text(count);
            $('.student-row').removeClass('row-selected');
            selectedCheckboxes.closest('.student-row').addClass('row-selected');
            if (count > 0) {
                actionBar.addClass('active');
                populateExclusionList();
            } else {
                actionBar.removeClass('active');
                $('#excludeDropdown').removeClass('show');
            }
        }

        function populateExclusionList() {
            const activeCourses = new Set();
            $('.student-checkbox:checked').each(function () { activeCourses.add($(this).closest('.student-row').attr('data-course')); });
            const listContainer = $('#exclusion-list');
            listContainer.empty();
            activeCourses.forEach(course => {
                const btn = $(`<button type="button" class="w-full text-left px-4 py-2 text-xs font-bold hover:bg-red-50 hover:text-red-600 transition-colors flex justify-between items-center group">${course}<span class="text-[10px] opacity-0 group-hover:opacity-100">Deselect</span></button>`);
                btn.on('click', () => excludeCourse(course));
                listContainer.append(btn);
            });
        }

        function excludeCourse(courseName) {
            const rowsToUncheck = $(`.student-row[data-course="${courseName}"]`).find('.student-checkbox:checked');
            rowsToUncheck.prop('checked', false);
            rowsToUncheck.closest('.student-row').addClass('bg-red-50');
            setTimeout(() => { rowsToUncheck.closest('.student-row').removeClass('bg-red-50'); updateBulkBtnVisibility(); }, 300);
        }

        function clearSelection() { $('.student-checkbox').prop('checked', false); $('#selectAll').prop('checked', false); updateBulkBtnVisibility(); }

        function executeBulkTimeOut() {
            const selectedIds = [];
            $('.student-checkbox:checked').each(function () { selectedIds.push($(this).val()); });
            Swal.fire({
                title: 'Bulk Time Out',
                text: `Confirm clock-out for ${selectedIds.length} students?`,
                icon: 'question', showCancelButton: true, confirmButtonColor: '#10b981', confirmButtonText: 'Confirm Bulk Action',
                customClass: { popup: 'rounded-3xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '../controllers/attendance/bulk_timeout.php',
                        type: 'POST', data: { ids: selectedIds }, dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                selectedIds.forEach(id => {
                                    handleUIUpdate(id, { new_status: 'OUT', new_time_in: $(`#log-row-${id} .col-time-in`).text(), new_time_out: response.formatted_time_out });
                                });
                                clearSelection();
                                Toast.fire({ icon: 'success', title: `${response.count} students timed out` });
                            }
                        }
                    });
                }
            });
        }

        function handleUIUpdate(logId, data) {
            const row = $(`#log-row-${logId}`);
            const statusBadge = row.find('.col-status');
            const selectionCell = row.find('.selection-cell');
            statusBadge.text(data.new_status);
            row.find('.col-time-in').text(data.new_time_in);
            row.find('.col-time-out').text(data.new_time_out);
            if (data.new_status === 'IN') {
                statusBadge.removeClass('bg-slate-100 text-slate-600 border-slate-200').addClass('status-present');
                selectionCell.html(`<input type="checkbox" value="${logId}" class="student-checkbox w-4 h-4 rounded border-slate-300 text-regBlue focus:ring-regBlue cursor-pointer">`);
            } else {
                statusBadge.removeClass('status-present').addClass('bg-slate-100 text-slate-600 border-slate-200');
                selectionCell.html(`<div class="w-4 h-4 flex items-center justify-center text-slate-300"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" /></svg></div>`);
            }
            row.addClass('bg-emerald-50');
            setTimeout(() => row.removeClass('bg-emerald-50'), 2000);
        }

        function quickTimeOut(logId) {
            const timeIn = $(`#log-row-${logId}`).find('button[data-timein]').attr('data-timein');
            const now = new Date();
            const formattedTimeOut = now.toISOString().slice(0, 19).replace('T', ' ');
            $.ajax({
                url: '../controllers/attendance/update_attendance.php',
                type: 'POST', data: { log_id: logId, status: 'OUT', time_in: timeIn, time_out: formattedTimeOut }, dataType: 'json',
                success: function (response) { if (response.success) { handleUIUpdate(logId, response); Toast.fire({ icon: 'success', title: 'Student timed out' }); } }
            });
        }

        function deleteAttendance(logId) {
            Swal.fire({ title: 'Delete record?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', confirmButtonText: 'Yes, Delete', customClass: { popup: 'rounded-3xl' } }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '../controllers/attendance/delete_attendance.php', type: 'POST', data: { log_id: logId }, dataType: 'json',
                        success: function (response) { if (response.success) { $(`#log-row-${logId}`).fadeOut(400, function () { $(this).remove(); $('#filtered-count').text($('.student-row:visible').length); }); Toast.fire({ icon: 'success', title: 'Deleted' }); } }
                    });
                }
            });
        }

        function openEditLogModal(btnElement) {
            const id = btnElement.getAttribute('data-id');
            const timeIn = btnElement.getAttribute('data-timein');
            const status = btnElement.getAttribute('data-status');
            document.getElementById('modal-log-id').value = id;
            document.getElementById('modal-time-in').value = timeIn ? timeIn.replace(' ', 'T').substring(0, 16) : '';
            document.getElementById('modal-status').value = status;
            document.getElementById('modal-time-out-val').value = "";
            document.getElementById('edit-attendance-modal').showModal();
        }

        function checkStatusLogic(select) {
            const timeOutHiddenInput = document.getElementById('modal-time-out-val');
            if (select.value === 'OUT') { const now = new Date(); timeOutHiddenInput.value = now.toISOString().slice(0, 19).replace('T', ' '); } else { timeOutHiddenInput.value = "CLEAR_TIMEOUT"; }
        }
    </script>
</body>

</html>