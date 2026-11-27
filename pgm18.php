<!DOCTYPE html>
<html>
<head>
<title>Student Details</title>
<style>
body {
    background: #fceef5;
    font-family: Arial;
}
.box {
    background: white;
    width: 350px;
    margin: 40px auto;
    padding: 30px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 0 10px #bbb;
}
h2 { color: #993399; }
input, textarea {
    padding: 10px;
    width: 90%;
    margin: 8px;
    border: 1px solid #cc99cc;
    border-radius: 5px;
    box-sizing: border-box;
}
input[type=radio] {
    width: auto;
}
input[type=submit] {
    background: #993399;
    color: white;
    border: none;
    cursor: pointer;
}
.result {
    background: #fceef5;
    padding: 10px;
    border-radius: 5px;
    text-align: left;
}
</style>
</head>

<body>
<div class="box">

<h2>STUDENT DETAILS FORM</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Enter Name" required>
    <input type="email" name="email" placeholder="Enter Email ID" required>
    <textarea name="address" placeholder="Enter Address" required></textarea>

    Gender:
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female

    <input type="date" name="dob" required>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
if(isset($_POST['submit'])) {
    echo "<h2>STUDENT DETAILS</h2><div class='result'>";

    foreach(['name'=>'Name', 'email'=>'Email ID', 'address'=>'Address',
    'gender'=>'Gender', 'dob'=>'Date of Birth'] as $key=>$value)
        echo "$value: " . htmlspecialchars($_POST[$key]) . "<br><br>";

    echo "</div>";
}
?>

</div>
</body>
</html>

