<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Courses | Beacon Campus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #000; color: #fff; line-height: 1.6; overflow-x: hidden; }

        
        .video-container { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: -1; }
        #bgVideo { width: 100%; height: 100%; object-fit: cover; filter: blur(5px) brightness(0.4); }

       
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 8%; position: fixed; width: 100%; top: 0; z-index: 1000;
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .logo { color: white; font-size: 24px; font-weight: 700; text-decoration: none; }
        .logo span { color: #00d4ff; }
        .nav-links { list-style: none; display: flex; align-items: center; }
        .nav-links li { margin-left: 30px; }
        .nav-links a { text-decoration: none; color: white; font-size: 15px; transition: 0.3s; }
        .nav-links a:hover { color: #00d4ff; }
        
        .login-btn { background: #00d4ff; color: black !important; padding: 8px 20px; border-radius: 20px; font-weight: 600; }

        /* Main Content */
        .container { max-width: 1200px; margin: 120px auto 50px; padding: 0 20px; text-align: center; }
        h1 { font-size: 45px; color: #00d4ff; margin-bottom: 10px; text-transform: uppercase; }
        .subtitle { margin-bottom: 50px; color: #ccc; font-size: 18px; }

        /* Course Grid */
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .course-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.4s;
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .course-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 5px;
            background: #00d4ff;
        }

        .course-card:hover {
            transform: translateY(-10px);
            background: rgba(39, 37, 37, 0.1);
            border-color: #00d4ff;
        }

        .course-card h3 { font-size: 24px; color: #00d4ff; margin-bottom: 15px; }
        .course-card p { color: #ddd; font-size: 15px; margin-bottom: 25px; }

        .join-btn {
            display: inline-block;
            text-decoration: none;
            padding: 12px 30px;
            background: #00d4ff;
            color: #000;
            border-radius: 10px;
            font-weight: 700;
            transition: 0.3s;
        }

        .join-btn:hover { background: #fff; transform: scale(1.05); }

        footer { text-align: center; padding: 40px 0; border-top: 1px solid rgba(255, 255, 255, 0.1); margin-top: 50px; }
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
            <li><a href="about.php">About Us</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="auth.php" class="login-btn">Login</a></li>
        </ul>
    </nav>

    <div class="container">
        <h1>Explore Our Programs</h1>
        <p class="subtitle">Choose the right path for your future success.</p>

        <div class="course-grid">
            <div class="course-card">
                <h3>Information Technology</h3>
                <p>Master the world of coding, AI, and Software Engineering with our industry-leading curriculum.</p>
                <a href="auth.php" class="join-btn">Join Now</a>
            </div>

            <div class="course-card">
                <h3>Business Management</h3>
                <p>Develop leadership skills and strategic thinking to excel in the global business market.</p>
                <a href="auth.php" class="join-btn">Join Now</a>
            </div> 

            <div class="course-card">
                <h3>Human Resources</h3>
                <p>Learn the principles of managing people and building effective teams in modern organizations.</p>
                <a href="auth.php" class="join-btn">Join Now</a>
            </div>

            <div class="course-card">
                <h3>Software Engineering</h3>
                <p>Master the fundamentals of software development, including design, testing, and deployment.</p>
                <a href="auth.php" class="join-btn">Join Now</a>
            </div>

            <div class="course-card">
                <h3>Business English diploma</h3>
                <p>Enhance your communication skills in a professional business environment with our specialized course.</p>
                <a href="auth.php" class="join-btn">Join Now</a>
            </div>

            <div class="course-card">
                <h3>Engineering</h3>
                <p>Learn the principles of modern engineering with hands-on practical sessions and labs.</p>
                <a href="auth.php" class="join-btn">Join Now</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Beacon Campus. All Rights Reserved.</p>
    </footer>

</body>
</html>