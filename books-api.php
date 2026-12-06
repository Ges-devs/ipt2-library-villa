<?php
header("Content-Type: application/json; charset=utf-8");

$jsonFile = file_get_contents("books.json");
$data = json_decode($jsonFile, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);
    echo json_encode(["error" => "Invalid JSON: " . json_last_error_msg()], JSON_PRETTY_PRINT);
    exit;
}

$books = $data["books"] ?? [];

// Apply the genre filter when it is supplied.
if (isset($_GET["genre"]) && $_GET["genre"] !== "") {
    $genre = trim($_GET["genre"]);
    $books = array_filter($books, function ($book) use ($genre) {
        return in_array($genre, $book["genres"], true);
    });
}

// Apply the availability filter when it is supplied.
if (isset($_GET["available"])) {
    $availableFilter = strtolower(trim($_GET["available"]));

    if ($availableFilter === "true" || $availableFilter === "false") {
        $wantedAvailability = ($availableFilter === "true");
        $books = array_filter($books, function ($book) use ($wantedAvailability) {
            return $book["available"] === $wantedAvailability;
        });
    } else {
        http_response_code(400);
        echo json_encode(
            ["error" => "The available filter must be true or false."],
            JSON_PRETTY_PRINT
        );
        exit;
    }
}

// Re-index the filtered array so JSON encodes it as an array.
$books = array_values($books);

$response = [
    "count" => count($books),
    "books" => $books
];

echo json_encode($response, JSON_PRETTY_PRINT);
