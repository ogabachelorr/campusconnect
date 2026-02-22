function fetchNotifications() {
    fetch("../notifications/fetch.php")
        .then(res => res.json())
        .then(data => {

            // Update badge
            const badge = document.getElementById("badge");
            if (data.unread > 0) {
                badge.innerText = data.unread;
                badge.style.display = "inline-block";
            } else {
                badge.style.display = "none";
            }

            // Populate dropdown
            const dropdown = document.getElementById("dropdown");
            dropdown.innerHTML = "";

            if (data.notifications.length === 0) {
                dropdown.innerHTML = "<p>No notifications</p>";
                return;
            }

            data.notifications.forEach(note => {
                const item = document.createElement("div");
                item.className = "notification-item";
                item.innerText = note.content;
                dropdown.appendChild(item);
            });
        })
        .catch(err => console.error("Notification error:", err));
}
function loadNotifications() {
    const data = {
        search: document.getElementById("search").value,
        course: document.getElementById("course").value,
        department: document.getElementById("department").value,
        status: document.getElementById("status").value
    };

    fetch("notification/fetch.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById("notification-list").innerHTML = html;
    });
}

// Live refresh
document.querySelectorAll("#search, #course, #department, #status")
    .forEach(el => el.addEventListener("input", loadNotifications));

// Initial load
loadNotifications();


/* Poll every 5 seconds */
setInterval(fetchNotifications, 5000);

/* Load immediately on page load */
document.addEventListener("DOMContentLoaded", fetchNotifications);

/* Toggle dropdown */
document.getElementById("bell").addEventListener("click", () => {
    const dropdown = document.getElementById("dropdown");
    dropdown.style.display =
        dropdown.style.display === "block" ? "none" : "block";
});
let timer;
search.addEventListener("input", () => {
    clearTimeout(timer);
    timer = setTimeout(loadNotifications, 400);
});
