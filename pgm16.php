<!DOCTYPE html>
<html>
<head>
<title>Odd or Even</title>
<style>
body {
    background: #eaf6f6;
    font-family: Arial;
}
.box {
    background: white;
    width: 350px;
    margin: 90px auto;
    padding: 30px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 0 10px #aaa;
}
h2 { color: #008080; }
input {
    padding: 12px;
    width: 90%;
    margin: 10px;
    border: 1px solid #80bcbc;
    border-radius: 5px;
}
input[type=submit] {
    background: #008080;
    color: white;
    border: none;
    width: 120px;
    cursor: pointer;
}
h3 { color: #008080; }
</style>
</head>

<body>
<div class="box">

<h2>ODD OR EVEN</h2>

<form method="GET">
    <input type="number" name="num" placeholder="Enter a Number" required>
    <input type="submit" value="Check">
</form>

<?php
if(isset($_GET['num'])) {
    $num = $_GET['num'];

    if($num % 2 == 0)
        echo "<h3>$num is an Even Number</h3>";
    else
        echo "<h3>$num is an Odd Number</h3>";
}
?>

</div>
</body>
</html>

