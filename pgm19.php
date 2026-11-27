
<!DOCTYPE html>
<html>
<head>
    <title>Book Information System</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        h2 {
            color: #5b5bd6;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
        }

        button {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.9;
        }

        .message {
            text-align: center;
            padding: 12px;
            margin: 15px 0;
            border-radius: 7px;
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #667eea;
            color: white;
            padding: 13px;
        }

        td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f4f5ff;
        }

        .footer {
            text-align: center;
            color: #888;
            margin-top: 25px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>📚 Book Information System</h1>
    <p class="subtitle">PHP and MySQL Database Management</p>

    <h2>Enter Book Details</h2>

    <?php

    $conn = mysqli_connect(
        "localhost", "root", "", "library"
    );

    if (!$conn) {
        die("Database connection failed");
    }

    if (isset($_POST['submit'])) {

        $book_no = $_POST['book_no'];
        $title = $_POST['title'];
        $edition = $_POST['edition'];
        $publisher = $_POST['publisher'];

        $sql = "INSERT INTO book_details
                (book_no, title, edition, publisher)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "isss",
            $book_no, $title, $edition, $publisher
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='message'>
                  Book details saved successfully!
                  </div>";
        } else {
            echo "<div class='message error'>
                  Error: " .
                  htmlspecialchars(mysqli_stmt_error($stmt)) .
                  "</div>";
        }

        mysqli_stmt_close($stmt);
    }

    ?>

    <form method="POST">

        <div class="form-group">
            <label>Book Number</label>
            <input type="number" name="book_no"
                   placeholder="Enter book number" required>
        </div>

        <div class="form-group">
            <label>Book Title</label>
            <input type="text" name="title"
                   placeholder="Enter book title" required>
        </div>

        <div class="form-group">
            <label>Edition</label>
            <input type="text" name="edition"
                   placeholder="Enter edition" required>
        </div>

        <div class="form-group">
            <label>Publisher</label>
            <input type="text" name="publisher"
                   placeholder="Enter publisher name" required>
        </div>

        <button type="submit" name="submit">
            Save Book Details
        </button>

    </form>

    <h2>All Book Details</h2>

    <div class="table-wrapper">

    <table>

        <tr>
            <th>Book No</th>
            <th>Title</th>
            <th>Edition</th>
            <th>Publisher</th>
        </tr>

        <?php

        $result = mysqli_query(
            $conn,
            "SELECT * FROM book_details ORDER BY book_no"
        );

        while ($row = mysqli_fetch_assoc($result)) {

            echo "<tr>";

            echo "<td>" .
                 htmlspecialchars($row['book_no']) .
                 "</td>";

            echo "<td>" .
                 htmlspecialchars($row['title']) .
                 "</td>";

            echo "<td>" .
                 htmlspecialchars($row['edition']) .
                 "</td>";

            echo "<td>" .
                 htmlspecialchars($row['publisher']) .
                 "</td>";

            echo "</tr>";
        }

        mysqli_close($conn);

        ?>

    </table>

    </div>

    <div class="footer">
        Book Information System | PHP & MySQL
    </div>

</div>

</body>
</html>

