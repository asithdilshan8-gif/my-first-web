<?php
include 'db_config.php';
session_start();

// ලොගින් වී නැතිනම් හරවා යැවීම
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// දැනට පවතින දත්ත ලබාගැනීම
$query = "SELECT * FROM students WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Update කිරීමේ Logic එක
if (isset($_POST['update_profile'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    
    $new_image = $user['profile_pic']; // දැනට තියෙන පින්තූරය Default ලෙස තබා ගනී

    // පින්තූරයක් තෝරා ඇත්නම් පමණක් ක්‍රියාත්මක වේ
    if (!empty($_FILES['profile_image']['name'])) {
        $image_name = time() . "_" . $_FILES['profile_image']['name']; // පින්තූරයට අලුත් නමක් දීම
        $target_folder = "uploads/" . $image_name;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_folder)) {
            $new_image = $image_name;
        }
    }

    $update_sql = "UPDATE students SET full_name='$full_name', mobile='$mobile', profile_pic='$new_image' WHERE id='$user_id'";
    
    if (mysqli_query($conn, $update_sql)) {
        echo "<script>alert('Profile Updated Successfully!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Update Failed!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | Beacon Campus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #000; color: #fff; display: flex; align-items: center; justify-content: center; min-height: 100vh; overflow: hidden; }

        .video-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; object-fit: cover; opacity: 0.3; filter: blur(8px); }

        .glass-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 25px;
            width: 100%;
            max-width: 450px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .profile-section { position: relative; width: 120px; height: 120px; margin: 0 auto 25px; }
        
        #preview {
            width: 120px; height: 120px; border-radius: 50%; object-fit: cover;
            border: 3px solid #00d4ff; box-shadow: 0 0 15px rgba(0, 212, 255, 0.5);
        }

        .upload-icon {
            position: absolute; bottom: 5px; right: 5px;
            background: #00d4ff; color: #000; width: 35px; height: 35px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            cursor: pointer; border: 2px solid #000; transition: 0.3s;
        }
        .upload-icon:hover { transform: scale(1.1); background: #fff; }

        h2 { color: #00d4ff; font-size: 24px; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 2px; }

        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { font-size: 13px; color: #aaa; margin-left: 5px; margin-bottom: 5px; display: block; }
        .form-group input {
            width: 100%; padding: 12px 18px; background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 212, 255, 0.2); border-radius: 12px; color: #fff;
            outline: none; transition: 0.3s;
        }
        .form-group input:focus { border-color: #00d4ff; box-shadow: 0 0 10px rgba(0, 212, 255, 0.2); }

        .save-btn {
            width: 100%; padding: 15px; background: #00d4ff; border: none; border-radius: 12px;
            color: #000; font-weight: 600; font-size: 15px; cursor: pointer;
            transition: 0.4s; margin-top: 10px;
        }
        .save-btn:hover { background: #fff; box-shadow: 0 0 20px rgba(0, 212, 255, 0.6); transform: translateY(-2px); }

        .back-link { display: inline-block; margin-top: 20px; color: #aaa; text-decoration: none; font-size: 13px; transition: 0.3s; }
        .back-link:hover { color: #fff; }
    </style>
</head>
<body>

    <video autoplay muted loop playsinline class="video-bg">
        <source src="larana_campus.mp4" type="video/mp4">
    </video>

    <div class="glass-container">
        <form action="" method="POST" enctype="multipart/form-data">
            <h2>Update Profile</h2>

            <div class="profile-section">
                <?php 
                    $current_img = !empty($user['profile_pic']) ? $user['profile_pic'] : 'default.png'; 
                ?>
                <img src="uploads/<?php echo $current_img; ?>" id="preview" alt="Profile">
                <label for="imageUpload" class="upload-icon">
                    <i class="fas fa-camera"></i>
                </label>
                <input type="file" id="imageUpload" name="profile_image" hidden accept="image/*" onchange="previewImage(this)">
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="text" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>" required>
            </div>

            <button type="submit" name="update_profile" class="save-btn">
                <i class="fas fa-check-circle"></i> SAVE CHANGES
            </button>

            <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Return to Dashboard</a>
        </form>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>