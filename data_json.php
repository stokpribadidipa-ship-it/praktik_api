<?php
header("Content-Type: application/json");

$conn = mysqli_connect("localhost", "root", "", "data_api");

if (!$conn) {
    die(json_encode([
        "status" => "error",
        "message" => "Koneksi database gagal"
    ]));
}

$sql = "SELECT * FROM users ORDER BY id ASC";
$query = mysqli_query($conn, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {

    $data[] = [
        "id" => (int)$row["id"],
        "name" => $row["name"],
        "username" => $row["username"],
        "email" => $row["email"],

        "address" => [
            "street" => $row["street"],
            "suite" => $row["suite"],
            "city" => $row["city"],
            "zipcode" => $row["zipcode"],
            "geo" => [
                "lat" => $row["lat"],
                "lng" => $row["lng"]
            ]
        ],

        "phone" => $row["phone"],
        "website" => $row["website"],

        "company" => [
            "name" => $row["company_name"],
            "catchPhrase" => $row["catch_phrase"],
            "bs" => $row["bs"]
        ]
    ];
}

echo json_encode($data, JSON_PRETTY_PRINT);

mysqli_close($conn);
?>