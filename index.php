
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 $surname = htmlspecialchars($_POST['surname']);
 $othername = htmlspecialchars($_POST['othername']);
 $gender = htmlspecialchars($_POST['gender']);
 $show = htmlspecialchars($_POST['show']);
 echo "<h2>Survey Submission</h2>";
 echo "Name: " . $surname . " " . $othername . "<br>";
 echo "Gender: " . $gender . "<br>";
 echo "Favourite Show: " . $show . "<br>";
} else {
 echo "No data submitted!";
}
?>