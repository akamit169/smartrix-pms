const routes = window.HOtel_ROUTES;

function csrfToken() {
    return routes.csrf;
}

document.addEventListener("DOMContentLoaded", () => {
    const hotelRequestTable = document.getElementById("hotelRequestTable");
    const userModal = document.getElementById("userModal");
    const btnAdd = document.getElementById("btnAdd");
    const btnClose = document.getElementById("btnClose");
    const modalX = document.getElementById("modalX");
    const form = document.getElementById("userForm");
    const modalTitle = document.getElementById("modalTitle");
    const roleSelect = document.getElementById("role_id");

    function openModal() { userModal.style.display = "block"; }
    function closeModal() {
        userModal.style.display = "none";
        form.reset();
        document.getElementById("user_id").value = "";
        document.getElementById("password").value = "";
        document.getElementById("pwdHelp").textContent = "(leave blank to keep)";
    }

    btnAdd.addEventListener("click", async () => {
        modalTitle.textContent = "Add User";
        document.getElementById("pwdHelp").textContent = "(required)";
        await loadRoles();
        openModal();
    });

    btnClose.addEventListener("click", closeModal);
    modalX.addEventListener("click", closeModal);

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        const id = document.getElementById("user_id").value;
        const payload = {
            name: document.getElementById("name").value,
            email: document.getElementById("email").value,
            password: document.getElementById("password").value,
            role_id: document.getElementById("role_id").value || null,
        };

        const url = id ? routes.update + id : routes.store;
        const res = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken(),
                "Accept": "application/json",
            },
            body: JSON.stringify(payload),
        });

        const json = await res.json();
        if (!res.ok) {
            alert(json.message || "Validation Error");
            return;
        }

        alert(json.message || "Saved");
        closeModal();
        loadUsers();
    });

    async function loadRoles() {
        try {
            const res = await fetch(routes.roles);
            const roles = await res.json();
            roleSelect.innerHTML = `<option value="">-- Select role --</option>`;
            roles.forEach(r => {
                roleSelect.innerHTML += `<option value="${r.id}">${r.label || r.name}</option>`;
            });
        } catch (e) { console.error(e); }
    }

    async function loadUsers() {
        usersTable.innerHTML = "Loading...";
        const res = await fetch(routes.list);
        const users = await res.json();
        if (!users.length) return usersTable.innerHTML = "<p>No users found</p>";

        let html = `
<div class="users-section">
    <div class="section-header d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0 text-primary">👥 Users</h3>
        <button id="btnAdd" class="btn btn-success btn-sm px-3 py-1">
            ➕ Add User
        </button>
    </div>

    <div class="table-wrapper">
        <table class="table users-table table-bordered table-hover">
            <thead>
                <tr>
                    <th style="width:70px;">#</th>
                    <th style="width:22%;">Name</th>
                    <th style="width:30%;">Email</th>
                    <th style="width:15%;">Role</th>
                    <th style="width:160px; text-align:center;">Action</th>
                </tr>
            </thead>
            <tbody>`;

        users.forEach(u => {
            html += `
        <tr>
            <td class="fw-bold">${u.id}</td>
            <td>${escapeHtml(u.name)}</td>
            <td>${escapeHtml(u.email)}</td>
            <td><span class="badge bg-primary px-3 py-1">${u.role ? escapeHtml(u.role.name) : "-"}</span></td>
            <td class="text-center">
                <button class="editBtn btn btn-primary btn-sm me-2" data-id="${u.id}">✏ Edit</button>
                <button class="delBtn btn btn-danger btn-sm" data-id="${u.id}">🗑 Delete</button>
            </td>
        </tr>`;
        });
        html += `
            </tbody>
        </table>
    </div>
</div>
`;

        usersTable.innerHTML = html;

        // Attach listeners again after rendering table
        document.querySelectorAll(".editBtn").forEach(btn => btn.addEventListener("click", editUser));
        document.querySelectorAll(".delBtn").forEach(btn => btn.addEventListener("click", deleteUser));

    }

    async function editUser(e) {
        const id = e.target.dataset.id;
        const res = await fetch(routes.show + id);
        const user = await res.json();
        document.getElementById("user_id").value = user.id;
        document.getElementById("name").value = user.name;
        document.getElementById("email").value = user.email;
        await loadRoles();
        if (user.role) document.getElementById("role_id").value = user.role.id;
        modalTitle.textContent = "Edit User";
        document.getElementById("pwdHelp").textContent = "(leave blank to keep current password)";
        openModal();
    }

    async function deleteUser(e) {
        if (!confirm("Delete user?")) return;
        const id = e.target.dataset.id;

        const res = await fetch(routes.destroy + id, {
            method: "DELETE",
            headers: { "X-CSRF-TOKEN": csrfToken(), "Accept": "application/json" },
        });

        const json = await res.json();
        alert(json.message || "Deleted");
        loadUsers();
    }

    function escapeHtml(txt) {
        if (!txt) return "";
        return txt.replace(/[&<>"']/g, m => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" }[m]));
    }

    loadUsers();
});
