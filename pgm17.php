<!DOCTYPE html>
<html>
<head>
<title>Factorial Number</title>
<style>
body {
    background: #f2f2f2;
    font-family: Arial;
}
.box {
    background: white;
    width: 350px;
    margin: 90px auto;
    padding: 30px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 0 10px #bbb;
}
h2 { color: #2864e8; }
input {
    padding: 12px;
    width: 90%;
    margin: 10px;
    border: 1px solid #999;
    border-radius: 5px;
}
input[type=submit] {
    background: #2864e8;
    color: white;
    border: none;
    width: 120px;
    cursor: pointer;
}
</style>
</head>

<body>
<div class="box">
<h2>FACTORIAL NUMBER</h2>

<form method="POST">
    <input type="number" name="num" placeholder="Enter a Number" required>
    <input type="submit" name="submit" value="Find Factorial">
</form>

<?php
if(isset($_POST['submit'])) {
    $n = $_POST['num'];
    $fact = 1;
    $steps = "";

    if($n < 0)
        echo "Factorial is not defined for negative numbers.";
    else {
        for($i=1; $i<=$n; $i++)
            $fact *= $i;

        for($i=$n; $i>=1; $i--)
            $steps .= $i . ($i>1 ? " × " : "");

        if($n == 0) $steps = "1";

        echo "<h3>$steps = $fact</h3>";
    }
}
?>
</div>
</body>
</html>

