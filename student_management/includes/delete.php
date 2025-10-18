<?php
if (isset($_POST['student_id'])) {
    try {
        include_once '../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "DELETE FROM students WHERE student_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $_POST['student_id']);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Student deleted successfully!";
        } else {
            $_SESSION['errors'] = ["Unable to delete student."];
        }
    } catch(PDOException $exception) {
        $_SESSION['errors'] = ["Error deleting student: " . $exception->getMessage()];
    }
    
    header("Location: ../index.php");
    exit();
}
?>