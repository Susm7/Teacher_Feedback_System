<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'] ?? 0;
$result = $conn->query("SELECT * FROM feedback WHERE id=$id");
if($result->num_rows == 0) die("Feedback not found");
$feedback = $result->fetch_assoc();

if(isset($_POST['update'])){
    $rating = $_POST['rating'];
    $comments = $_POST['comments'];
    $stmt = $conn->prepare("UPDATE feedback SET rating=?, comments=? WHERE id=?");
    $stmt->bind_param("isi", $rating, $comments, $id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Feedback</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Feedback</h2>
        <form method="POST">
            <label>Rating (1-5):</label>
            <input type="number" name="rating" value="<?php echo $feedback['rating']; ?>" min="1" max="5" required><br>
            <label>Comments:</label>
            <textarea name="comments" rows="4" required><?php echo $feedback['comments']; ?></textarea><br>
            <input type="submit" name="update" value="Update Feedback">
        </form>
    </div>
</body>
</html>