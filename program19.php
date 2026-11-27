
<!DOCTYPE html>
<html>
<head>
    <title>Book Information</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: white;
        }

        h2 {
            color: #222;
            font-size: 22px;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: inline-block;
            width: 110px;
            font-size: 14px;
        }

        input {
            padding: 7px;
            margin: 5px 0;
            border: 1px solid #aaa;
            border-radius: 3px;
        }

        input[type="submit"] {
            background: #2864dc;
            color: white;
            border: none;
            padding: 10px 18px;
            cursor: pointer;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background: #174db5;
        }

        .success {
            color: green;
            font-size: 14px;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        hr {
            margin-top: 15px;
        }

        table {
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 550px;
        }

        th {
            background: #2864dc;
            color: white;
            padding: 10px;
            text-align: left;
        }

        td {
            padding: 9px;
            border: 1px solid #aaa;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .table-container {
            overflow-x: auto;
        }
    </style>
</head>

<body>

<h2>Add Book</h2>

<form method="POST">

    <label>Book ID:</label>
    <input type="number" name="book_no" required>
    <br><br>

    <label>Title:</label>
    <input type="text" name="title" required>
    <br><br>

    <label>Edition:</label>
    <input type="number" name="edition" required>
    <br><br>

    <label>Publisher:</label>
    <input type="text" name="publisher" required>
    <br><br>

    <input type="submit" name="submit" value="Add Book">

</form>

<?php

$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {

    $book_no = $_POST['book_no'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    // Check duplicate Book Number

    $check = mysqli_query(
        $conn,
        "SELECT * FROM book_details WHERE book_no='$book_no'"
    );

    if (mysqli_num_rows($check) > 0) {

        echo "<p class='error'>
        Error: Book Number already exists!
        </p>";

    } else {

        $sql = "INSERT INTO book_details
                (book_no, title, edition, publisher)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "isss",
            $book_no, $title, $edition, $publisher
        );

        if (mysqli_stmt_execute($stmt)) {

            echo "<p class='success'>
            Book details inserted successfully!
            </p>";

        } else {

            echo "<p class='error'>
            Error inserting book details.
            </p>";

        }

        mysqli_stmt_close($stmt);
    }
}

?>

<hr>

<h2>ALL BOOK DETAILS</h2>

<div class="table-container">

<table>

<tr>
    <th>Book ID</th>
    <th>Title</th>
    <th>Edition</th>
    <th>Publisher</th>
</tr>

<?php

$result = mysqli_query($conn, "SELECT * FROM book_details");

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr>";

    echo "<td>" . htmlspecialchars($row['book_no']) . "</td>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td>" . htmlspecialchars($row['edition']) . "</td>";
    echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";

    echo "</tr>";
}

mysqli_close($conn);

?>

</table>

</div>

</body>
</html>
