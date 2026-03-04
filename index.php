<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beacon Campus | Excellence in Education</title>
    
    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: #000;
            color: white;
            overflow-x: hidden;
        }

        
        .video-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: -1;
        }

        #bgVideo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
        }

        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 8%; 
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        
        .navbar-brand {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .logo-img {
            height: 80px;
            width: auto;
            margin-right: 12px;
        }

        .logo-text {
            color: white;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .logo-text span { color: #00d4ff; }
        /* ---------------- */

        .nav-links {
            list-style: none;
            display: flex;
            align-items: center;
        }

        .nav-links li { margin-left: 35px; }

        .nav-links a {
            text-decoration: none;
            color: white;
            font-size: 15px;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-links a:hover { color: #00d4ff; }

        .login-btn {
            background: #00d4ff;
            padding: 10px 25px;
            border-radius: 30px;
            color: black !important;
            font-weight: 600 !important;
        }

        
        section {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 100px 10%;
            text-align: center;
        }

        .hero-section { height: 100vh; }

        .content-box h4 {
            font-size: 18px;
            letter-spacing: 4px;
            color: #00d4ff;
            margin-bottom: 10px;
        }

        .content-box h1 {
            font-size: 75px;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 0px 5px 15px rgba(0,0,0,0.5);
        }

        .content-box p {
            max-width: 700px;
            margin: 0 auto 30px;
            font-size: 18px;
            color: #e0e0e0;
            line-height: 1.6;
        }

        .main-btn {
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            background: #00d4ff;
            color: black;
            transition: 0.3s;
            display: inline-block;
        }

        .main-btn:hover {
            background: white;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,212,255,0.3);
        }

        .glass-box {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 50px;
            border-radius: 20px;
            width: 100%;
        }

        h2 { font-size: 45px; margin-bottom: 20px; color: #00d4ff; }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            margin-top: 40px;
            justify-content: center;
        }

        .card {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            flex: 1;
            min-width: 250px;
            transition: 0.4s;
            border-bottom: 3px solid transparent;
        }

        .card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
            border-bottom: 3px solid #00d4ff;
        }

        /* Footer */
        footer {
            padding: 80px 8% 30px;
            background: rgba(0, 0, 0, 0.95);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: left;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-box h3 {
            font-size: 18px;
            color: #00d4ff;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .footer-box p { color: #bbb; font-size: 14px; line-height: 2; margin-bottom: 10px; }
        .footer-box ul { list-style: none; }
        .footer-box ul li { margin-bottom: 12px; }
        .footer-box ul li a { color: #bbb; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .footer-box ul li a:hover { color: #00d4ff; padding-left: 5px; }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            color: #666;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="video-container">
        <video autoplay muted loop playsinline id="bgVideo">
            <source src="larana_campus.mp4" type="video/mp4">
        </video>
        <div class="overlay"></div>
    </div>

    <nav class="navbar">
        <a href="index.php" class="navbar-brand">
            <img src="logo.jpg" alt="Logo" class="logo-img">
            <div class="logo-text">BEACON<span>CAMPUS</span></div>
        </a>
        
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="auth.php" class="login-btn">Login</a></li>
        </ul>
    </nav>

    <section id="home" class="hero-section">
        <div class="content-box">
            <h4>EXCELLENCE IN EDUCATION</h4>
            <h1>BEACON CAMPUS</h1>
            <p>Empowering the next generation of leaders with world-class education, innovation, and modern learning facilities.</p>
            <div class="buttons">
                <a href="#about" class="main-btn">Explore More</a>
            </div>
        </div>
    </section>

    <section id="about">
        <div class="glass-box">
            <h2>Why Choose Beacon?</h2>
            <p>We provide a student-centered learning environment with the latest technologies to ensure your success in the global industry.</p>
            <div class="card-container">
                <div class="card">
                    <h3>Modern Campus</h3>
                    <p>State-of-the-art classrooms and high-tech computer labs.</p>
                </div>
                <div class="card">
                    <h3>Expert Faculty</h3>
                    <p>Learn from industry experts and highly qualified professors.</p>
                </div>
                <div class="card">
                    <h3>Global Recognition</h3>
                    <p>Our degrees are recognized worldwide for career growth.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="courses">
        <h2>Our Popular Programs</h2>
        <div class="card-container">
            <div class="card">
                <h3>Information Technology</h3>
                <p>Web Development, AI, Data Science & Software Engineering.</p>
            </div>
            <div class="card">
                <h3>Business Management</h3>
                <p>Marketing, Human Resources and Digital Business.</p>
            </div>
            <div class="card">
                <h3>Engineering</h3>
                <p>Mechanical, Civil and Electrical Engineering programs.</p>
            </div>
        </div>
        <br><br>
        <a href="auth.php" class="main-btn" style="background: white;">Join Now</a>
    </section>

    <footer id="contact">
        <div class="footer-container">
            <div class="footer-box">
                <div class="logo-text">BEACON<span>CAMPUS</span></div>
                <p style="margin-top: 20px;">Empowering the next generation with modern education and innovative learning techniques.</p>
            </div>

            <div class="footer-box">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="courses.php">Our Courses</a></li>
                    <li><a href="auth.php">Student Portal</a></li>
                </ul>
            </div>

            <div class="footer-box">
                <h3>Contact Us</h3>
                <p>📍 123 Education Lane, Colombo, Sri Lanka</p>
                <p>📞 +94 112 345 678</p>
                <p>📧 info@beaconcampus.edu</p>
            </div>

            <div class="footer-box">
                <h3>Follow Us</h3>
                <p>Stay connected with us through our social media platforms for latest updates.</p>
                <ul>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">LinkedIn</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2024 Beacon Campus. All Rights Reserved. Designed by Asith</p>
        </div>
    </footer>

</body>
</html>