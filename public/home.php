<?php
require_once __DIR__ . '/../function/course.php';
require_once __DIR__ . '/../controllers/event/event_controller.php';

$courses = getAllCourses();
$events = new EventController($conn);
$allEvents = $events->getAllEvents();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | Portal</title>
    <script src="./assets/js/jquery-3.7.1.min.js"></script>
    <script src="./assets/js/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="./output.css">
</head>

<!-- Change 1: Allow body to scroll on mobile, lock it on desktop -->

<body
    class="bg-regBg font-sans text-regBlue antialiased min-h-screen lg:h-screen overflow-y-auto lg:overflow-hidden flex flex-col">

    <header class="bg-white border-b border-regBorder px-6 py-4 sticky top-0 z-50">
        <?php include "./includes/navbar.php" ?>
    </header>

    <!-- Change 2: Remove overflow-hidden on mobile to allow natural page flow -->
    <div class="flex-1 max-w-7xl w-full mx-auto p-4 lg:p-6 overflow-visible lg:overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 h-auto lg:h-full">

            <!-- LEFT COLUMN: Controls -->
            <aside class="col-span-1 lg:col-span-5 flex flex-col h-auto lg:h-full">
                <div class="reg-card flex flex-col h-full !p-6">

                    <!-- 1. Event Selection -->
                    <div class="mb-4 lg:mb-6 p-4 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                        <label class="block text-[10px] font-bold text-regBlue uppercase tracking-wider mb-2">1. Select
                            Active Event *</label>
                        <select id="eventSelector"
                            class="w-full h-12 px-4 rounded-xl border-2 border-white shadow-sm text-sm focus:ring-2 focus:ring-goldPrimary outline-none transition-all cursor-pointer font-bold">
                            <option value="">-- Choose an Event --</option>
                            <?php foreach ($allEvents as $e): ?>
                                <option value="<?= htmlspecialchars($e['event_id']); ?>">
                                    <?= htmlspecialchars($e['event_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- 2. Attendance Status -->
                    <div class="mb-4 lg:mb-6">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">2. Set
                            Status</label>
                        <div class="grid grid-cols-2 gap-2 p-1 bg-gray-100 rounded-xl">
                            <label class="cursor-pointer">
                                <input type="radio" name="attendance_status" value="IN" class="hidden peer" checked>
                                <div
                                    class="text-center py-2 rounded-lg font-bold text-xs transition-all peer-checked:bg-emerald-500 peer-checked:text-white text-gray-500">
                                    TIME IN
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="attendance_status" value="OUT" class="hidden peer">
                                <div
                                    class="text-center py-2 rounded-lg font-bold text-xs transition-all peer-checked:bg-rose-500 peer-checked:text-white text-gray-500">
                                    TIME OUT
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Search & Course Filter -->
                    <div class="flex-1 overflow-y-auto custom-scroll pr-1 space-y-6 max-h-[400px] lg:max-h-none">
                        <div class="group">
                            <label
                                class="block text-[10px] font-bold uppercase tracking-widest text-regBlue/60 mb-2">Search
                                Student Name</label>
                            <input type="text" id="searchBar" placeholder="Ex: John Doe..."
                                class="!h-10 w-full px-4 border-2 border-regBorder rounded-xl focus:border-goldPrimary outline-none transition-all">
                        </div>

                        <div>
                            <label
                                class="block text-[10px] font-bold uppercase tracking-widest text-regBlue/60 mb-3">Filter
                                by Course</label>
                            <div id="courseFilters" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-2 gap-2">
                                <?php foreach ($courses as $c): ?>
                                    <label class="cursor-pointer group">
                                        <input type="radio" name="course_selection"
                                            value="<?= htmlspecialchars($c['course_name']) ?>"
                                            class="course-radio hidden peer">
                                        <div
                                            class="text-center py-2 px-1 border-2 border-regBorder rounded-lg text-regBlue bg-white transition-all peer-checked:bg-regBlue peer-checked:text-white peer-checked:border-regBlue">
                                            <span
                                                class="block font-bold text-[10px] uppercase"><?= htmlspecialchars($c['course_acronym']); ?></span>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" id="clearFilters"
                                class="mt-3 text-[10px] font-bold text-slate-400 hover:text-goldDark uppercase tracking-wider">✕
                                Clear selection</button>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- RIGHT COLUMN: Results Section -->
            <!-- Change 3: Set a fixed height on mobile so the internal scroll still works for results -->
            <main class="lg:col-span-7 h-[500px] lg:h-full overflow-hidden flex flex-col mb-10 lg:mb-0">
                <div class="bg-white rounded-2xl shadow-xl border border-slate-100 flex flex-col h-full">
                    <div
                        class="px-6 py-4 border-b border-slate-50 flex items-center justify-between bg-slate-50/50 rounded-t-2xl">
                        <div class="flex items-center space-x-2">
                            <h3 id="listHeader"
                                class="font-heading font-bold text-sm lg:text-base text-regBlue uppercase text-nowrap">
                                Live Activity</h3>
                            <span id="liveIndicator" class="flex h-2 w-2">
                                <span
                                    class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                        </div>
                        <span id="resultCount" class="status-badge status-late hidden">0 found</span>
                    </div>

                    <div id="searchResults" class="custom-scroll flex-1 overflow-y-auto p-4 lg:p-6 space-y-3">
                        <!-- Content loaded via AJAX -->
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // ... (Keep your existing script exactly as it is, it works perfectly) ...
        let autoRefreshInterval;

        function registerStudent(buttonElement, pid) {
            const eventId = $('#eventSelector').val();
            const status = $('input[name="attendance_status"]:checked').val();
            const $btn = $(buttonElement);
            const originalHtml = $btn.html();

            if (!eventId) {
                Swal.fire({ icon: 'warning', title: 'Required', text: 'Select an event.' });
                return;
            }

            $btn.prop('disabled', true).addClass('opacity-50').html('...');

            $.ajax({
                url: '../controllers/student/register_student.php',
                method: 'POST',
                data: { pid: pid, event_id: eventId, status: status },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        Swal.fire({ icon: 'success', title: response.message, timer: 1000, showConfirmButton: false, toast: true, position: 'top-end' });
                        refreshUI();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                        $btn.prop('disabled', false).removeClass('opacity-50').html(originalHtml);
                    }
                }
            });
        }

        function refreshUI() {
            const nameQuery = $('#searchBar').val().trim();
            const eventId = $('#eventSelector').val();
            const status = $('input[name="attendance_status"]:checked').val();
            const selectedCourse = $('.course-radio:checked').val() || "";

            if (nameQuery === "" && selectedCourse === "") {
                $('#listHeader').text('Live Activity');
                $('#liveIndicator').removeClass('hidden');
                $('#resultCount').addClass('hidden');

                $.ajax({
                    url: '../function/fetch_recent.php',
                    method: 'POST',
                    data: { event_id: eventId, status: status },
                    success: function (data) {
                        $('#searchResults').html(data);
                    }
                });
            } else {
                $('#listHeader').text('Search Results');
                $('#liveIndicator').addClass('hidden');

                $.ajax({
                    url: '../function/fetch_students.php',
                    method: 'POST',
                    data: { name: nameQuery, course: selectedCourse, event_id: eventId, status: status },
                    success: function (data) {
                        $('#searchResults').html(data);
                        let count = $('.student-entry').length;
                        $('#resultCount').removeClass('hidden').text(count + ' found');
                    }
                });
            }
        }

        $(document).ready(function () {
            refreshUI();
            $('#searchBar').on('keyup', refreshUI);
            $('.course-radio, #eventSelector, input[name="attendance_status"]').on('change', refreshUI);
            $('#clearFilters').on('click', function () {
                $('#searchBar').val('');
                $('.course-radio').prop('checked', false);
                refreshUI();
            });
            setInterval(function () {
                const isSearching = $('#searchBar').val().trim() !== "" || $('.course-radio:checked').length > 0;
                if (!isSearching) { refreshUI(); }
            }, 5000);
        });
    </script>
</body>

</html>