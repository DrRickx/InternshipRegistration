<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../function/course.php";

$courses = getAllCourses();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management | Portal</title>
    <script src="./assets/js/jquery-3.7.1.min.js"></script>
    <script src="./assets/js/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="./output.css">
    <style>
        body:not(.swal2-shown) {
            pointer-events: auto !important;
        }

        .student-item {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .student-item:hover {
            transform: translateX(4px);
            border-left: 4px solid var(--color-goldPrimary);
        }

        /* Ensure the form container doesn't overflow internally if the screen is short */
        .form-container {
            max-height: calc(100vh - 160px);
        }
    </style>
</head>

<body class="bg-regBg font-sans text-regBlue antialiased h-screen overflow-hidden flex flex-col">

    <header class="bg-regWhite border-b border-regBorder px-6 py-3 shadow-sm z-10">
        <?php include "./includes/navbar.php" ?>
    </header>

    <div class="flex-1 max-w-7xl w-full mx-auto p-4 lg:p-6 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 h-full">

            <!-- LEFT COLUMN: Student Directory -->
            <aside class="lg:col-span-7 flex flex-col h-full overflow-hidden">
                <div
                    class="bg-regWhite rounded-2xl shadow-xl border border-regBorder flex flex-col h-full overflow-hidden">
                    <div class="p-5 border-b border-regBorder bg-slate-50/50">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3
                                    class="font-heading font-bold text-lg text-regBlue tracking-tight leading-none uppercase">
                                    Student Directory</h3>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.15em] mt-1">
                                    Database Records</p>
                            </div>
                            <span id="resultCount" class="status-badge status-late !py-0.5 !px-2 text-[10px]">0
                                Total</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div class="relative group">
                                <input type="text" id="searchBar" placeholder="Search name..."
                                    class="!h-10 w-full !pl-10 !rounded-xl !text-sm">
                                <div
                                    class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-goldPrimary transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </div>
                            </div>
                            <select id="courseFilter" class="!h-10 !rounded-xl text-xs font-semibold">
                                <option value="">All Courses</option>
                                <?php foreach ($courses as $c): ?>
                                    <option value="<?= htmlspecialchars($c['course_acronym']); ?>">


                                        <?= htmlspecialchars($c['course_acronym']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div id="searchResults" class="custom-scroll flex-1 overflow-y-auto p-5 space-y-2 bg-regWhite">
                        <!-- Loaded via JS -->
                    </div>
                </div>
            </aside>

            <!-- RIGHT COLUMN: Add Student Form -->
            <main class="lg:col-span-5 flex flex-col h-full overflow-hidden">
                <div class="reg-card flex flex-col h-full !p-6 shadow-2xl">

                    <div class="mb-5 flex items-center gap-3">
                        <div class="p-2.5 md-shadow border-regborder">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                        </div>
                        <div>
                            <h2 id="formTitle"
                                class="font-heading font-bold text-lg text-regBlue leading-none tracking-tight">Register
                                Student</h2>
                            <p class="text-[10px] text-slate-400 uppercase tracking-widest font-extrabold mt-1">Profile
                                Entry</p>
                        </div>
                    </div>

                    <form id="studentRegistrationForm" class="flex-1 flex flex-col overflow-hidden form-container">
                        <input type="hidden" name="student_id" id="student_id">
                        <input type="hidden" name="action" value="save">

                        <div class="space-y-3 pr-1">
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-regBlue/60 uppercase tracking-widest mb-1 ml-1">Surname
                                    *</label>
                                <input type="text" name="last_name" placeholder="Last name" required
                                    class="!h-10 !text-sm">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label
                                        class="block text-[10px] font-bold text-regBlue/60 uppercase tracking-widest mb-1 ml-1">First
                                        Name *</label>
                                    <input type="text" name="first_name" placeholder="First name" required
                                        class="!h-10 !text-sm">
                                </div>
                                <div>
                                    <label
                                        class="block text-[10px] font-bold text-regBlue/60 uppercase tracking-widest mb-1 ml-1">Middle
                                        Name</label>
                                    <input type="text" name="middle_name" placeholder="Middle name"
                                        class="!h-10 !text-sm">
                                </div>
                            </div>

                            <div class="pt-3 space-y-3 border-t border-regBorder">
                                <div>
                                    <label
                                        class="block text-[10px] font-bold text-regBlue/60 uppercase tracking-widest mb-1 ml-1">Course
                                        Program *</label>
                                    <select name="course_id" id="courseSelect" required
                                        class="!h-10 font-semibold text-xs">
                                        <option value="">-- Select Course --</option>
                                        <?php foreach ($courses as $c): ?>
                                            <option value="<?= $c['course_id'] ?>"><?= $c['course_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div>
                                    <label
                                        class="block text-[10px] font-bold text-regBlue/60 uppercase tracking-widest mb-1 ml-1">Assigned
                                        Section *</label>
                                    <select name="section_id" id="sectionSelect" required
                                        class="!h-10 font-semibold text-xs">
                                        <option value="">-- Choose Course First --</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto pt-4">
                            <button type="submit" id="submitBtn"
                                class="btn-attendance w-full !h-11 text-xs uppercase tracking-widest shadow-lg">
                                <span>Save Student Profile</span>
                            </button>
                            <button type="reset"
                                class="w-full mt-3 text-[10px] font-bold text-slate-400 hover:text-rose-500 uppercase tracking-widest transition-colors">
                                Reset Entries
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            const apiUrl = '../controllers/student/student_api.php';

            loadStudents();

            function unlockUI() {
                $('body').removeClass('swal2-shown swal2-height-auto');
                $('.swal2-container').remove();
                $('body').css({ 'pointer-events': 'auto', 'overflow': '' });
            }

            function loadStudents() {
                $.ajax({
                    url: apiUrl,
                    type: 'GET',
                    data: { action: 'fetch_all' },
                    dataType: 'json',
                    success: function (data) {
                        let html = '';
                        if (!data || data.length === 0) {
                            html = '<div class="text-center py-10"><p class="text-slate-400 text-xs font-medium">No records found.</p></div>';
                        } else {
                            data.forEach(s => {
                                let initial = s.last_name ? s.last_name.charAt(0).toUpperCase() : '?';
                                html += `
                        <div class="student-item flex items-center justify-between p-3 rounded-xl border border-regBorder hover:bg-goldSoft/10 bg-regWhite group" 
                             data-course="${s.course_acronym}">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-white border border-regBorder text-regBlue flex items-center justify-center font-bold text-xs shadow-sm group-hover:border-goldPrimary transition-colors">${initial}</div>
                                <div>
                                    <h4 class="font-bold text-xs text-regBlue uppercase tracking-tight">${s.last_name}, ${s.first_name}</h4>
                                    <p class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest mt-0.5">${s.course_acronym} <span class="mx-0.5 text-goldPrimary">•</span> ${s.section_name}</p>
                                </div>
                            </div>
                            <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button type="button" onclick="editStudent(${s.profile_id})" class="p-1.5 text-goldDark hover:bg-goldSoft/30 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                </button>
                                <button type="button" onclick="deleteStudent(${s.profile_id})" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>`;
                            });
                        }
                        $('#searchResults').html(html);
                        $('#resultCount').text((data ? data.length : 0) + ' Total');
                    }
                });
            }

            function loadSections(courseId, selectedSectionId = null) {
                const sectionSelect = $('#sectionSelect');
                if (!courseId) {
                    sectionSelect.html('<option value="">-- Choose Course First --</option>');
                    return;
                }

                $.ajax({
                    url: apiUrl,
                    type: 'GET',
                    data: { action: 'fetch_sections', course_id: courseId },
                    dataType: 'json',
                    success: function (sections) {
                        let options = '<option value="">-- Select Section --</option>';
                        sections.forEach(sec => {
                            let selected = (selectedSectionId == sec.section_id) ? 'selected' : '';
                            options += `<option value="${sec.section_id}" ${selected}>${sec.section_name}</option>`;
                        });
                        sectionSelect.html(options);
                    }
                });
            }

            $('#courseSelect').on('change', function () {
                loadSections($(this).val());
            });

            $('#studentRegistrationForm').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#submitBtn');
                const originalText = btn.html();

                btn.prop('disabled', true).html('<span>Saving...</span>').addClass('opacity-70');

                $.ajax({
                    url: apiUrl,
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function (res) {
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Profile Saved',
                                text: res.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                unlockUI();
                                resetForm();
                                loadStudents();
                            });
                        } else {
                            Swal.fire('Error', res.message, 'error').then(() => unlockUI());
                        }
                    },
                    error: () => Swal.fire('Error', 'Server error', 'error').then(() => unlockUI()),
                    complete: () => btn.prop('disabled', false).html(originalText).removeClass('opacity-70')
                });
            });

            function resetForm() {
                $('#studentRegistrationForm')[0].reset();
                $('#student_id').val('');
                $('#formTitle').text('Register Student');
                $('#sectionSelect').html('<option value="">-- Choose Course First --</option>');
            }

            window.editStudent = function (id) {
                $.getJSON(apiUrl, { action: 'get_single', id: id }, function (s) {
                    $('#student_id').val(s.profile_id);
                    $('input[name="first_name"]').val(s.first_name);
                    $('input[name="middle_name"]').val(s.middle_name);
                    $('input[name="last_name"]').val(s.last_name);
                    $('#courseSelect').val(s.course_id);
                    loadSections(s.course_id, s.section_id);
                    $('#formTitle').text('Edit Profile');
                });
            };

            window.deleteStudent = function (id) {
                Swal.fire({
                    title: 'Remove Student?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#1e3a8a',
                    confirmButtonText: 'Yes, Delete'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.post(apiUrl, { action: 'delete', id: id }, function () {
                            loadStudents();
                            unlockUI();
                        }, 'json');
                    } else unlockUI();
                });
            };

            function filterDirectory() {
                let searchValue = $('#searchBar').val().toLowerCase();
                let courseValue = $('#courseFilter').val();
                $(".student-item").each(function () {
                    let matchesSearch = $(this).text().toLowerCase().indexOf(searchValue) > -1;
                    let matchesCourse = courseValue === "" || $(this).data('course') === courseValue;
                    $(this).toggle(matchesSearch && matchesCourse);
                });
            }

            $('#searchBar').on('keyup', filterDirectory);
            $('#courseFilter').on('change', filterDirectory);
        });
    </script>
</body>

</html>