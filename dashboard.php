<?php
session_start();
include 'db.php';

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

// Fetch teachers
$teachers = $conn->query("SELECT * FROM teachers");

// Handle feedback submission
if(isset($_POST['submit_feedback'])){
    $teacher_id = $_POST['teacher_id'];
    $rating = $_POST['rating'];
    $comments = $_POST['comments'];
    $student_id = $_SESSION['student_id'];

    $stmt = $conn->prepare("INSERT INTO feedback (student_id, teacher_id, rating, comments) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $student_id, $teacher_id, $rating, $comments);
    $stmt->execute();
    $success = "Feedback submitted successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['student_name']; ?>!</h2>
    <a href="logout.php">Logout</a>

    <h3>Submit Feedback</h3>
    <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <form method="POST">
        Teacher:
        <select name="teacher_id" required>
            <option value="">Select Teacher</option>
            <?php while($row = $teachers->fetch_assoc()){ ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['name'] . " (" . $row['subject'] . ")"; ?>
                </option>
            <?php } ?>
        </select><br><br>

        Rating (1-5): <input type="number" name="rating" min="1" max="5" required><br><br>
        Comments: <br>
        <textarea name="comments" rows="4" cols="50" required></textarea><br><br>
        <input type="submit" name="submit_feedback" value="Submit Feedback">
    </form>
    <script src="js/script.js"></script>
</body>

</html>