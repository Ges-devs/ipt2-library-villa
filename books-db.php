
<?php

header("Content-Type: application/json; charset=utf-8");

// Disable automatic MySQLi error reporting
mysqli_report(MYSQLI_REPORT_OFF);

// Connect to the database
$conn = @new mysqli("localhost", "root", "", "ipt2");

// Check connection
if ($conn->connect_error) {
    http_response_code(500);

    echo json_encode([
        "error" => "Database connection failed"
    ], JSON_PRETTY_PRINT);

    exit;
}

// Retrieve books
$result = $conn->query("SELECT * FROM books");

if (!$result) {
    http_response_code(500);

    echo json_encode([
        "error" => "Could not retrieve books"
    ], JSON_PRETTY_PRINT);

    $conn->close();
    exit;
}

$books = [];

while ($row = $result->fetch_assoc()) {

    $books[] = [
        "isbn" => $row["isbn"],
        "title" => $row["title"],
        "author" => $row["author"],
        "year" => (int)$row["year"],
        "copies" => (int)$row["copies"],
        "available" => (bool)$row["available"],
        "subtitle" => $row["subtitle"],
        "genres" => array_map("trim", explode(",", $row["genres"])),
        "shelf" => [
            "floor" => (int)$row["shelf_floor"],
            "section" => $row["shelf_section"]
        ]
    ];
}

echo json_encode([
    "count" => count($books),
    "books" => $books
], JSON_PRETTY_PRINT);

$conn->close();

?>
