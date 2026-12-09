<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}
?>
<?php
include "../db.php";

$user_id = $_SESSION["user_id"];

$sql = "SELECT name, email FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile | ProGear</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="auth-container">

        <h2>Welcome, <?php echo htmlspecialchars($user["name"]); ?>!</h2>

        <p>Email: <?php echo htmlspecialchars($user["email"]); ?></p>

        <br>
        <a href="../index.html">Go to Home</a>

<br><br>

<a href="../routes/logout.php">Logout</a>
        
    </div>

</body>
</html>