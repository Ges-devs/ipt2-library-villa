<?php
// Read the JSON file and convert it into a PHP associative array.
$jsonFile = file_get_contents("books.json");
$data = json_decode($jsonFile, true);

// Stop and show an error if the JSON file is invalid.
if (json_last_error() !== JSON_ERROR_NONE) {
    die("Invalid JSON: " . htmlspecialchars(json_last_error_msg()));
}

$books = $data["books"] ?? [];
$totalCopies = 0;
$availableBooks = 0;

// Calculate the total number of copies and available book titles.
foreach ($books as $book) {
    $totalCopies += (int) $book["copies"];

    if ($book["available"] === true) {
        $availableBooks++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SLCB Library Catalog</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #222;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
        }
        h1, h2 { color: #173b63; }
        h1 { text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 11px;
            text-align: left;
            vertical-align: top;
        }
        th { background: #173b63; color: white; }
        tr:nth-child(even) { background: #f2f5f9; }
        .available { color: #18743a; font-weight: bold; }
        .borrowed { color: #b42318; font-weight: bold; }
        .summary {
            margin-top: 20px;
            padding: 12px 18px;
            background: #e8f0fa;
            border-radius: 8px;
        }
        small { color: #666; }
        @media (max-width: 750px) {
            body { padding: 10px; }
            .container { padding: 12px; overflow-x: auto; }
            table { min-width: 700px; }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>St. Louis College of Bulanao</h1>
    <h2>Library Book Catalog</h2>

    <table>
        <thead>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Year</th>
            <th>Genres</th>
            <th>Shelf</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($books as $book): ?>
            <tr>
                <td>
                    <?php echo htmlspecialchars((string) $book["title"]); ?>
                    <?php if ($book["subtitle"] !== null): ?>
                        <br><small><?php echo htmlspecialchars((string) $book["subtitle"]); ?></small>
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars((string) $book["author"]); ?></td>
                <td><?php echo htmlspecialchars((string) $book["year"]); ?></td>
                <td><?php echo htmlspecialchars(implode(", ", $book["genres"])); ?></td>
                <td>
                    <?php
                    $shelfText = "Floor " . $book["shelf"]["floor"] . " - " . $book["shelf"]["section"];
                    echo htmlspecialchars($shelfText);
                    ?>
                </td>
                <td>
                    <?php if ($book["available"] === true): ?>
                        <span class="available">Available</span>
                    <?php else: ?>
                        <span class="borrowed">Borrowed</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="summary">
        <p><strong>Total Copies:</strong> <?php echo $totalCopies; ?></p>
        <p><strong>Available Books:</strong> <?php echo $availableBooks; ?></p>
    </div>
</div>
</body>
</html>
