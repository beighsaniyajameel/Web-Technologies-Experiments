<?php
if($_POST){
$name = $_POST['name'];
echo "Hello ".$name;
}
?>
<html>
<head>
<title>Contact</title>
<link rel="stylesheet" href="style.css">
<style>
h1 { color: blue; }
</style>
</head>
<body style="background-color: lavender;">
<h1><center>Contact</center></h1>
<hr>
<center>
<a href="home.html">Home</a> |
<a href="about.html">About</a> |
<a href="education.html">Education</a> |
<a href="skills.html">Skills</a> |
<a href="contact.php">Contact</a> |
<a href="calculator.html">Calculator</a>
</center>
<hr>
<p align="center" style="color: #333; font-size: 16px; line-height: 1.6; width: 70%; margin: auto;">
<b>Fell free to contact me on:</b></b><br>
Email: saniya@gmail.com <br>
Phone: +91-9798234560
<br>
<form method="post">
Name: <input type="text" name="name"><br><br>
<input type="submit">
</form>
</p>
</body>
</html>


