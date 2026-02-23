<?php
session_start();
include 'db.php';

// Optional: Simple admin login check
// You can set a hardcoded password/email or later create an admin table
$admin_logged_in = true; // For now, assume admin is logged in

// Fetch all feedback
$sql = "SELECT feedback.id, students.name AS student_name, teachers.name AS teacher_name, teachers.subject, feedback.rating, feedback.comments, feedback.created_at
        FROM feedback
        JOIN students ON feedback.student_id = students.id
        JOIN teachers ON feedback.teacher_id = teachers.id
        ORDER BY feedback.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Admin Dashboard</h2>
    <a href="logout.php">Logout</a>
    <h3>All Feedback</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Teacher</th>
            <th>Subject</th>
            <th>Rating</th>
            <th>Comments</th>
            <th>Submitted At</th>
        </tr>
        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['student_name']}</td>
                        <td>{$row['teacher_name']}</td>
                        <td>{$row['subject']}</td>
                        <td>{$row['rating']}</td>
                        <td>{$row['comments']}</td>
                        <td>{$row['created_at']}</td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No feedback submitted yet</td></tr>";
        }
        ?>
    </table>
</body>
</html>