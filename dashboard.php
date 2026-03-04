<?php
include 'db_config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM students WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$index_no = "BC/ST/" . date('Y') . "/" . sprintf("%04d", $user['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Beacon Campus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { background: #000; color: #fff; overflow-x: hidden; }

    .video-container {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        z-index: -1;
    }
    #bgVideo {
        width: 100%; height: 100%; object-fit: cover;
        filter: blur(10px) brightness(0.4);
    }

    .navbar {
        padding: 15px 8%;
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        background: rgba(255, 255, 255, 0.03); 
        backdrop-filter: blur(15px);
        position: fixed;
        top: 0; width: 100%; z-index: 1000;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .logo { color: #fff; font-size: 22px; font-weight: 700; text-decoration: none; letter-spacing: 1px; }
    .logo span { color: #00d4ff; }

    .nav-links { list-style: none; display: flex; align-items: center; }
    .nav-links li { margin-left: 25px; }
    .nav-links a { text-decoration: none; color: #fff; font-size: 14px; transition: 0.3s; }
    .nav-links a:hover { color: #00d4ff; }

    .btn-logout {
        padding: 7px 18px; background: #ff4b2b; color: white !important; 
        border-radius: 8px; font-weight: 600; transition: 0.3s; font-size: 13px;
    }

    .container {
        max-width: 1100px;
        margin: 110px auto 50px;
        padding: 20px;
        position: relative;
        z-index: 1;
    }

    /* Profile Card එක මැදට සහ සමචතුරස්‍රයක් කිරීමට */
.profile-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(0, 212, 255, 0.2);
    padding: 30px;
    border-radius: 25px; /* කොටුව හතරැස් නමුත් කොන් පොඩ්ඩක් වටකුරුයි */
    
    display: flex;
    flex-direction: column; /* එක යට එක එන්න */
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 15px;

    /* සමචතුරස්‍රය සඳහා සමාන උස සහ පළල */
    width: 300px;  
    height: 300px; 
    
    /* පේජ් එකේ මැදට ගැනීමට */
    margin: 40px auto; 
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5), 0 0 20px rgba(0, 212, 255, 0.1);
    transition: 0.4s;
}

.profile-card:hover {
    transform: translateY(-5px);
    border-color: #00d4ff;
}

/* පින්තූරය රවුමට තබා ගැනීම */
.profile-img-container img {
    width: 110px; /* පින්තූරය ටිකක් ලොකු කළා */
    height: 110px;
    border-radius: 50%; /* මේකෙන් තමයි රවුම් වෙන්නේ */
    object-fit: cover;
    border: 3px solid #00d4ff;
    box-shadow: 0 0 20px rgba(0, 212, 255, 0.4);
}

.profile-info h3 {
    color: #fff;
    font-size: 20px;
    margin-bottom: 2px;
}

.profile-info p {
    color: #aaa;
    font-size: 13px;
    margin-bottom: 15px;
}

/* Edit Button එකේ වෙනස්කම් */
.edit-btn-neon {
    background: rgba(0, 212, 255, 0.1);
    color: #00d4ff;
    padding: 10px 20px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid #00d4ff;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.edit-btn-neon:hover {
    background: #00d4ff;
    color: #000;
    box-shadow: 0 0 25px rgba(0, 212, 255, 0.6);
}

    /* --- අනෙකුත් Styles --- */
    .welcome-box {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        padding: 35px;
        border-radius: 25px;
        border: 1px solid rgba(255,255,255,0.1);
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .welcome-text h1 { color: #fff; font-size: 30px; }
    .welcome-text h1 span { color: #00d4ff; }
    .index-tag { background: rgba(0, 212, 255, 0.15); color: #00d4ff; padding: 5px 12px; border-radius: 5px; font-size: 12px; margin-top: 10px; display: inline-block; }

    .results-container {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(15px);
        padding: 30px;
        border-radius: 25px;
        border: 1px solid rgba(255,255,255,0.08);
        margin-bottom: 30px;
    }

    table { width: 100%; border-collapse: collapse; }
    table th, table td { text-align: left; padding: 18px; border-bottom: 1px solid rgba(255,255,255,0.05); }
    .grade { font-weight: 700; color: #00d4ff; }
    .status-pass { color: #2ecc71; background: rgba(46, 204, 113, 0.1); padding: 4px 10px; border-radius: 4px; }

    .notice-board {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(15px);
        padding: 25px;
        border-radius: 25px;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .notice-wrapper { height: 300px; overflow: hidden; position: relative; }
    .notice-scroll { display: flex; flex-direction: column; animation: scrollUp 10s linear infinite; }
    .notice-item { background: rgba(255, 255, 255, 0.05); padding: 20px; border-radius: 15px; margin-bottom: 15px; border-left: 4px solid #00d4ff; }

    @keyframes scrollUp { 0% { transform: translateY(0); } 100% { transform: translateY(-50%); } }
    </style>
</head>
<body>

    <div class="video-container">
        <video autoplay muted loop playsinline id="bgVideo">
            <source src="larana_campus.mp4" type="video/mp4">
        </video>
    </div>

    <nav class="navbar">
        <a href="index.php" class="logo">BEACON<span>CAMPUS</span></a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><a href="dashboard.php" style="color: #00d4ff;">Dashboard</a></li>
            <li><a href="logout.php" class="btn-logout">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        
        <div class="profile-card">
            <div class="profile-img-container">
                <?php 
                    $user_img = !empty($user['profile_pic']) ? $user['profile_pic'] : 'default.png'; 
                ?>
                <img src="uploads/<?php echo $user_img; ?>" alt="Profile">
            </div>
            <div class="profile-info">
                <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                <p>Manage your account settings</p>
                <a href="edit_profile.php" class="edit-btn-neon">
                    <i class="fas fa-user-edit"></i> EDIT PROFILE
                </a>
            </div>
        </div>

        <div class="welcome-box">
            <div class="welcome-text">
                <h1>Welcome Back, <span><?php echo $user['full_name']; ?>!</span></h1>
                <p>Course: <strong><?php echo $user['course']; ?></strong></p>
                <div class="index-tag">Index No: <?php echo $index_no; ?></div>
            </div>
            <div class="stats" style="text-align: right;">
                <p style="font-size: 13px; color: #aaa;">Current Semester GPA</p>
                <h2 style="color:#00d4ff; font-size: 35px; font-weight: 700;">3.85</h2>
            </div>
        </div>
        
        <div class="results-container">
            <h2>Semester 01 Results Overview</h2>
            <table>
                <thead>
                    <tr>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Grade</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>IT1001</td>
                        <td>Advanced Web Engineering</td>
                        <td class="grade">A</td>
                        <td><span class="status-pass">Pass</span></td>
                    </tr>
                    <tr>
                        <td>IT1002</td>
                        <td>Relational Database Systems</td>
                        <td class="grade">A-</td>
                        <td><span class="status-pass">Pass</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="notice-board">
            <h2>📌 NOTICE BOARD</h2>
            <div class="notice-wrapper">
                <div class="notice-scroll">
                    <div class="notice-item">
                        <p>Semester 02 course registration is now open.</p>
                        <span style="font-size:11px; color:#666;">2026 Feb 23</span>
                    </div>
                    <div class="notice-item" style="border-left-color: #ff4b2b;">
                        <p>The library will be closed this weekend.</p>
                        <span style="font-size:11px; color:#666;">2026 Feb 24</span>
                    </div>
                    <div class="notice-item">
                        <p>Semester 02 course registration is now open.</p>
                        <span style="font-size:11px; color:#666;">2026 Feb 23</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 30px; text-align: center;">
            <p style="color: #666; font-size: 12px;">© 2026 Beacon Campus Student Management System</p>
        </div>
    </div>

</body>
</html>