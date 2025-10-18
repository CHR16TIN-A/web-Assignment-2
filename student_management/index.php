<?php
session_start();

// Load student data if in edit mode
$student = null;
if (isset($_GET['edit']) && isset($_GET['id'])) {
    try {
        include_once 'config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT * FROM students WHERE student_id = ? LIMIT 0,1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $_GET['id']);
        $stmt->execute();
        
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$student) {
            $_SESSION['errors'] = ["Student not found!"];
            header("Location: index.php");
            exit();
        }
    } catch(PDOException $exception) {
        $_SESSION['errors'] = ["Error: " . $exception->getMessage()];
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="assests/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Student Management System</h1>
        </div>

        <!-- Display Messages -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Display Errors -->
        <?php if (isset($_SESSION['errors'])): ?>
            <div class="alert alert-error">
                <?php 
                foreach ($_SESSION['errors'] as $error) {
                    echo htmlspecialchars($error) . "<br>";
                }
                unset($_SESSION['errors']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Create/Edit Form -->
        <div class="card">
            <h2><?php echo isset($_GET['edit']) ? 'Edit Student' : 'Add New Student'; ?></h2>
            <form action="includes/<?php echo isset($_GET['edit']) ? 'update.php' : 'create.php'; ?>" method="POST">
                <?php if (isset($_GET['edit']) && isset($student)): ?>
                    <input type="hidden" name="student_id" value="<?php echo $student['student_id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" 
                           value="<?php echo isset($student) ? htmlspecialchars($student['name']) : ''; ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo isset($student) ? htmlspecialchars($student['email']) : ''; ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?php echo isset($student) ? htmlspecialchars($student['phone']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="course">Course *</label>
                    <select id="course" name="course" required>
                        <option value="">Select Course</option>
                        <option value="Computer Science" <?php echo (isset($student) && $student['course'] == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                        <option value="Business Administration" <?php echo (isset($student) && $student['course'] == 'Electronic') ? 'selected' : ''; ?>>Electronic Engineering</option>
                        <option value="Electrical Engineering" <?php echo (isset($student) && $student['course'] == '') ? 'selected' : 'Electrical'; ?>>Electrical Engineering</option>
                        <option value="Mechanical Engineering" <?php echo (isset($student) && $student['course'] == 'Mechanical Engineering') ? 'selected' : ''; ?>>Mechanical Engineering</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="enrollment_date">Enrollment Date *</label>
                    <input type="date" id="enrollment_date" name="enrollment_date" 
                           value="<?php echo isset($student) ? $student['enrollment_date'] : ''; ?>" 
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <?php echo isset($_GET['edit']) ? 'Update Student' : 'Add Student'; ?>
                </button>
                
                <?php if (isset($_GET['edit'])): ?>
                    <a href="index.php" class="btn">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Students List -->
        <div class="card">
            <h2>Students List</h2>
            <?php 
            // Include read.php to get students data
            include 'includes/read.php'; 
            ?>
            
            <?php if (count($students) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course</th>
                            <th>Enrollment Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student_item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student_item['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($student_item['name']); ?></td>
                                <td><?php echo htmlspecialchars($student_item['email']); ?></td>
                                <td><?php echo htmlspecialchars($student_item['phone']); ?></td>
                                <td><?php echo htmlspecialchars($student_item['course']); ?></td>
                                <td><?php echo htmlspecialchars($student_item['enrollment_date']); ?></td>
                                <td class="action-buttons">
                                    <a href="index.php?edit=1&id=<?php echo $student_item['student_id']; ?>" class="btn btn-warning">Edit</a>
                                    <form action="includes/delete.php" method="POST" style="display: inline;" onsubmit="return confirmDelete()">
                                        <input type="hidden" name="student_id" value="<?php echo $student_item['student_id']; ?>">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No students found. Add some students to get started!</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete this student? This action cannot be undone.");
        }
        
        // Optional: Add form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const name = document.getElementById('name').value.trim();
                    const email = document.getElementById('email').value.trim();
                    const course = document.getElementById('course').value;
                    const enrollmentDate = document.getElementById('enrollment_date').value;
                    
                    if (!name || !email || !course || !enrollmentDate) {
                        e.preventDefault();
                        alert('Please fill in all required fields.');
                        return false;
                    }
                    
                    // Email validation
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(email)) {
                        e.preventDefault();
                        alert('Please enter a valid email address.');
                        return false;
                    }
                });
            }
        });
    </script>
</body>
</html>