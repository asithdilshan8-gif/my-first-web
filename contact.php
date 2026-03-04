<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Beacon Campus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background: #000;
            color: #fff;
            line-height: 1.6;
            overflow-x: hidden;
        }

        
        .video-container {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100vh;
            z-index: -1;
        }

        #bgVideo {
            width: 100%; height: 100%;
            object-fit: cover;
            filter: blur(10px);
        }

        .overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.8);
        }

        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            position: fixed;
            width: 100%;
            top: 0; z-index: 1000;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo { color: white; font-size: 24px; font-weight: 700; text-decoration: none; }
        .logo span { color: #00d4ff; }

        .nav-links { list-style: none; display: flex; }
        .nav-links li { margin-left: 30px; }
        .nav-links a { text-decoration: none; color: white; font-size: 15px; transition: 0.3s; }
        .nav-links a:hover { color: #00d4ff; }

        .container {
            max-width: 1100px;
            margin: 150px auto 50px;
            padding: 0 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header h1 { font-size: 45px; color: #00d4ff; }

        
        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 40px;
        }

        
        .info-box {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .info-box h2 { color: #00d4ff; margin-bottom: 20px; }
        
        .contact-item {
            margin-bottom: 25px;
        }

        .contact-item h4 { color: #00d4ff; font-size: 18px; margin-bottom: 5px; }
        .contact-item p { color: #ccc; font-size: 15px; }

        
        .form-box {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #00d4ff;
            font-weight: 500;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            outline: none;
            transition: 0.3s;
        }

        .form-group input:focus, .form-group textarea:focus {
            border-color: #00d4ff;
            background: rgba(255, 255, 255, 0.15);
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: #00d4ff;
            color: #000;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #fff;
            transform: scale(1.02);
        }

        footer {
            text-align: center;
            padding: 40px 0;
            margin-top: 50px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 768px) {
            .contact-wrapper { grid-template-columns: 1fr; }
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
    <a href="index.php" class="logo">BEACON<span>CAMPUS</span></a>
    
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="courses.php">Courses</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="auth.php" class="login-btn">Login</a></li>
    </ul>
</nav>

    <div class="container">
        <div class="header">
            <h1>Get In Touch</h1>
            <p>We are here to help you build your future. Reach out to us anytime!</p>
        </div>

        <div class="contact-wrapper">
            <div class="info-box">
                <h2>Contact Info</h2>
                <div class="contact-item">
                    <h4>Campus Address</h4>
                    <p>No 123, Beacon Plaza, Colombo 07, Sri Lanka.</p>
                </div>
                <div class="contact-item">
                    <h4>Phone Number</h4>
                    <p>+94 112 345 678</p>
                    <p>+94 771 234 567</p>
                </div>
                <div class="contact-item">
                    <h4>Email Address</h4>
                    <p>info@beaconcampus.edu</p>
                    <p>admissions@beaconcampus.edu</p>
                </div>
            </div>

            <div class="form-box">
                <form action="send_mail.php" method="POST">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" rows="5" placeholder="How can we help you?" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Beacon Campus. All Rights Reserved.</p>
    </footer>

</body>
</html>