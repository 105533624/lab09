<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Cars</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .search-box { margin-bottom: 20px; }
        input[type="text"] { padding: 8px; width: 250px; }
        input[type="submit"] { padding: 8px 15px; cursor: pointer; }
    </style>
</head>
<body>

    <h1>Search for a Car Model</h1>
    
    <form action="search_result.php" method="GET" class="search-box">
        <label for="model">Enter Car Model:</label>
        <input type="text" id="model" name="model" required placeholder="e.g., Astra, X3, Corolla">
        <input type="submit" value="Search">
    </form>

</body>
</html>