<?php
session_start();

// Load stored values if they exist
$name = isset($_COOKIE['name']) ? $_COOKIE['name'] : "";
$dob = isset($_SESSION['dob']) ? $_SESSION['dob'] : "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Store name in cookie (1 hour expiration)
    if (isset($_POST['name'])) {
        $name = $_POST['name'];
        setcookie("name", $name, time() + 3600, "/");
    }

    // Store DOB in session
    if (isset($_POST['dob'])) {
        $dob = $_POST['dob'];
        $_SESSION['dob'] = $dob;
    }
}
?>
<html>

<head>
    <title>Vincent Wk 5 Performance Assessment</title>
</head>

<body>
    <h2>Store your name in a cookie and birthdate in the Session</h2>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" />
        <br><br>

        <label>Date of Birth:</label>
        <input type="text" name="dob" value="<?php echo htmlspecialchars($dob); ?>" />
        <br><br>

        <input type="submit" value="Submit" />
    </form>

    <br>
    <a href="data_display.php">Show Data Display Page</a>
</body>

</html>