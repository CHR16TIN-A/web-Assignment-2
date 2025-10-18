<?php
if ($_POST) {
    try {
        include_once '../config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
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
            $query = "INSERT INTO students SET name=:name, email=:email, phone=:phone, course=:course, enrollment_date=:enrollment_date";
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":phone", $phone);
            $stmt->bindParam(":course", $course);
            $stmt->bindParam(":enrollment_date", $enrollment_date);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = "Student created successfully!";
                header("Location: ../index.php");
                exit();
            }
        } else {
            $_SESSION['errors'] = $errors;
        }
    } catch(PDOException $exception) {
        $_SESSION['errors'] = ["Error creating student: " . $exception->getMessage()];
    }
}
?>