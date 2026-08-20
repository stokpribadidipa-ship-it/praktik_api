<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users | API Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap"
        rel="stylesheet">
    <style>
    :root {
        --ink: #172033;
        --muted: #68758a;
        --line: #e6ebf2;
        --blue: #2563eb;
        --blue-dark: #193b8f;
        --soft-blue: #edf4ff;
        --page: #f5f7fb;
    }

    body {
        min-height: 100vh;
        margin: 0;
        color: var(--ink);
        background: var(--page);
        font-family: "DM Sans", sans-serif;
    }

    h1,
    h2,
    .brand {
        font-family: "Space Grotesk", sans-serif;
    }

    .topbar {
        padding: 28px 0 92px;
        color: #fff;
        background: linear-gradient(118deg, #13234b, var(--blue-dark) 60%, #0ea5a8);
    }

    .brand {
        font-size: 1.05rem;
        font-weight: 700;
    }

    .brand-icon {
        color: #8ee8dd;
        font-size: 1.35rem;
        vertical-align: -2px;
    }

    .eyebrow {
        color: #9de8df;
        font-size: .77rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .topbar h1 {
        font-size: clamp(2rem, 4vw, 3.15rem);
    }

    .topbar p {
        color: #dce8ff;
        max-width: 560px;
    }

    .content-wrap {
        margin-top: -56px;
    }

    .dashboard-card {
        border: 1px solid rgba(230, 235, 242, .9);
        border-radius: 18px;
        box-shadow: 0 24px 55px -35px rgba(15, 23, 42, .55);
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: var(--soft-blue);
        color: var(--blue);
        font-size: 1.25rem;
    }

    .stat-label {
        color: var(--muted);
        font-size: .82rem;
    }

    .stat-value {
        font-family: "Space Grotesk", sans-serif;
        font-size: 1.65rem;
        font-weight: 700;
    }

    .table thead th {
        padding: 15px 18px;
        border: 0;
        color: #718096;
        font-size: .72rem;
        letter-spacing: .08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 17px 18px;
        border-color: var(--line);
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background: #f8fbff;
    }

    .avatar {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #dbeafe;
        color: #1d4ed8;
        font-weight: 700;
    }

    .user-name {
        font-weight: 700;
    }

    .user-email,
    .address {
        color: var(--muted);
        font-size: .88rem;
    }

    .action-btn {
        width: 36px;
        height: 36px;
        display: inline-grid;
        place-items: center;
        border-radius: 10px;
    }

    .empty-state {
        padding: 54px 20px !important;
        color: var(--muted);
    }

    .empty-state i {
        display: block;
        margin-bottom: 10px;
        color: #9db5d9;
        font-size: 2.4rem;
    }

    .modal-content {
        border: 0;
        border-radius: 18px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .25);
    }

    .modal-header {
        padding: 22px 24px 12px;
        border: 0;
    }

    .modal-body {
        padding: 12px 24px 24px;
    }

    .form-control {
        min-height: 46px;
        border-color: #dbe2ea;
        border-radius: 10px;
    }

    .form-control:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .12);
    }

    .toast {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 14px 35px rgba(15, 23, 42, .18);
    }
    </style>
</head>

<body>
    <header class="topbar">
        <div class="container">
            <div class="brand mb-5"><i class="bi bi-grid-1x2-fill brand-icon me-2"></i>API Dashboard</div>
            <div class="eyebrow mb-2">Manajemen pengguna</div>
            <h1 class="mb-2">Data Users</h1>
            <p class="mb-0">Kelola informasi pengguna dari satu tampilan yang ringkas dan mudah dipantau.</p>
        </div>
    </header>
    <main class="container content-wrap pb-5">
        <section class="dashboard-card card mb-4">
            <div class="card-body p-4">
                <div class="row g-4 align-items-center">
                    <div class="col-md-4 d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <div class="stat-label">Total pengguna</div>
                            <div class="stat-value" id="total-users">-</div>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="bi bi-cloud-check-fill"></i></div>
                        <div>
                            <div class="stat-label">Status API</div>
                            <div class="stat-value fs-5" id="api-status">Menghubungkan...</div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end d-flex justify-content-md-end gap-2">
                        <button class="btn btn-light rounded-3 px-3" id="refresh-button" type="button"
                            title="Muat ulang data">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                        <button class="btn btn-primary rounded-3 px-4" id="add-button" type="button">
                            <i class="bi bi-person-plus-fill me-2"></i>Tambah pengguna
                        </button>
                    </div>
                </div>
            </div>
        </section>
        <section class="dashboard-card card overflow-hidden">
            <div class="card-body p-0">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-4 pb-3">
                    <div>

                        <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <div>
                                            <div class="eyebrow text-primary">Data pengguna</div>
                                            <h2 class="modal-title h4 mb-0" id="addModalLabel">Tambah pengguna</h2>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="add-form">
                                            <div class="mb-3"><label class="form-label fw-semibold"
                                                    for="add-name">Nama</label>
                                                <div class="input-group"><span class="input-group-text"><i
                                                            class="bi bi-person"></i></span><input class="form-control"
                                                        id="add-name" required></div>
                                            </div>
                                            <div class="mb-3"><label class="form-label fw-semibold"
                                                    for="add-email">Email</label>
                                                <div class="input-group"><span class="input-group-text"><i
                                                            class="bi bi-envelope"></i></span><input
                                                        class="form-control" id="add-email" type="email" required></div>
                                            </div>
                                            <div class="mb-4"><label class="form-label fw-semibold"
                                                    for="add-city">Kota</label>
                                                <div class="input-group"><span class="input-group-text"><i
                                                            class="bi bi-geo-alt"></i></span><input class="form-control"
                                                        id="add-city" required></div>
                                            </div>
                                            <div class="mb-4"><label class="form-label fw-semibold"
                                                    for="add-company">Perusahaan</label>
                                                <div class="input-group"><span class="input-group-text"><i
                                                            class="bi bi-building"></i></span><input
                                                        class="form-control" id="add-company" required></div>
                                            </div>
                                            <div class="d-flex justify-content-end gap-2"><button type="button"
                                                    class="btn btn-light" data-bs-dismiss="modal">Batal</button><button
                                                    class="btn btn-primary px-4" type="submit"><i
                                                        class="bi bi-plus-lg me-2"></i>Tambah data</button></div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h2 class="h5 mb-1">Daftar pengguna</h2>
                        <p class="text-secondary small mb-0">Perbarui atau hapus data melalui tombol aksi.</p>
                    </div>
                    <div class="input-group" style="max-width: 290px;"><span
                            class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span><input
                            class="form-control border-start-0" id="search-input" type="search"
                            placeholder="Cari pengguna..." aria-label="Cari pengguna"></div>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pengguna</th>
                                <th>Email</th>
                                <th>Alamat</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="hasil">
                            <tr>
                                <td colspan="5" class="empty-state text-center">
                                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                                    Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <div class="eyebrow text-primary">Data pengguna</div>
                        <h2 class="modal-title h4 mb-0" id="editModalLabel">Edit pengguna</h2>
                    </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-form"><input type="hidden" id="edit-id">
                        <div class="mb-3"><label class="form-label fw-semibold" for="edit-name">Nama</label>
                            <div class="input-group"><span class="input-group-text"><i
                                        class="bi bi-person"></i></span><input class="form-control" id="edit-name"
                                    required></div>
                        </div>
                        <div class="mb-3"><label class="form-label fw-semibold" for="edit-email">Email</label>
                            <div class="input-group"><span class="input-group-text"><i
                                        class="bi bi-envelope"></i></span><input class="form-control" id="edit-email"
                                    type="email" required></div>
                        </div>
                        <div class="mb-4"><label class="form-label fw-semibold" for="edit-city">Kota</label>
                            <div class="input-group"><span class="input-group-text"><i
                                        class="bi bi-geo-alt"></i></span><input class="form-control" id="edit-city"
                                    required></div>
                        </div>
                        <div class="mb-4"><label class="form-label fw-semibold" for="edit-company">Perusahaan</label>
                            <div class="input-group"><span class="input-group-text"><i
                                        class="bi bi-building"></i></span><input class="form-control" id="edit-company"
                                    required></div>
                        </div>
                        <div class="d-flex justify-content-end gap-2"><button type="button" class="btn btn-light"
                                data-bs-dismiss="modal">Batal</button><button class="btn btn-primary px-4"
                                type="submit"><i class="bi bi-check2 me-2"></i>Simpan perubahan</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-3">
                <div class="modal-body">
                    <div class="text-danger fs-1 mb-2"><i class="bi bi-trash3-fill"></i></div>
                    <h2 class="h5" id="deleteModalLabel">Hapus pengguna?</h2>
                    <p class="text-secondary small mb-4">Data yang sudah dihapus tidak dapat dikembalikan.</p>
                    <div class="d-flex justify-content-center gap-2"><button class="btn btn-light"
                            data-bs-dismiss="modal" type="button">Batal</button><button class="btn btn-danger px-4"
                            id="confirm-delete" type="button">Hapus</button></div>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast" id="status-toast" role="alert">
            <div class="d-flex">
                <div class="toast-body" id="toast-message"></div><button class="btn-close me-2 m-auto"
                    data-bs-dismiss="toast" type="button" aria-label="Tutup"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    const dataUrl = "data_json.php";
    const apiUrl = "api.php?resource=users";
    let users = [],
        selectedUserId = null;
    const editModal = new bootstrap.Modal(document.getElementById("editModal"));
    const addModal = new bootstrap.Modal(document.getElementById("addModal"));
    const deleteModal = new bootstrap.Modal(document.getElementById("deleteModal"));
    const toast = new bootstrap.Toast(document.getElementById("status-toast"));

    function escapeHtml(value) {
        return String(value ?? "").replace(/[&<>'"]/g, character => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            "'": "&#039;",
            "\"": "&quot;"
        })[character]);
    }

    function showToast(message, isError = false) {
        const element = document.getElementById("status-toast");
        element.classList.toggle("text-bg-danger", isError);
        element.classList.toggle("text-bg-success", !isError);
        document.getElementById("toast-message").textContent = message;
        toast.show();
    }

    function renderUsers() {
        const query = document.getElementById("search-input").value.toLowerCase().trim();
        const filteredUsers = users.filter(user => `${user.name} ${user.email} ${user.address?.city ?? ""}`
            .toLowerCase().includes(query));
        document.getElementById("total-users").textContent = users.length;
        if (!filteredUsers.length) {
            document.getElementById("hasil").innerHTML =
                `<tr><td colspan="5" class="empty-state text-center"><i class="bi bi-person-x"></i>${users.length ? "Pengguna tidak ditemukan." : "Belum ada data pengguna."}</td></tr>`;
            return;
        }
        document.getElementById("hasil").innerHTML = filteredUsers.map(user => {
            const address = user.address || {};
            const initials = escapeHtml((user.name || "?").split(" ").map(part => part[0]).slice(0, 2).join("")
                .toUpperCase());
            return `<tr><td class="text-secondary fw-semibold">#${escapeHtml(user.id)}</td><td><div class="d-flex align-items-center gap-3"><div class="avatar">${initials}</div><div><div class="user-name">${escapeHtml(user.name)}</div><div class="user-email">${escapeHtml(user.username || "")}</div></div></div></td><td>${escapeHtml(user.email)}</td><td class="address">${escapeHtml([address.street, address.suite, address.city, address.zipcode].filter(Boolean).join(", "))}</td><td class="text-end text-nowrap"><button class="btn btn-outline-primary action-btn me-1" title="Edit pengguna" aria-label="Edit pengguna" onclick="openEdit(${Number(user.id)})"><i class="bi bi-pencil-square"></i></button><button class="btn btn-outline-danger action-btn" title="Hapus pengguna" aria-label="Hapus pengguna" onclick="openDelete(${Number(user.id)})"><i class="bi bi-trash3"></i></button></td></tr>`;
        }).join("");
    }
    async function loadUsers() {
        document.getElementById("api-status").textContent = "Menghubungkan...";
        try {
            const response = await fetch(dataUrl);
            if (!response.ok) throw new Error("API error");
            users = await response.json();
            document.getElementById("api-status").textContent = "Terhubung";
            renderUsers();
        } catch (error) {
            document.getElementById("api-status").textContent = "Tidak terhubung";
            document.getElementById("hasil").innerHTML =
                `<tr><td colspan="5" class="empty-state text-center text-danger"><i class="bi bi-wifi-off text-danger"></i>Gagal mengambil data dari API.</td></tr>`;
        }
    }
    window.openEdit = function(id) {
        const user = users.find(item => Number(item.id) === id);
        if (!user) return;
        document.getElementById("edit-id").value = user.id;
        document.getElementById("edit-name").value = user.name || "";
        document.getElementById("edit-email").value = user.email || "";
        document.getElementById("edit-city").value = user.address?.city || "";
        document.getElementById("edit-company").value = user.company?.name || "";
        editModal.show();
    };
    window.openDelete = function(id) {
        selectedUserId = id;
        deleteModal.show();
    };
    document.getElementById("add-button").addEventListener("click", () => {
        document.getElementById("add-form").reset();
        addModal.show();
    });
    document.getElementById("add-form").addEventListener("submit", async event => {
        event.preventDefault();
        const button = event.target.querySelector("button[type=submit]");
        button.disabled = true;
        try {
            const response = await fetch(apiUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    name: document.getElementById("add-name").value.trim(),
                    email: document.getElementById("add-email").value.trim(),
                    city: document.getElementById("add-city").value.trim(),
                    company_name: document.getElementById("add-company").value.trim()
                })
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || "Tambah data gagal");
            addModal.hide();
            showToast("Data pengguna berhasil ditambahkan.");
            await loadUsers();
        } catch (error) {
            showToast(error.message, true);
        } finally {
            button.disabled = false;
        }
    });
    document.getElementById("edit-form").addEventListener("submit", async event => {
        event.preventDefault();
        const id = document.getElementById("edit-id").value,
            button = event.target.querySelector("button[type=submit]");
        button.disabled = true;
        try {
            const response = await fetch(`${apiUrl}&id=${id}`, {
                method: "PATCH",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    name: document.getElementById("edit-name").value,
                    email: document.getElementById("edit-email").value,
                    city: document.getElementById("edit-city").value,
                    company_name: document.getElementById("edit-company").value
                })
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || "Update gagal");
            editModal.hide();
            showToast("Data pengguna berhasil diperbarui.");
            await loadUsers();
        } catch (error) {
            showToast(error.message, true);
        } finally {
            button.disabled = false;
        }
    });
    document.getElementById("confirm-delete").addEventListener("click", async () => {
        const button = document.getElementById("confirm-delete");
        button.disabled = true;
        try {
            const response = await fetch(`${apiUrl}&id=${selectedUserId}`, {
                method: "DELETE"
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || "Hapus gagal");
            deleteModal.hide();
            showToast("Data pengguna berhasil dihapus.");
            await loadUsers();
        } catch (error) {
            showToast(error.message, true);
        } finally {
            button.disabled = false;
        }
    });
    document.getElementById("search-input").addEventListener("input", renderUsers);
    document.getElementById("refresh-button").addEventListener("click", loadUsers);
    loadUsers();
    </script>
</body>

</html>