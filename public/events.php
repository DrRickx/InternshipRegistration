<?php
require_once __DIR__ . '/../controllers/event/event_controller.php';
// Assuming $conn is initialized before this
$eventController = new EventController($conn);
$events = $eventController->getAllEvents();

function getEventStatus($date)
{
    $today = date('Y-m-d');
    if ($date == $today)
        return ['label' => 'Today', 'class' => 'status-late animate-pulse'];
    if ($date > $today)
        return ['label' => 'Upcoming', 'class' => 'status-present'];
    return ['label' => 'Completed', 'class' => 'bg-slate-100 text-slate-500 border-slate-200'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events Management | Portal</title>
    <script src="./assets/js/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="./output.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 50;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
        }

        .modal.active {
            display: flex;
        }
    </style>
</head>

<body class="bg-regBg font-sans text-regBlue antialiased h-screen overflow-hidden flex flex-col">

    <header class="bg-white border-b border-regBorder px-6 py-4">
        <?php include "./includes/navbar.php" ?>
    </header>

    <div class="flex items-center justify-between py-3 mt-5 w-full max-w-7xl m-auto px-6">
        <div class="flex items-center gap-2">
            <a href="home.php"
                class="p-2 hover:bg-slate-50 rounded-full transition-colors text-slate-400 hover:text-regBlue border border-transparent hover:border-slate-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="font-heading text-xl font-extrabold leading-none">Events <span>Manager</span></h1>
                <p class="text-slate-500 text-[10px] font-bold uppercase tracking-wider mt-1">Schedule and monitor
                    events.
                </p>
            </div>
        </div>


        <button onclick="toggleModal('addEventModal')" class="btn-attendance group !h-11 shadow-lg shadow-regBlue/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <span>New Event</span>
        </button>
    </div>

    <main class="flex-1 max-w-7xl w-full mx-auto p-6 overflow-hidden flex flex-col gap-6">
        <!-- Filter Bar -->
        <div
            class="flex flex-col md:flex-row gap-4 items-center justify-between bg-white p-4 rounded-2xl shadow-sm border border-slate-100">
            <div class="relative w-full md:w-96">
                <input type="text" id="eventSearch" placeholder="Search event names..."
                    class="!h-10 w-full pl-10 pr-4 border-2 border-regBorder rounded-xl focus:border-goldPrimary">
            </div>
            <div class="text-right">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">Total Events</p>
                <p class="text-xl font-bold text-regBlue"><?= count($events) ?></p>
            </div>
        </div>

        <!-- Scrollable Events Grid -->
        <div class="flex-1 overflow-y-auto custom-scroll pr-2">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pb-6">
                <?php if (empty($events)): ?>
                    <div class="col-span-full py-20 text-center text-slate-400 italic">No events found.</div>
                <?php else: ?>
                    <?php foreach ($events as $event):
                        $status = getEventStatus($event['event_date']);
                        $timestamp = strtotime($event['event_date']);
                        ?>
                        <div
                            class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden group">
                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex justify-between items-start mb-4">
                                    <span
                                        class="status-badge <?= $status['class'] ?> font-bold text-[10px]"><?= $status['label'] ?></span>
                                    <div class="flex gap-2">
                                        <!-- Edit Button -->
                                        <button onclick="openEditModal(<?= htmlspecialchars(json_encode($event)) ?>)"
                                            class="p-1.5 text-slate-400 hover:text-goldPrimary transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                        <!-- Delete Button -->
                                        <form action="../controllers/event/event_actions.php" method="POST"
                                            onsubmit="return confirm('Delete this event?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                                            <button type="submit"
                                                class="p-1.5 text-slate-400 hover:text-red-500 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="flex-1">
                                    <h3 class="font-heading font-bold text-lg text-regBlue mb-1">
                                        <?= htmlspecialchars($event['event_name']) ?>
                                    </h3>
                                    <div class="flex items-center text-xs text-slate-500 gap-2">
                                        <span class="text-goldPrimary font-bold"><?= date('M d, Y', $timestamp) ?></span>
                                    </div>
                                </div>

                                <div class="mt-6 pt-4 border-t border-slate-50 flex items-center justify-between">
                                    <span
                                        class="text-[10px] font-bold text-slate-300 uppercase tracking-widest">#<?= $event['event_id'] ?></span>
                                    <a href="attendance.php?e=<?= $event['event_id'] ?>"
                                        class="flex items-center gap-1.5 text-xs font-bold text-regBlue hover:text-goldPrimary transition-all">
                                        Participants
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- ADD MODAL -->
    <div id="addEventModal" class="modal items-center justify-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl">
            <div class="bg-regBlue p-6 text-white">
                <h2 class="text-xl font-bold">Create New Event</h2>
            </div>
            <form action="../controllers/event/event_actions.php" method="POST" class="p-6 flex flex-col gap-4">
                <input type="hidden" name="action" value="create">
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400">Event Name</label>
                    <input type="text" name="event_name" required
                        class="w-full border-2 border-slate-100 rounded-xl p-3 mt-1 focus:border-goldPrimary outline-none">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400">Date</label>
                    <input type="date" name="event_date" required
                        class="w-full border-2 border-slate-100 rounded-xl p-3 mt-1 focus:border-goldPrimary outline-none">
                </div>
                <div class="flex gap-3 mt-4">
                    <button type="button" onclick="toggleModal('addEventModal')"
                        class="flex-1 py-3 font-bold text-slate-500">Cancel</button>
                    <button type="submit"
                        class="flex-1 py-3 bg-goldPrimary text-white rounded-xl font-bold shadow-lg shadow-goldPrimary/20">Save
                        Event</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div id="editEventModal" class="modal items-center justify-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl">
            <div class="bg-regBlue p-6 text-white">
                <h2 class="text-xl font-bold">Edit Event</h2>
            </div>
            <form action="../controllers/event/event_actions.php" method="POST" class="p-6 flex flex-col gap-4">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="event_id" id="edit_event_id">
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400">Event Name</label>
                    <input type="text" name="event_name" id="edit_event_name" required
                        class="w-full border-2 border-slate-100 rounded-xl p-3 mt-1 focus:border-goldPrimary outline-none">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400">Date</label>
                    <input type="date" name="event_date" id="edit_event_date" required
                        class="w-full border-2 border-slate-100 rounded-xl p-3 mt-1 focus:border-goldPrimary outline-none">
                </div>
                <div class="flex gap-3 mt-4">
                    <button type="button" onclick="toggleModal('editEventModal')"
                        class="flex-1 py-3 font-bold text-slate-500">Cancel</button>
                    <button type="submit"
                        class="flex-1 py-3 bg-regBlue text-white rounded-xl font-bold shadow-lg shadow-regBlue/20">Update
                        Event</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            $(`#${id}`).toggleClass('active');
        }

        function openEditModal(event) {
            $('#edit_event_id').val(event.event_id);
            $('#edit_event_name').val(event.event_name);
            $('#edit_event_date').val(event.event_date);
            toggleModal('editEventModal');
        }

        $(document).ready(function () {
            $('#eventSearch').on('keyup', function () {
                let value = $(this).val().toLowerCase();
                $(".grid > div").filter(function () {
                    $(this).toggle($(this).find('h3').text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
</body>

</html>