<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Praktikum 5 - Tambah Pengguna</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap"
        rel="stylesheet">

    <style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1e3a8a;
        --cyan: #06b6d4;
        --navy: #172554;
        --bg: #f6f8fc;
        --text: #172033;
        --muted: #64748b;
        --border: #e2e8f0;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        min-height: 100vh;
        background: var(--bg);
        color: var(--text);
        font-family: "Inter", system-ui, sans-serif;
    }

    h1,
    h2,
    h3,
    .brand {
        font-family: "Poppins", sans-serif;
    }

    .hero {
        position: relative;
        overflow: hidden;
        padding: 48px 0 78px;
        color: #fff;
        background:
            linear-gradient(125deg,
                var(--navy),
                #1d4ed8 58%,
                var(--cyan));
    }

    .hero::before {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 50%;
        left: -120px;
        bottom: -160px;
    }

    .hero::after {
        content: "";
        position: absolute;
        width: 360px;
        height: 360px;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 50%;
        right: -130px;
        top: -200px;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .icon-badge {
        width: 62px;
        height: 62px;
        display: grid;
        place-items: center;
        border-radius: 18px;
        background: rgba(255, 255, 255, .15);
        border: 1px solid rgba(255, 255, 255, .25);
        font-size: 1.65rem;
    }

    .main-card {
        position: relative;
        z-index: 5;
        margin-top: -46px;
        border: 0;
        border-radius: 24px;
        box-shadow:
            0 25px 60px -30px rgba(15, 23, 42, .55);
    }

    .side-card {
        border: 1px solid var(--border);
        border-radius: 18px;
        background: #fff;
        padding: 22px;
    }

    .form-control {
        min-height: 48px;
        border-color: #dbe2ea;
        border-radius: 12px;
    }

    .form-control:focus {
        border-color: #60a5fa;
        box-shadow:
            0 0 0 .2rem rgba(37, 99, 235, .12);
    }

    .form-label {
        margin-bottom: 8px;
    }

    .btn-primary {
        border-color: var(--primary);
        background: var(--primary);
        font-weight: 600;
    }

    .btn-primary:hover {
        border-color: var(--primary-dark);
        background: var(--primary-dark);
    }

    .submit-btn {
        min-height: 50px;
        border-radius: 12px;
    }

    .status-box {
        border: 0;
        border-radius: 14px;
    }

    .result-card {
        min-height: 250px;
        border-radius: 16px;
        background: #0f172a;
        color: #dbeafe;
        overflow: hidden;
    }

    .result-header {
        padding: 13px 16px;
        background: #172554;
        color: #fff;
        font-size: .85rem;
        font-weight: 700;
    }

    pre {
        margin: 0;
        padding: 18px;
        min-height: 200px;
        max-height: 400px;
        overflow: auto;
        white-space: pre-wrap;
        word-break: break-word;
        font-size: .85rem;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--border);
    }

    .info-item:last-child {
        border-bottom: 0;
    }

    .info-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: #eff6ff;
        color: var(--primary);
    }

    .required {
        color: #dc2626;
    }

    @media (max-width: 767.98px) {
        .hero {
            padding: 38px 0 70px;
        }

        .hero h1 {
            font-size: 1.85rem;
        }

        .main-card {
            margin-top: -36px;
            border-radius: 20px;
        }

        .hero p {
            font-size: .95rem;
        }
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

    <nav class="site-nav" id="siteNav" style="--nav-accent:#2563eb;--nav-accent-soft:#eff6ff;">
        <div class="nav-wrap">
            <a href="pratikum5.php" class="nav-brand">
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

        var current = (location.pathname.split('/').pop() || 'pratikum5.php');
        document.querySelectorAll('#navLinks a').forEach(function(a) {
            if (a.getAttribute('data-page') === current) {
                a.classList.add('active');
            }
        });
    })();
    </script>
    <!-- ============================================================ -->


    <header class="hero">
        <div class="container hero-content">
            <div class="icon-badge mb-3">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <div class="text-uppercase small fw-bold opacity-75 mb-2">
                Praktikum 5 · POST Request
            </div>

            <h1 class="fw-bold mb-2">
                Tambah Pengguna
            </h1>

            <p class="mb-0 opacity-75">
                Kirim data pengguna baru ke database menggunakan
                <strong>Fetch API</strong>.
            </p>
        </div>
    </header>


    <main class="container pb-5">

        <div class="card main-card p-3 p-md-5">

            <div class="row g-4">

                <!-- FORM -->
                <div class="col-lg-6">

                    <div class="side-card h-100">

                        <div class="text-primary small fw-bold text-uppercase mb-2">
                            Form Data Pengguna
                        </div>

                        <h2 class="h4 fw-bold mb-1">
                            Data Pengguna Baru
                        </h2>

                        <p class="text-secondary mb-4">
                            Semua data bertanda <span class="required">*</span>
                            wajib diisi.
                        </p>


                        <form id="formUser">

                            <!-- NAMA -->
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">
                                    Nama <span class="required">*</span>
                                </label>

                                <input type="text" id="nama" class="form-control" placeholder="Contoh: Budi Santoso"
                                    autocomplete="name" required>
                            </div>


                            <!-- EMAIL -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email <span class="required">*</span>
                                </label>

                                <input type="email" id="email" class="form-control" placeholder="Contoh: budi@gmail.com"
                                    autocomplete="email" required>
                            </div>


                            <!-- KOTA -->
                            <div class="mb-3">
                                <label for="kota" class="form-label fw-semibold">
                                    Kota <span class="required">*</span>
                                </label>

                                <input type="text" id="kota" class="form-control" placeholder="Contoh: Ponorogo"
                                    autocomplete="address-level2" required>
                            </div>


                            <!-- PERUSAHAAN -->
                            <div class="mb-4">
                                <label for="perusahaan" class="form-label fw-semibold">
                                    Perusahaan <span class="required">*</span>
                                </label>

                                <input type="text" id="perusahaan" class="form-control"
                                    placeholder="Contoh: PT Maju Jaya" autocomplete="organization" required>
                            </div>


                            <!-- BUTTON -->
                            <button type="submit" id="btnKirim" class="btn btn-primary submit-btn w-100">
                                <i class="bi bi-send me-2"></i>
                                Kirim Data
                            </button>

                        </form>

                    </div>

                </div>


                <!-- RESPONSE -->
                <div class="col-lg-6">

                    <div class="side-card h-100">

                        <div class="text-primary small fw-bold text-uppercase mb-2">
                            Response API
                        </div>

                        <h2 class="h4 fw-bold mb-1">
                            Hasil Request
                        </h2>

                        <p class="text-secondary mb-4">
                            Hasil proses pengiriman data akan tampil di bawah.
                        </p>


                        <!-- STATUS -->
                        <div id="responseBox" class="alert alert-secondary status-box d-flex align-items-start gap-2">
                            <i class="bi bi-info-circle-fill mt-1"></i>

                            <span>
                                Belum ada data yang dikirim.
                            </span>
                        </div>


                        <!-- INFO -->
                        <div class="mb-4">

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="bi bi-person"></i>
                                </div>

                                <div>
                                    <div class="fw-semibold">
                                        Nama
                                    </div>

                                    <small id="previewNama" class="text-secondary">
                                        —
                                    </small>
                                </div>
                            </div>


                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>

                                <div>
                                    <div class="fw-semibold">
                                        Email
                                    </div>

                                    <small id="previewEmail" class="text-secondary">
                                        —
                                    </small>
                                </div>
                            </div>


                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>

                                <div>
                                    <div class="fw-semibold">
                                        Kota
                                    </div>

                                    <small id="previewKota" class="text-secondary">
                                        —
                                    </small>
                                </div>
                            </div>


                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="bi bi-building"></i>
                                </div>

                                <div>
                                    <div class="fw-semibold">
                                        Perusahaan
                                    </div>

                                    <small id="previewPerusahaan" class="text-secondary">
                                        —
                                    </small>
                                </div>
                            </div>

                        </div>


                        <!-- JSON -->
                        <div class="result-card">

                            <div class="result-header">
                                <i class="bi bi-code-slash me-2"></i>
                                JSON Response
                            </div>

                            <pre id="hasilRespon">—</pre>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>


    <!-- TOAST -->
    <div class="toast-container position-fixed top-0 end-0 p-3">

        <div id="toast" class="toast border-0 shadow" role="alert">

            <div class="toast-body d-flex align-items-center gap-2">

                <i id="toastIcon" class="bi bi-check-circle-fill text-success"></i>

                <span id="toastText">
                    —
                </span>

            </div>

        </div>

    </div>


    <script>
    const $ = (id) => document.getElementById(id);


    /* =========================================================
       ESCAPE HTML
       ========================================================= */

    function escapeHtml(value) {
        return String(value ?? "").replace(
            /[&<>"']/g,
            function(char) {
                return {
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;"
                } [char];
            }
        );
    }


    /* =========================================================
       TOAST
       ========================================================= */

    function showToast(message, type = "success") {

        $("toastText").textContent = message;

        if (type === "danger") {

            $("toastIcon").className =
                "bi bi-exclamation-circle-fill text-danger";

        } else {

            $("toastIcon").className =
                "bi bi-check-circle-fill text-success";
        }

        bootstrap.Toast.getOrCreateInstance(
            $("toast"), {
                delay: 3000
            }
        ).show();
    }


    /* =========================================================
       REQUEST API
       ========================================================= */

    async function requestJson(url, options = {}) {

        const response = await fetch(
            url,
            options
        );

        const text = await response.text();

        let data;

        try {

            data = JSON.parse(text);

        } catch (error) {

            throw new Error(
                "Server tidak mengembalikan JSON. HTTP " +
                response.status
            );
        }

        if (!response.ok) {

            throw new Error(
                data.message ||
                "Permintaan gagal."
            );
        }

        return data;
    }


    /* =========================================================
       PREVIEW FORM
       ========================================================= */

    function updatePreview() {

        $("previewNama").textContent =
            $("nama").value.trim() || "—";

        $("previewEmail").textContent =
            $("email").value.trim() || "—";

        $("previewKota").textContent =
            $("kota").value.trim() || "—";

        $("previewPerusahaan").textContent =
            $("perusahaan").value.trim() || "—";
    }


    [
        "nama",
        "email",
        "kota",
        "perusahaan"
    ].forEach(function(id) {

        $(id).addEventListener(
            "input",
            updatePreview
        );

    });


    /* =========================================================
       FORM SUBMIT
       ========================================================= */

    $("formUser").addEventListener(
        "submit",
        async function(event) {

            event.preventDefault();

            const nama =
                $("nama").value.trim();

            const email =
                $("email").value.trim();

            const kota =
                $("kota").value.trim();

            const perusahaan =
                $("perusahaan").value.trim();


            /* VALIDASI */

            if (!nama) {

                showToast(
                    "Nama wajib diisi.",
                    "danger"
                );

                $("nama").focus();

                return;
            }


            if (!email) {

                showToast(
                    "Email wajib diisi.",
                    "danger"
                );

                $("email").focus();

                return;
            }


            if (!kota) {

                showToast(
                    "Kota wajib diisi.",
                    "danger"
                );

                $("kota").focus();

                return;
            }


            if (!perusahaan) {

                showToast(
                    "Perusahaan wajib diisi.",
                    "danger"
                );

                $("perusahaan").focus();

                return;
            }


            const button =
                $("btnKirim");


            /* LOADING */

            button.disabled = true;

            button.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2"></span>' +
                'Mengirim...';

            $("responseBox").className =
                "alert alert-warning status-box d-flex align-items-start gap-2";

            $("responseBox").innerHTML =
                '<span class="spinner-border spinner-border-sm mt-1"></span>' +
                '<span>Sedang mengirim data ke server...</span>';


            $("hasilRespon").textContent =
                "Mengirim request...";


            try {

                const result =
                    await requestJson(
                        "api.php?resource=users", {
                            method: "POST",

                            headers: {
                                "Content-Type": "application/json"
                            },

                            body: JSON.stringify({
                                name: nama,
                                email: email,
                                city: kota,
                                company_name: perusahaan
                            })
                        }
                    );


                /* SUKSES */

                $("responseBox").className =
                    "alert alert-success status-box d-flex align-items-start gap-2";

                $("responseBox").innerHTML =
                    '<i class="bi bi-check-circle-fill mt-1"></i>' +
                    '<span>' +
                    escapeHtml(
                        result.message ||
                        "Data berhasil disimpan."
                    ) +
                    '</span>';


                $("hasilRespon").textContent =
                    JSON.stringify(
                        result,
                        null,
                        2
                    );


                showToast(
                    result.message ||
                    "User berhasil ditambahkan."
                );


                $("formUser").reset();

                updatePreview();


            } catch (error) {

                /* ERROR */

                $("responseBox").className =
                    "alert alert-danger status-box d-flex align-items-start gap-2";

                $("responseBox").innerHTML =
                    '<i class="bi bi-exclamation-triangle-fill mt-1"></i>' +
                    '<span>' +
                    escapeHtml(
                        error.message
                    ) +
                    '</span>';


                $("hasilRespon").textContent =
                    JSON.stringify({
                            success: false,
                            message: error.message
                        },
                        null,
                        2
                    );


                showToast(
                    error.message,
                    "danger"
                );

            } finally {

                button.disabled = false;

                button.innerHTML =
                    '<i class="bi bi-send me-2"></i>' +
                    'Kirim Data';
            }

        }
    );


    /* =========================================================
       INITIAL
       ========================================================= */

    updatePreview();
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>