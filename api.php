<?php
/**
 * API Sederhana - Praktikum 5
 * CRUD Users & Todos
 * Database: data_api
 */

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "data_api"
);

if (!$conn) {
    respond([
        "success" => false,
        "message" => "Koneksi database gagal: " . mysqli_connect_error()
    ], 500);
}

mysqli_set_charset($conn, "utf8mb4");

$resource = $_GET["resource"] ?? "users";
$method = $_SERVER["REQUEST_METHOD"];
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$rawInput = file_get_contents("php://input");
$input = json_decode($rawInput, true);

if (!is_array($input)) {
    $input = [];
}

if (!in_array($resource, ["users", "todos"], true)) {
    respond([
        "success" => false,
        "message" => "Resource tidak dikenal."
    ], 404);
}

if ($resource === "users") {
    handleUsers($conn, $method, $id, $input);
}

if ($resource === "todos") {
    handleTodos($conn, $method, $id, $input);
}


/* =========================================================
   USERS
   ========================================================= */

function handleUsers($conn, $method, $id, $input)
{
    /* -------------------------
       GET USERS
       ------------------------- */
    if ($method === "GET") {

        if ($id > 0) {
            $stmt = mysqli_prepare(
                $conn,
                "SELECT * FROM users WHERE id = ?"
            );

            if (!$stmt) {
                respond([
                    "success" => false,
                    "message" => "Query user gagal dibuat."
                ], 500);
            }

            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);

            mysqli_stmt_close($stmt);

            if (!$row) {
                respond([
                    "success" => false,
                    "message" => "User tidak ditemukan."
                ], 404);
            }

            respond([
                "success" => true,
                "data" => userResponse($row)
            ]);
        }

        $result = mysqli_query(
            $conn,
            "SELECT * FROM users ORDER BY id ASC"
        );

        if (!$result) {
            respond([
                "success" => false,
                "message" => "Gagal mengambil data user."
            ], 500);
        }

        $users = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = userResponse($row);
        }

        respond($users);
    }


    /* -------------------------
       POST USER
       ------------------------- */
    if ($method === "POST") {

        $name = trim((string) ($input["name"] ?? ""));
        $email = trim((string) ($input["email"] ?? ""));
        $city = trim((string) ($input["city"] ?? ""));
        $companyName = trim((string) ($input["company_name"] ?? ""));

        $username = trim((string) ($input["username"] ?? ""));

        if ($username === "") {
            $username = strtolower(
                preg_replace(
                    '/[^a-zA-Z0-9]+/',
                    '.',
                    $name
                )
            );

            $username = trim($username, ".");

            if ($username === "") {
                $username = "user";
            }
        }

        if ($name === "") {
            respond([
                "success" => false,
                "message" => "Nama wajib diisi."
            ], 422);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            respond([
                "success" => false,
                "message" => "Email tidak valid."
            ], 422);
        }

        if ($city === "") {
            respond([
                "success" => false,
                "message" => "Kota wajib diisi."
            ], 422);
        }

        if ($companyName === "") {
            respond([
                "success" => false,
                "message" => "Perusahaan wajib diisi."
            ], 422);
        }

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO users
            (name, username, email, city, company_name)
            VALUES (?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            respond([
                "success" => false,
                "message" => "Query tambah user gagal dibuat. Pastikan kolom city dan company_name tersedia."
            ], 500);
        }

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $name,
            $username,
            $email,
            $city,
            $companyName
        );

        if (!mysqli_stmt_execute($stmt)) {

            $errorCode = mysqli_stmt_errno($stmt);

            mysqli_stmt_close($stmt);

            if ($errorCode === 1062) {
                respond([
                    "success" => false,
                    "message" => "Username atau email sudah digunakan."
                ], 409);
            }

            respond([
                "success" => false,
                "message" => "User gagal ditambahkan."
            ], 500);
        }

        $newId = mysqli_insert_id($conn);

        mysqli_stmt_close($stmt);

        respond([
            "success" => true,
            "message" => "User berhasil ditambahkan.",
            "data" => [
                "id" => $newId,
                "name" => $name,
                "username" => $username,
                "email" => $email,
                "city" => $city,
                "company_name" => $companyName
            ]
        ], 201);
    }


    /* -------------------------
       PUT / PATCH USER
       ------------------------- */
    if ($method === "PUT" || $method === "PATCH") {

        if ($id < 1) {
            respond([
                "success" => false,
                "message" => "ID user wajib diisi."
            ], 422);
        }

        $name = trim((string) ($input["name"] ?? ""));
        $email = trim((string) ($input["email"] ?? ""));
        $city = trim((string) ($input["city"] ?? ""));
        $companyName = trim((string) ($input["company_name"] ?? ""));

        if ($name === "") {
            respond([
                "success" => false,
                "message" => "Nama wajib diisi."
            ], 422);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            respond([
                "success" => false,
                "message" => "Email tidak valid."
            ], 422);
        }

        if ($city === "") {
            respond([
                "success" => false,
                "message" => "Kota wajib diisi."
            ], 422);
        }

        if ($companyName === "") {
            respond([
                "success" => false,
                "message" => "Perusahaan wajib diisi."
            ], 422);
        }

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE id = ?"
        );

        if (!$check) {
            respond([
                "success" => false,
                "message" => "Query pengecekan user gagal."
            ], 500);
        }

        mysqli_stmt_bind_param($check, "i", $id);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) === 0) {
            mysqli_stmt_close($check);

            respond([
                "success" => false,
                "message" => "User tidak ditemukan."
            ], 404);
        }

        mysqli_stmt_close($check);

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE users
             SET name = ?, email = ?, city = ?, company_name = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            respond([
                "success" => false,
                "message" => "Query update user gagal dibuat."
            ], 500);
        }

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $name,
            $email,
            $city,
            $companyName,
            $id
        );

        if (!mysqli_stmt_execute($stmt)) {

            $errorCode = mysqli_stmt_errno($stmt);

            mysqli_stmt_close($stmt);

            if ($errorCode === 1062) {
                respond([
                    "success" => false,
                    "message" => "Email sudah digunakan."
                ], 409);
            }

            respond([
                "success" => false,
                "message" => "User gagal diperbarui."
            ], 500);
        }

        mysqli_stmt_close($stmt);

        respond([
            "success" => true,
            "message" => "User berhasil diperbarui.",
            "id" => $id
        ]);
    }


    /* -------------------------
       DELETE USER
       ------------------------- */
    if ($method === "DELETE") {

        if ($id < 1) {
            respond([
                "success" => false,
                "message" => "ID user wajib diisi."
            ], 422);
        }

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM users WHERE id = ?"
        );

        if (!$stmt) {
            respond([
                "success" => false,
                "message" => "Query hapus user gagal dibuat."
            ], 500);
        }

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) === 0) {
            mysqli_stmt_close($stmt);

            respond([
                "success" => false,
                "message" => "User tidak ditemukan."
            ], 404);
        }

        mysqli_stmt_close($stmt);

        respond([
            "success" => true,
            "message" => "User berhasil dihapus.",
            "id" => $id
        ]);
    }


    respond([
        "success" => false,
        "message" => "Method tidak didukung."
    ], 405);
}


/* =========================================================
   TODOS
   ========================================================= */

function handleTodos($conn, $method, $id, $input)
{
    if ($method === "GET") {

        if ($id > 0) {

            $stmt = mysqli_prepare(
                $conn,
                "SELECT * FROM todos WHERE id = ?"
            );

            if (!$stmt) {
                respond([
                    "success" => false,
                    "message" => "Query tugas gagal dibuat."
                ], 500);
            }

            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);

            mysqli_stmt_close($stmt);

            if (!$row) {
                respond([
                    "success" => false,
                    "message" => "Tugas tidak ditemukan."
                ], 404);
            }

            respond([
                "success" => true,
                "data" => todoResponse($row)
            ]);
        }

        $result = mysqli_query(
            $conn,
            "SELECT * FROM todos ORDER BY id DESC"
        );

        if (!$result) {
            respond([
                "success" => false,
                "message" => "Gagal mengambil data tugas."
            ], 500);
        }

        $todos = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $todos[] = todoResponse($row);
        }

        respond($todos);
    }


    if ($method === "POST") {

        $title = trim((string) ($input["title"] ?? ""));
        $completed = !empty($input["completed"]) ? 1 : 0;

        if ($title === "") {
            respond([
                "success" => false,
                "message" => "Judul tugas wajib diisi."
            ], 422);
        }

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO todos (title, completed)
             VALUES (?, ?)"
        );

        if (!$stmt) {
            respond([
                "success" => false,
                "message" => "Query tambah tugas gagal dibuat."
            ], 500);
        }

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $title,
            $completed
        );

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            respond([
                "success" => false,
                "message" => "Tugas gagal ditambahkan."
            ], 500);
        }

        $newId = mysqli_insert_id($conn);

        mysqli_stmt_close($stmt);

        respond([
            "success" => true,
            "message" => "Tugas berhasil ditambahkan.",
            "data" => [
                "id" => $newId,
                "title" => $title,
                "completed" => (bool) $completed
            ]
        ], 201);
    }


    if ($method === "PUT" || $method === "PATCH") {

        if ($id < 1) {
            respond([
                "success" => false,
                "message" => "ID tugas wajib diisi."
            ], 422);
        }

        $title = trim((string) ($input["title"] ?? ""));
        $completed = !empty($input["completed"]) ? 1 : 0;

        if ($title === "") {
            respond([
                "success" => false,
                "message" => "Judul tugas wajib diisi."
            ], 422);
        }

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE todos
             SET title = ?, completed = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            respond([
                "success" => false,
                "message" => "Query update tugas gagal dibuat."
            ], 500);
        }

        mysqli_stmt_bind_param(
            $stmt,
            "sii",
            $title,
            $completed,
            $id
        );

        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) === 0) {

            $check = mysqli_prepare(
                $conn,
                "SELECT id FROM todos WHERE id = ?"
            );

            mysqli_stmt_bind_param($check, "i", $id);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            $exists = mysqli_stmt_num_rows($check) > 0;

            mysqli_stmt_close($check);
            mysqli_stmt_close($stmt);

            if (!$exists) {
                respond([
                    "success" => false,
                    "message" => "Tugas tidak ditemukan."
                ], 404);
            }

            respond([
                "success" => true,
                "message" => $completed
                    ? "Tugas sudah selesai."
                    : "Tugas ditandai belum selesai.",
                "id" => $id
            ]);
        }

        mysqli_stmt_close($stmt);

        respond([
            "success" => true,
            "message" => $completed
                ? "Tugas berhasil ditandai selesai."
                : "Tugas dikembalikan menjadi belum selesai.",
            "id" => $id
        ]);
    }


    if ($method === "DELETE") {

        if ($id < 1) {
            respond([
                "success" => false,
                "message" => "ID tugas wajib diisi."
            ], 422);
        }

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM todos WHERE id = ?"
        );

        if (!$stmt) {
            respond([
                "success" => false,
                "message" => "Query hapus tugas gagal dibuat."
            ], 500);
        }

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) === 0) {
            mysqli_stmt_close($stmt);

            respond([
                "success" => false,
                "message" => "Tugas tidak ditemukan."
            ], 404);
        }

        mysqli_stmt_close($stmt);

        respond([
            "success" => true,
            "message" => "Tugas berhasil dihapus.",
            "id" => $id
        ]);
    }


    respond([
        "success" => false,
        "message" => "Method tidak didukung."
    ], 405);
}


/* =========================================================
   RESPONSE FORMAT
   ========================================================= */

function userResponse($row)
{
    return [
        "id" => (int) $row["id"],
        "name" => $row["name"],
        "username" => $row["username"],
        "email" => $row["email"],

        "city" => $row["city"] ?? "",
        "company_name" => $row["company_name"] ?? "",

        "address" => [
            "street" => $row["street"] ?? "",
            "suite" => $row["suite"] ?? "",
            "city" => $row["city"] ?? "",
            "zipcode" => $row["zipcode"] ?? "",
            "geo" => [
                "lat" => $row["lat"] ?? "",
                "lng" => $row["lng"] ?? ""
            ]
        ],

        "phone" => $row["phone"] ?? "",
        "website" => $row["website"] ?? "",

        "company" => [
            "name" => $row["company_name"] ?? "",
            "catchPhrase" => $row["catch_phrase"] ?? "",
            "bs" => $row["bs"] ?? ""
        ]
    ];
}


function todoResponse($row)
{
    return [
        "id" => (int) $row["id"],
        "title" => $row["title"],
        "completed" => (bool) $row["completed"]
    ];
}


/* =========================================================
   JSON RESPONSE
   ========================================================= */

function respond($payload, $status = 200)
{
    http_response_code($status);

    echo json_encode(
        $payload,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

    exit;
}
?>