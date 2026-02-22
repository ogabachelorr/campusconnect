<div class="notification-wrapper">
    <span id="bell">🔔</span>
    <span id="badge" class="badge" style="display:none;"></span>

    <div id="dropdown" class="dropdown"></div>
</div>
<script src="../js/notifications.js"></script>
<div class="filters">
    <input type="text" id="search" placeholder="Search notifications...">

    <select id="course">
        <option value="">All Courses</option>
        <!-- populate dynamically -->
    </select>

    <select id="department">
        <option value="">All Departments</option>
    </select>

    <select id="status">
        <option value="">All</option>
        <option value="0">Unread</option>
        <option value="1">Read</option>
    </select>
</div>

<div id="notification-list"></div>
