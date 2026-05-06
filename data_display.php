<?php
session_start();

$name = isset($_COOKIE['name']) ? $_COOKIE['name'] : "No cookie value found";
$dob = isset($_SESSION['dob']) ? $_SESSION['dob'] : "No session value found";
?>
<html>

<head>
    <title>Vincent Wk 5 Performance Assessment</title>
</head>

<body>
    <h2>The Name in the Cookie is: <?php echo htmlspecialchars($name); ?></h2>
    <h2>The Birthdate in the Session is: <?php echo htmlspecialchars($dob); ?></h2>

    <br>
    <a href="data_entry.php">Back to Data Entry Page</a>
</body>

</html>