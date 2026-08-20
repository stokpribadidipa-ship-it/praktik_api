<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Praktikum 3 - Tabel API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
    body {
        background: #f4f7fb;
    }

    .page-header {
        background: linear-gradient(135deg, #0d6efd, #0b3d91);
    }

    .content-card {
        margin-top: -28px;
        border: 0;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(13, 39, 80, .12);
    }

    .table thead th {
        background: #0b3d91;
        color: #fff;
        white-space: nowrap;
    }

    .table tbody td {
        vertical-align: middle;
    }
    </style>
</head>

<body>
    <!-- ============================================================
     NAVBAR (disisipkan otomatis - sederhana, tidak mencolok,
     ada animasi elevasi & hide/show saat halaman digeser)
     ============================================================ -->
    <style>
    .site-nav {
        position: sticky;
        top: 0;
        z-index: 1030;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(6px);
        border-bottom: 1px solid #e7ebf0;
        transition: transform .35s ease, box-shadow .3s ease;
    }

    .site-nav.nav-scrolled {
        box-shadow: 0 10px 24px -18px rgba(15, 23, 42, .35);
    }

    .site-nav.nav-hidden {
        transform: translateY(-100%);
    }

    .site-nav .nav-wrap {
        position: relative;
        max-width: 1140px;
        margin: 0 auto;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .site-nav .nav-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #172033;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: .98rem;
        white-space: nowrap;
    }

    .site-nav .nav-brand-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: var(--nav-accent-soft, #eff6ff);
        color: var(--nav-accent, #2563eb);
        font-size: 1.05rem;
    }

    .site-nav .nav-links {
        list-style: none;
        display: flex;
        gap: 2px;
        margin: 0;
        padding: 0;
    }

    .site-nav .nav-links a {
        position: relative;
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        color: #5a6779;
        text-decoration: none;
        font-weight: 500;
        font-size: .88rem;
        white-space: nowrap;
        transition: color .2s ease, background .2s ease;
    }

    .site-nav .nav-links a:hover {
        color: var(--nav-accent, #2563eb);
        background: var(--nav-accent-soft, #eff6ff);
    }

    .site-nav .nav-links a.active {
        color: var(--nav-accent, #2563eb);
        font-weight: 600;
        background: var(--nav-accent-soft, #eff6ff);
    }

    .site-nav .nav-links a.active::after {
        content: "";
        position: absolute;
        left: 14px;
        right: 14px;
        bottom: 2px;
        height: 2px;
        border-radius: 2px;
        background: var(--nav-accent, #2563eb);
    }

    .site-nav .nav-toggle {
        display: none;
        width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        color: #334155;
        font-size: 1.1rem;
    }

    @media (max-width: 767.98px) {
        .site-nav .nav-toggle {
            display: flex;
        }

        .site-nav .nav-links {
            position: absolute;
            left: 0;
            right: 0;
            top: 100%;
            flex-direction: column;
            padding: 8px;
            margin: 0 16px;
            background: #fff;
            border: 1px solid #e7ebf0;
            border-top: 0;
            border-radius: 0 0 14px 14px;
            box-shadow: 0 14px 24px -18px rgba(15, 23, 42, .35);
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: max-height .3s ease, opacity .25s ease;
        }

        .site-nav .nav-links.open {
            max-height: 280px;
            opacity: 1;
        }

        .site-nav .nav-links a {
            padding: 11px 14px;
        }
    }
    </style>

    <nav class="site-nav" id="siteNav" style="--nav-accent:#0d6efd;--nav-accent-soft:#e8f1ff;">
        <div class="nav-wrap">
            <a href="pratikum3.php" class="nav-brand">
                <span class="nav-brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                Web API Lab
            </a>

            <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>

            <ul class="nav-links" id="navLinks">
                <li><a href="pratikum3.php" data-page="pratikum3.php"><i class="bi bi-table"></i>Praktikum 3</a></li>
                <li><a href="pratikum4.php" data-page="pratikum4.php"><i class="bi bi-arrow-repeat"></i>Praktikum
                        4</a></li>
                <li><a href="pratikum5.php" data-page="pratikum5.php"><i class="bi bi-person-plus-fill"></i>Praktikum
                        5</a></li>
                <li><a href="tugas_mandiri.php" data-page="tugas_mandiri.php"><i class="bi bi-list-check"></i>Tugas
                        Mandiri</a></li>
            </ul>
        </div>
    </nav>

    <script>
    (function() {
        var nav = document.getElementById('siteNav');
        var toggle = document.getElementById('navToggle');
        var links = document.getElementById('navLinks');
        var lastY = window.scrollY;

        window.addEventListener('scroll', function() {
            var y = window.scrollY;
            nav.classList.toggle('nav-scrolled', y > 8);

            if (y > lastY && y > 90) {
                nav.classList.add('nav-hidden');
                links.classList.remove('open');
            } else {
                nav.classList.remove('nav-hidden');
            }
            lastY = y;
        }, {
            passive: true
        });

        toggle.addEventListener('click', function() {
            links.classList.toggle('open');
        });

        var current = (location.pathname.split('/').pop() || 'pratikum3.php');
        document.querySelectorAll('#navLinks a').forEach(function(a) {
            if (a.getAttribute('data-page') === current) {
                a.classList.add('active');
            }
        });
    })();
    </script>
    <!-- ============================================================ -->


    <header class="page-header text-white py-5">
        <div class="container">
            <p class="text-uppercase small fw-semibold mb-2 opacity-75">Praktikum 3 · Fetch API</p>
            <h1 class="display-6 fw-bold mb-2">Daftar Pengguna</h1>
            <p class="mb-0 opacity-75">Data pengguna dari database lokal</p>
        </div>
    </header>

    <main class="container pb-5">
        <section class="card content-card p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1">Data pengguna</h2>
                    <p class="text-secondary mb-0">Klik tombol untuk memuat tabel terbaru.</p>
                </div>
                <button class="btn btn-primary px-4" onclick="loadData()">
                    <i class="bi bi-cloud-download me-2"></i>Muat Data Tabel
                </button>
            </div>

            <div class="table-responsive">
                <table id="tabelUser" class="table table-hover align-middle mb-0" style="display:none;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Kota</th>
                            <th>Perusahaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="isiTabel"></tbody>
                </table>
            </div>
        </section>

    </main>


    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
                <div class="modal-header border-0">
                    <div>
                        <div class="text-primary small fw-bold text-uppercase">Edit Pengguna</div>
                        <h5 class="modal-title fw-bold">Perbarui Data User</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm">
                    <div class="modal-body">
                        <div id="editStatus" class="alert alert-danger small d-none"></div>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label fw-semibold">Nama</label><input id="editNama"
                                    class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Email</label><input
                                    id="editEmail" type="email" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Kota</label><input id="editKota"
                                    class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Perusahaan</label><input
                                    id="editPerusahaan" class="form-control" required></div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSimpanEdit" class="btn btn-primary px-4"><i
                                class="bi bi-check2-circle me-1"></i>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg text-center" style="border-radius:20px;">
                <div class="modal-body p-4 p-md-5">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                        style="width:68px;height:68px;background:#fff1f2;color:#dc3545;font-size:1.7rem;"><i
                            class="bi bi-trash3-fill"></i></div>
                    <h5 class="fw-bold">Hapus Pengguna?</h5>
                    <p class="text-secondary">Data pengguna <strong id="deleteUserId">#-</strong> akan dihapus permanen.
                    </p>
                    <p id="deleteStatus" class="text-danger small d-none"></p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="button" id="btnKonfirmasiHapus" class="btn btn-danger px-4"><i
                                class="bi bi-trash3 me-1"></i>Ya, Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
    const API_URL = "api.php?resource=users";
    let selectedUserId = null;

    async function requestJson(url, options = {}) {
        const response = await fetch(url, options);
        const text = await response.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch {
            throw new Error("Server tidak mengembalikan JSON (HTTP " + response.status + "). Periksa api.php.");
        }
        if (!response.ok) throw new Error(result.message || "Permintaan gagal (HTTP " + response.status + ").");
        return result;
    }

    function escapeHtml(value) {
        return String(value ?? "").replace(/[&<>"']/g, ch => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        } [ch]));
    }

    function modal(id) {
        return bootstrap.Modal.getOrCreateInstance(document.getElementById(id));
    }

    function loadData() {
        const table = document.getElementById("tabelUser");
        const body = document.getElementById("isiTabel");
        table.style.display = "table";
        body.innerHTML =
            '<tr><td colspan="6" class="text-center py-4"><span class="spinner-border spinner-border-sm me-2"></span>Memuat data...</td></tr>';

        requestJson(API_URL).then(data => {
            const users = Array.isArray(data) ? data : (data.data || []);
            body.innerHTML = users.length ? users.map((item, index) => {
                    const city = item.city || item.address?.city || "-";
                    const company = item.company_name || item.company?.name || "-";
                    return `<tr>
            <td>${index + 1}</td>
            <td>${escapeHtml(item.name)}</td>
            <td>${escapeHtml(item.email)}</td>
            <td>${escapeHtml(city)}</td>
            <td>${escapeHtml(company)}</td>
            <td class="text-nowrap">
              <button class="btn btn-sm btn-outline-primary me-1" onclick="editUser(${Number(item.id)})">
                <i class="bi bi-pencil-square me-1"></i>Edit
              </button>
              <button class="btn btn-sm btn-outline-danger" onclick="deleteUser(${Number(item.id)})">
                <i class="bi bi-trash3 me-1"></i>Hapus
              </button>
            </td>
          </tr>`;
                }).join("") :
                '<tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pengguna.</td></tr>';
        }).catch(error => {
            body.innerHTML =
                `<tr><td colspan="6" class="text-center text-danger py-4">${escapeHtml(error.message)}</td></tr>`;
        });
    }

    async function editUser(id) {
        selectedUserId = Number(id);
        try {
            const data = await requestJson(`${API_URL}&id=${selectedUserId}`);
            const user = data.data || data;
            document.getElementById("editNama").value = user.name || "";
            document.getElementById("editEmail").value = user.email || "";
            document.getElementById("editKota").value = user.city || user.address?.city || "";
            document.getElementById("editPerusahaan").value = user.company_name || user.company?.name || "";
            document.getElementById("editStatus").classList.add("d-none");
            modal("editModal").show();
        } catch (error) {
            alert("Gagal mengambil data user: " + error.message);
        }
    }

    document.getElementById("editForm").addEventListener("submit", async e => {
        e.preventDefault();
        const btn = document.getElementById("btnSimpanEdit");
        const status = document.getElementById("editStatus");
        const payload = {
            name: document.getElementById("editNama").value.trim(),
            email: document.getElementById("editEmail").value.trim(),
            city: document.getElementById("editKota").value.trim(),
            company_name: document.getElementById("editPerusahaan").value.trim()
        };

        if (Object.values(payload).some(v => !v)) {
            status.textContent = "Semua field wajib diisi.";
            status.classList.remove("d-none");
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        try {
            await requestJson(`${API_URL}&id=${selectedUserId}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(payload)
            });
            modal("editModal").hide();
            loadData();
        } catch (error) {
            status.textContent = error.message;
            status.classList.remove("d-none");
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan';
        }
    });

    function deleteUser(id) {
        selectedUserId = Number(id);
        document.getElementById("deleteUserId").textContent = "#" + selectedUserId;
        document.getElementById("deleteStatus").classList.add("d-none");
        modal("deleteModal").show();
    }

    document.getElementById("btnKonfirmasiHapus").addEventListener("click", async function() {
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menghapus...';
        try {
            await requestJson(`${API_URL}&id=${selectedUserId}`, {
                method: "DELETE"
            });
            modal("deleteModal").hide();
            loadData();
        } catch (error) {
            const status = document.getElementById("deleteStatus");
            status.textContent = error.message;
            status.classList.remove("d-none");
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash3 me-1"></i>Ya, Hapus';
        }
    });

    loadData();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>