<?php
session_start(); // ADD THIS LINE - CRITICAL!

if ($_POST) {
    try {
        include_once '../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        $student_id = $_POST['student_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $course = $_POST['course'];
        $enrollment_date = $_POST['enrollment_date'];
        
        // Validation
        $errors = [];
        if (empty($name)) $errors[] = "Name is required";
        if (empty($email)) $errors[] = "Email is required";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
        if (empty($course)) $errors[] = "Course is required";
        if (empty($enrollment_date)) $errors[] = "Enrollment date is required";
        
        if (empty($errors)) {
            $query = "UPDATE students SET name=:name, email=:email, phone=:phone, course=:course, enrollment_date=:enrollment_date WHERE student_id=:student_id";
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(":student_id", $student_id);
            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":phone", $phone);
            $stmt->bindParam(":course", $course);
            $stmt->bindParam(":enrollment_date", $enrollment_date);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = "Student updated successfully!";
                header("Location: ../index.php");
                exit();
            } else {
                $_SESSION['errors'] = ["Failed to update student."];
            }
        } else {
            $_SESSION['errors'] = $errors;
            header("Location: ../index.php?edit=1&id=" . $student_id);
            exit();
        }
    } catch(PDOException $exception) {
        $_SESSION['errors'] = ["Error updating student: " . $exception->getMessage()];
        header("Location: ../index.php?edit=1&id=" . $student_id);
        exit();
    }
}

// Get student data for editing
if (isset($_GET['id'])) {
    try {
        include_once '../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT * FROM students WHERE student_id = ? LIMIT 0,1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $_GET['id']);
        $stmt->execute();
        
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$student) {
            $_SESSION['errors'] = ["Student not found!"];
            header("Location: ../index.php");
            exit();
        }
    } catch(PDOException $exception) {
        $_SESSION['errors'] = ["Error: " . $exception->getMessage()];
        header("Location: ../index.php");
        exit();
    }
}
?>