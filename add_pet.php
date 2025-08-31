<?php 
include 'Pet_Adoption.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Pet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="pet-body">
    <div class="form-container">
        <header class="pet-header">
            <h2>Add New Pet</h2>
            <p>Share a pet for adoption</p>
        </header>

        <nav class="nav-links pet-nav">
            <a href="index.php" class="btn">🏠 Home</a>
            <a href="dashboard.php" class="btn">📊 Dashboard</a>
            <a href="pets.php" class="btn">🐾 All Pets</a>
            <a href="logout.php" class="btn">🚪 Logout</a>
        </nav>

        <div class="form-wrapper">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>Type:</label>
                    <input type="text" name="type" required>
                </div>
                
                <div class="form-group">
                    <label>Age:</label>
                    <input type="number" name="age" required>
                </div>
                
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Image:</label>
                    <input type="file" name="image" required>
                </div>
                
                <input type="submit" name="submit" value="Add Pet" class="btn">
            </form>

            <?php
            if(isset($_POST['submit'])){
                $name = $conn->real_escape_string($_POST['name']);
                $type = $conn->real_escape_string($_POST['type']);
                $age  = $conn->real_escape_string($_POST['age']);
                $desc = $conn->real_escape_string($_POST['description']);
                $user_id = $_SESSION['user_id'];
                
                // Handle file upload
                $image = $_FILES['image']['name'];
                $target_dir = "uploads/";
                $target_file = $target_dir . basename($image);
                
                // Check if image file is a actual image
                $check = getimagesize($_FILES["image"]["tmp_name"]);
                if($check !== false) {
                    if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)){
                        $sql = "INSERT INTO pets (name, type, age, description, image, status, added_by) 
                                VALUES ('$name','$type','$age','$desc','$image','Available', '$user_id')";
                        if($conn->query($sql)){
                            echo "<p class='success'>Pet added successfully!</p>";
                        } else {
                            echo "<p class='error'>Error: " . $conn->error . "</p>";
                        }
                    } else {
                        echo "<p class='error'>Sorry, there was an error uploading your file.</p>";
                    }
                } else {
                    echo "<p class='error'>File is not an image.</p>";
                }
            }
            ?>
        </div>
    </div>
</body>
</html>