<?php
require_once 'auth.php';
requireLogin();

require_once 'config.php';

$userId = $_SESSION['user_id'];
$notificationsStmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$notificationsStmt->execute([$userId]);
$notifications = $notificationsStmt->fetchAll(PDO::FETCH_ASSOC);

$unreadNotificationsStmt = $pdo->prepare("SELECT COUNT(*) AS unread_count FROM notifications WHERE user_id = ? AND is_read = FALSE");
$unreadNotificationsStmt->execute([$userId]);
$unreadCount = $unreadNotificationsStmt->fetch(PDO::FETCH_ASSOC)['unread_count'];

$searchTerm = $_GET['search'] ?? '';

// Add this if you fetch classrooms in PHP (for server-side rendering)
$sql = "SELECT c.*, d.description, d.capacity, d.building, d.floor, d.equipment, d.image_url
        FROM classrooms c
        JOIN classroom_details d ON c.id = d.classroom_id
        WHERE c.status = 'available'
        ORDER BY c.room_number";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$classrooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PUP Classroom Reservation System - ISKEDMO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        /* ... (Your existing CSS styles) ... */
        .classroom-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #dee2e6;
        }

        .card {
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .notification-unread {
            font-weight: bold;
            background-color: #fff3cd;
            /* Light yellow for unread */
        }
        /* Style for the loading spinner */
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }
        .loading-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 200px; /* Adjust as needed */
        }

        .search-container {
            display: flex;
            align-items: center;
            margin-right: 15px;
            position: relative;
        }

        .search-input-wrapper {
            overflow: hidden;
            width: 0;
            transition: width 0.3s ease-in-out, opacity 0.3s ease-in-out;
            opacity: 0;
            margin-left: 0;
            display: flex;
        }

        .search-input-wrapper.active {
            width: 200px;
            opacity: 1;
            margin-left: 10px;
        }

        .search-input-wrapper .form-control {
            border-radius: 5px;
            border: 1px solid #ced4da;
            height: 38px;
        }

        .search-icon-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 0 5px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-icon-btn:focus {
            outline: none;
            box-shadow: none;
        }

        .navbar-nav {
            align-items: center;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #810504">
        <div class="container-fluid">
            <img src="../assets/pup-logo-Polytechnic_University_of_the_Philippines.svg" alt="logo" class="logo mx-3"
                style="width:50px; height:50px;">
            <a class="navbar-brand" href="index.php">ISKEDMO</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <div class="search-container">
                        <button class="search-icon-btn" id="toggleSearchBtn" aria-label="Toggle Search">
                            <i class="bi bi-search"></i>
                        </button>
                        <div class="search-input-wrapper" id="searchInputWrapper">
                            <input class="form-control" type="search" id="classroomSearchInput"
                                placeholder="Search..." aria-label="Search" value="<?= htmlspecialchars($searchTerm) ?>">
                        </div>
                    </div>

                    <span class="navbar-text me-3 text-white">
                        Welcome,
                        <?= htmlspecialchars($_SESSION['full_name']) ?>
                        <?php if (isAdmin()): ?>
                        <span class="badge bg-warning text-dark">Admin</span>
                        <?php endif; ?>
                    </span>

                    <?php if (isAdmin()): ?>
                    <a class="nav-link text-white me-3" href="admin.php">Admin Panel</a>
                    <?php endif; ?>

                    <a class="nav-link text-white me-3" href="#" id="notificationsTabLink">
                        Notifications
                        <?php if ($unreadCount > 0): ?>
                        <span class="badge bg-danger rounded-pill" id="unreadNotificationBadge">
                            <?= $unreadCount ?>
                        </span>
                        <?php endif; ?>
                    </a>

                    <a class="nav-link text-white" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <?php if (isset($_SESSION['reservation_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['reservation_success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['reservation_success']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['reservation_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['reservation_error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['reservation_error']); ?>
        <?php endif; ?>

        <ul class="nav nav-tabs" id="userTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= (!isset($_GET['tab']) || $_GET['tab'] === 'classrooms') ? 'active' : '' ?>"
                    id="classrooms-tab" data-bs-toggle="tab" data-bs-target="#classrooms" type="button">
                    Available Classrooms
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link <?= (isset($_GET['tab']) && $_GET['tab'] === 'notifications') ? 'active' : '' ?>"
                    id="notifications-tab" data-bs-toggle="tab" data-bs-target="#notifications" type="button">
                    Notifications
                    <?php if ($unreadCount > 0): ?>
                    <span class="badge bg-danger rounded-pill" id="unreadNotificationBadgeTab">
                        <?= $unreadCount ?>
                    </span>
                    <?php endif; ?>
                </button>
            </li>
        </ul>

        <div class="tab-content" id="userTabsContent">
            <div class="tab-pane fade <?= (!isset($_GET['tab']) || $_GET['tab'] === 'classrooms') ? 'show active' : '' ?>"
                id="classrooms">
                <div class="row">
                    <div class="col-12">
                        <h1 class="text-center mb-4 mt-3">Available Classrooms</h1>
                    </div>
                </div>

                <div class="row" id="classroomListContainer">
                    <div class="col-12 loading-container">
                        <div class="spinner-border text-warning" role="status">
                            <span class="visually-hidden">Loading classrooms...</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade <?= (isset($_GET['tab']) && $_GET['tab'] === 'notifications') ? 'show active' : '' ?>"
                id="notifications">
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Your Notifications</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($notifications)): ?>
                        <div class="alert alert-info">You have no notifications.</div>
                        <?php else: ?>
                        <ul class="list-group" id="notificationList">
                            <?php foreach ($notifications as $notification): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center
                                        alert alert-<?= htmlspecialchars($notification['type']) ?>
                                        <?= $notification['is_read'] ? '' : 'notification-unread' ?>"
                                        data-notification-id="<?= $notification['id'] ?>">
                                <div>
                                    <?= $notification['message'] ?>
                                    <div class="text-muted small">
                                        <?= date('M d, Y H:i A', strtotime($notification['created_at'])) ?>
                                    </div>
                                </div>
                                <?php if (!$notification['is_read']): ?>
                                <button type="button" class="btn btn-sm btn-outline-secondary mark-read-btn"
                                        data-notification-id="<?= $notification['id'] ?>">Mark as Read</button>
                                <?php else: ?>
                                <span class="badge bg-secondary">Read</span>
                                <?php endif; ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="reservationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reserve Classroom</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 id="modalRoomTitle"></h6>
                            <p id="modalRoomDescription" class="text-muted"></p>
                        </div>
                    </div>

                    <form id="reservationForm" method="POST" action="reserve.php">
                        <input type="hidden" id="classroomId" name="classroom_id">
                        <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="reservationDate" class="form-label">Select Date:</label>
                                <input type="date" class="form-control" id="reservationDate" name="reservation_date"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <button type="button" class="btn btn-warning" onclick="checkAvailability()">
                                Check Availability
                            </button>
                        </div>

                        <div id="timeSlots" class="my-3"></div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="reservedBy" class="form-label">Reserved By:</label>
                                <input type="text" class="form-control" id="reservedBy" name="reserved_by"
                                    value="<?= htmlspecialchars($_SESSION['full_name']) ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="contactInfo" class="form-label">Contact Info:</label>
                                <input type="text" class="form-control" id="contactInfo" name="contact_info">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="course" class="form-label">Course:</label>
                                <input type="text" class="form-control" id="course" name="course">
                            </div>
                            <div class="col-md-4">
                                <label for="year" class="form-label">Year:</label>
                                <input type="text" class="form-control" id="year" name="year">
                            </div>
                            <div class="col-md-4">
                                <label for="section" class="form-label">Section:</label>
                                <input type="text" class="form-control" id="section" name="section">
                            </div>
                        </div>


                        <div class="mb-3">
                            <label for="purpose" class="form-label">Purpose:</label>
                            <textarea class="form-control" id="purpose" name="purpose" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="reservationForm" class="btn btn-warning">Confirm Reservation</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedTimeSlot = null;
        let searchTimeout;

        function escapeHtml(text) {
            const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
            return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
        }

        // Reservation Modal Functions (same as before)
        function openReservationModal(id, roomNumber, roomName, description) {
            document.getElementById('classroomId').value = id;
            document.getElementById('modalRoomTitle').textContent = roomNumber + ' - ' + roomName;
            document.getElementById('modalRoomDescription').textContent = description;
            document.getElementById('timeSlots').innerHTML = '';
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('reservationDate').setAttribute('min', today);
            document.getElementById('reservationDate').value = today;
        }

        function checkAvailability() {
            const classroomId = document.getElementById('classroomId').value;
            const date = document.getElementById('reservationDate').value;
            if (!date) { alert('Please select a date first'); return; }
            fetch('get_availability.php', {
                method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded', },
                body: 'classroom_id=' + classroomId + '&date=' + date
            }).then(response => response.json()).then(displayTimeSlots).catch(error => { console.error('Error:', error); alert('Error checking availability'); });
        }

        function displayTimeSlots(slots) {
            const container = document.getElementById('timeSlots');
            let html = '<h6>Available Time Slots:</h6><div class="row">';
            if (slots.length === 0) { html += '<p class="text-muted">No time slots available for this date.</p>'; } else {
                slots.forEach(slot => {
                    const isAvailable = !slot.reserved_by;
                    const buttonClass = isAvailable ? 'btn-outline-success' : 'btn-outline-danger';
                    const disabled = isAvailable ? '' : 'disabled';
                    const reservedText = isAvailable ? '' : `<br><small>Reserved by: ${slot.reserved_by}</small>`;
                    html += `<div class="col-md-6 mb-2"><button type="button" class="btn ${buttonClass} w-100 ${disabled}" onclick="selectTimeSlot(${slot.id}, '${slot.slot_label}')" ${disabled}>${slot.slot_label}${reservedText}</button></div>`;
                });
            }
            html += '</div>'; container.innerHTML = html;
        }

        function selectTimeSlot(slotId, slotLabel) {
            selectedTimeSlot = slotId;
            document.querySelectorAll('#timeSlots .btn').forEach(btn => {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-success');
            });
            event.target.classList.remove('btn-outline-success');
            event.target.classList.add('btn-success');
            const existingInput = document.getElementById('selectedTimeSlot');
            if (existingInput) { existingInput.remove(); }
            const input = document.createElement('input');
            input.type = 'hidden'; input.id = 'selectedTimeSlot'; input.name = 'time_slot_id'; input.value = slotId;
            document.getElementById('reservationForm').appendChild(input);
        }

        // Function to fetch and display classrooms (same as before)
        function fetchClassrooms(searchTerm = '') {
            const container = document.getElementById('classroomListContainer');
            container.innerHTML = `
                <div class="col-12 loading-container">
                    <div class="spinner-border text-warning" role="status">
                        <span class="visually-hidden">Loading classrooms...</span>
                    </div>
                </div>
            `;
            fetch(`search_classrooms.php?search=${encodeURIComponent(searchTerm)}`)
                .then(response => {
                    if (!response.ok) { throw new Error('Network response was not ok'); }
                    return response.json();
                })
                .then(classrooms => {
                    let html = '';
                    if (classrooms.length === 0) {
                        html = `<div class="col-12"><div class="alert alert-info text-center" role="alert">${searchTerm ? `No classrooms found matching "${escapeHtml(searchTerm)}".` : 'No available classrooms at this time.'}</div></div>`;
                    } else {
                        classrooms.forEach(classroom => {
                            html += `<div class="col-md-4 mb-4"><div class="card h-100 shadow-lg">${classroom.image_url ? `<img src="${escapeHtml(classroom.image_url)}" alt="${escapeHtml(classroom.room_name)}" class="classroom-image">` : `<div class="classroom-image bg-light d-flex align-items-center justify-content-center"><span class="text-muted">No Image Available</span></div>`}
                                <div class="card-header text-white d-flex justify-content-center" style="background-color: #810504"><h5 class="card-title mb-0">${escapeHtml(classroom.room_number)}</h5></div>
                                <div class="card-body d-flex justify-content-center align-items-center row"><h6 class="card-subtitle mb-2 d-flex justify-content-center">${escapeHtml(classroom.room_name)}</h6><p class="card-text"><div class="text-muted">${classroom.description ? `<small class="text-muted ">${escapeHtml(classroom.description)}</small><br>` : ''}</div>
                                <div class="text"><strong>Capacity:</strong> ${classroom.capacity} students<br></div><div class="text"><strong>Building:</strong> ${escapeHtml(classroom.building)}<br></div>
                                <div class="text"><strong>Floor:</strong> ${classroom.floor}<br></div><div class="text">${classroom.equipment ? `<strong>Equipment:</strong> ${escapeHtml(classroom.equipment)}` : ''}</div></p></div>
                                <div class="card-footer d-flex justify-content-center align-items-center"><button type="button" class="btn btn-warning w-50" data-bs-toggle="modal" data-bs-target="#reservationModal" onclick="openReservationModal(${classroom.id}, '${escapeHtml(classroom.room_number)}', '${escapeHtml(classroom.room_name)}', '${escapeHtml(classroom.description)}')">Reserve Room</button></div></div></div>`;
                        });
                    }
                    container.innerHTML = html;
                })
                .catch(error => {
                    console.error('Error fetching classrooms:', error);
                    container.innerHTML = `<div class="col-12"><div class="alert alert-danger text-center" role="alert">Failed to load classrooms. Please try again later.</div></div>`;
                });
        }


        document.addEventListener('DOMContentLoaded', function () {
            const toggleSearchBtn = document.getElementById('toggleSearchBtn');
            const searchInputWrapper = document.getElementById('searchInputWrapper');
            const classroomSearchInput = document.getElementById('classroomSearchInput');
            const classroomsTabButton = document.getElementById('classrooms-tab');
            const notificationsTabButton = document.getElementById('notifications-tab');
            const unreadNotificationBadge = document.getElementById('unreadNotificationBadge'); // Badge in navbar link
            const unreadNotificationBadgeTab = document.getElementById('unreadNotificationBadgeTab'); // Badge in tab button
            const notificationsNavLink = document.getElementById('notificationsTabLink'); // Added this line

            function toggleSearchBar(show) {
                if (show) {
                    searchInputWrapper.classList.add('active');
                    classroomSearchInput.focus();
                } else {
                    searchInputWrapper.classList.remove('active');
                    classroomSearchInput.value = '';
                    fetchClassrooms('');
                }
            }

            toggleSearchBtn.addEventListener('click', function() {
                if (searchInputWrapper.classList.contains('active')) {
                    toggleSearchBar(false);
                } else {
                    toggleSearchBar(true);
                }
            });

            document.addEventListener('click', function(event) {
                const searchContainer = document.querySelector('.search-container');
                const isClickInsideSearchContainer = searchContainer && searchContainer.contains(event.target);
                const isSearchInputActive = searchInputWrapper.classList.contains('active');

                if (!isClickInsideSearchContainer && isSearchInputActive) {
                    toggleSearchBar(false);
                }
            });

            classroomSearchInput.addEventListener('click', function(event) {
                event.stopPropagation();
            });

            classroomSearchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const searchTerm = this.value;
                searchTimeout = setTimeout(() => {
                    fetchClassrooms(searchTerm);
                }, 300);
            });


            // --- Notification AJAX Logic (already present and working for badge update) ---
            document.querySelectorAll('.mark-read-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const notificationId = this.dataset.notificationId;
                    const listItem = this.closest('li.list-group-item');

                    fetch('mark_notification_read.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'notification_id=' + notificationId
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            listItem.classList.remove('notification-unread');
                            this.remove();
                            const readBadge = document.createElement('span');
                            readBadge.classList.add('badge', 'bg-secondary');
                            readBadge.textContent = 'Read';
                            listItem.appendChild(readBadge);

                            let currentUnreadCount = parseInt(unreadNotificationBadge ? unreadNotificationBadge.textContent : '0');
                            if (currentUnreadCount > 0) {
                                currentUnreadCount--;
                                if (unreadNotificationBadge) unreadNotificationBadge.textContent = currentUnreadCount;
                                if (unreadNotificationBadgeTab) unreadNotificationBadgeTab.textContent = currentUnreadCount;
                            }

                            if (currentUnreadCount === 0) {
                                if (unreadNotificationBadge) unreadNotificationBadge.style.display = 'none';
                                if (unreadNotificationBadgeTab) unreadNotificationBadgeTab.style.display = 'none';
                            }
                        } else {
                            alert('Failed to mark notification as read: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error marking notification as read:', error);
                        alert('An error occurred while marking notification as read.');
                    });
                });
            });
            // --- End Notification AJAX Logic ---


            // --- NEW: Handle Navbar Notifications Link Click ---
            if (notificationsNavLink) {
                notificationsNavLink.addEventListener('click', function(event) {
                    event.preventDefault(); // Stop the link from changing the URL

                    // Manually activate the notifications tab
                    const bsTab = new bootstrap.Tab(notificationsTabButton);
                    bsTab.show();

                    // Optional: If you wanted to *remove* an existing ?tab=... from the URL,
                    // you would use history.replaceState here, but the request is just
                    // to prevent it from appearing on click.
                    // Example: history.replaceState({}, '', 'index.php');
                });
            }
            // --- END NEW ---


            // Initial page load logic: Determine which tab should be active
            const urlParams = new URLSearchParams(window.location.search);
            const activeTabParam = urlParams.get('tab');
            const initialSearchTerm = urlParams.get('search') || '';

            if (!activeTabParam || activeTabParam === 'classrooms') {
                const bsTab = new bootstrap.Tab(classroomsTabButton);
                bsTab.show();
                fetchClassrooms(initialSearchTerm);
                if (initialSearchTerm) {
                    toggleSearchBar(true);
                }
            } else { // This block handles cases like ?tab=notifications on initial load
                const triggerTab = document.querySelector(`#${activeTabParam}-tab`);
                if (triggerTab) {
                    const bsTab = new bootstrap.Tab(triggerTab);
                    bsTab.show();
                }
            }

            classroomsTabButton.addEventListener('shown.bs.tab', function (event) {
                if (event.target.id === 'classrooms-tab') {
                    const currentSearchTerm = classroomSearchInput.value;
                    fetchClassrooms(currentSearchTerm);
                }
            });

            notificationsTabButton.addEventListener('shown.bs.tab', function (event) {
                if (event.target.id === 'notifications-tab') {
                    toggleSearchBar(false);
                }
            });
        });
    </script>
</body>

</html>