<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaweesha Budween | Creative Web Developer Portfolio</title>
    <style>
      
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Roboto, sans-serif; }
        html { scroll-behavior: smooth; }
        body { background-color: #0f172a; color: #f1f5f9; line-height: 1.6; }
      
        nav { position: fixed; top: 0; left: 0; width: 100%; background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(8px); border-bottom: 1px solid #1e293b; z-index: 1000; padding: 20px 0; }
        .nav-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.3rem; font-weight: 700; color: #38bdf8; text-transform: uppercase; letter-spacing: 1px; }
        .nav-links { display: flex; list-style: none; gap: 30px; }
        .nav-links a { color: #94a3b8; text-decoration: none; font-weight: 500; font-size: 0.95rem; transition: color 0.3s; }
        .nav-links a:hover { color: #38bdf8; }

        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
     
        .hero { min-height: 100vh; display: flex; align-items: center; padding-top: 80px; background: radial-gradient(circle at 90% 10%, #1e1b4b 0%, #0f172a 60%); }
        .hero-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 40px; align-items: center; width: 100%; }
        .hero-text h1 { font-size: 3.5rem; line-height: 1.1; margin-bottom: 15px; color: #f8fafc; }
        .hero-text h1 span { color: #38bdf8; }
        .hero-text p { font-size: 1.2rem; color: #94a3b8; margin-bottom: 30px; }
        .btn { display: inline-block; background: #38bdf8; color: #0f172a; padding: 12px 30px; font-weight: 600; text-decoration: none; border-radius: 6px; transition: transform 0.2s, background 0.3s; border: none; cursor: pointer; }
        .btn:hover { background: #0ea5e9; transform: translateY(-2px); }
        
        /* Photo Framing System */
        .hero-image-wrapper { position: relative; display: flex; justify-content: center; }
        .creative-shape-bg { width: 320px; height: 320px; background: linear-gradient(45deg, #38bdf8, #4f46e5); border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; position: absolute; z-index: 1; animation: morphingEffect 8s ease-in-out infinite alternate; filter: blur(4px); opacity: 0.7; }
        .profile-img { width: 300px; height: 300px; border-radius: 50%; object-fit: cover; position: relative; z-index: 2; border: 4px solid #1e293b; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.5); }

        @keyframes morphingEffect {
            0% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            100% { border-radius: 70% 30% 30% 70% / 70% 70% 30% 30%; }
        }

        section { padding: 100px 0 60px 0; border-bottom: 1px solid #1e293b; }
        section h2 { font-size: 2.2rem; margin-bottom: 40px; color: #f8fafc; position: relative; display: inline-block; }
        section h2::after { content: ''; display: block; width: 50%; height: 4px; background: #38bdf8; margin-top: 8px; border-radius: 2px; }

        .skills-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .skill-card { background: #1e293b; padding: 25px; border-radius: 8px; border: 1px solid #334155; text-align: center; transition: border-color 0.3s; }
        .skill-card:hover { border-color: #38bdf8; }
        .skill-card h3 { font-size: 1.4rem; color: #e2e8f0; }

        .timeline { display: flex; flex-direction: column; gap: 30px; }
        .timeline-item { background: #1e293b; border-left: 4px solid #38bdf8; padding: 25px; border-radius: 0 8px 8px 0; }
        .timeline-title { font-size: 1.25rem; font-weight: 600; color: #f8fafc; margin-bottom: 5px; }
        .timeline-institution { color: #38bdf8; font-weight: 500; font-size: 0.95rem; margin-bottom: 10px; }

        .contact-layout-box { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 40px; background: #1e293b; border-radius: 12px; overflow: hidden; border: 1px solid #334155; }
        .contact-graphic-panel { position: relative; min-height: 100%; background: #111827; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .form-embedded-img { width: 100%; height: 100%; object-fit: cover; opacity: 0.65; position: absolute; top:0; left:0; }
        .graphic-overlay-text { position: relative; z-index: 5; padding: 30px; text-align: center; background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: center; }
        
        .contact-form-panel { padding: 40px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; }
        input { width: 100%; background: #0f172a; border: 1px solid #334155; padding: 12px; border-radius: 6px; color: #fff; font-size: 1rem; transition: border-color 0.3s; }
        input:focus { border-color: #38bdf8; outline: none; }
        
        /* Message Display Elements */
        .error { color: #f87171; font-size: 0.85rem; margin-top: 6px; }
        .success { background: #065f46; color: #34d399; padding: 15px; border-radius: 6px; margin-bottom: 25px; font-weight: 600; border: 1px solid #047857; }

        footer { background: #0b0f19; padding: 40px 0; border-top: 1px solid #1e293b; text-align: center; color: #64748b; font-size: 0.95rem; }
        footer a { color: #38bdf8; text-decoration: none; font-weight: 500; }
        footer a:hover { text-decoration: underline; }
        .footer-spacer { margin-top: 10px; font-size: 0.85rem; }

        /* Responsive Optimization Queries */
        @media(max-width: 900px) {
            .hero-grid, .contact-layout-box { grid-template-columns: 1fr; }
            .hero-text { text-align: center; }
            .hero-text h1 { font-size: 2.6rem; }
            .contact-graphic-panel { min-height: 200px; }
        }
    </style>
</head>
<body>


    <nav>
        <div class="nav-container">
            <div class="logo">KB Portfolio</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#qualifications">Qualifications</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Frame -->
    <header id="home" class="hero">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-text">
                    <h1>Hi, I am <br><span>Kaweesha Budween</span></h1>
                    <p>A creative web developer passionate about writing structured code and designing robust architectures.</p>
                    <a href="#contact" class="btn">Let's Connect</a>
                </div>
                <div class="hero-image-wrapper">
                    <div class="creative-shape-bg"></div>
                    <!-- Replace with your actual photo path, e.g., images/profile.jpg -->
                    <img src="C:\xampp\htdocs\MVC patern\img\myphoto.jpg" alt="Kaweesha Budween Photo" class="profile-img">
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- skills -->
        <section id="skills">
            <h2>Technical Skills</h2>
            <div class="skills-container">
                <div class="skill-card"><h3>HTML</h3></div>
                <div class="skill-card"><h3>CSS</h3></div>
                <div class="skill-card"><h3>C Language</h3></div>
                <div class="skill-card"><h3>C#</h3></div>
            </div>
        </section>

        <!-- Educational Qualifications -->
        <section id="qualifications">
            <h2>Qualifications</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-title">Bachelor of Information Technology</div>
                    <div class="timeline-institution">University of Moratuwa</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-title">Bachelor of Health Science Honours in Health Information and Communication Technology</div>
                    <div class="timeline-institution">Gampaha Wickramarachchi University of Indigenous Medicine</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-title">Diploma in English</div>
                    <div class="timeline-institution">IMBS Campus</div>
                </div>
            </div>
        </section>

        <!-- form -->
        <section id="contact">
            <h2>Get In Touch</h2>
            
            <div class="contact-layout-box">
               
                <div class="contact-graphic-panel">
                   
                    <img src="C:\xampp\htdocs\MVC patern\img\form.webp" alt="Contact Context Visual" class="form-embedded-img">
                    <div class="graphic-overlay-text">
                        <h3>Let's build something exceptional together</h3>
                    </div>
                </div>

                <!-- Form Inputs  -->
                <div class="contact-form-panel">
                    <?php if (!empty($successMessage)): ?>
                        <div class="success"><?php echo $successMessage; ?></div>
                    <?php endif; ?>

                      <form action="index.php#contact" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($oldData['first_name'] ?? ''); ?>">
                        <?php if (isset($errors['first_name'])): ?><div class="error"><?php echo $errors['first_name']; ?></div><?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($oldData['last_name'] ?? ''); ?>">
                        <?php if (isset($errors['last_name'])): ?><div class="error"><?php echo $errors['last_name']; ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="telephone">Telephone Number</label>
                    <input type="text" id="telephone" name="telephone" value="<?php echo htmlspecialchars($oldData['telephone'] ?? ''); ?>" placeholder="e.g., +1234567890">
                    <?php if (isset($errors['telephone'])): ?><div class="error"><?php echo $errors['telephone']; ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($oldData['email'] ?? ''); ?>" placeholder="name@example.com">
                    <?php if (isset($errors['email'])): ?><div class="error"><?php echo $errors['email']; ?></div><?php endif; ?>
                </div>

                <button type="submit">Submit Form Details</button>
            </form>

                        <button type="submit" class="btn" style="width: 100%;">Submit Verification</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <!-- footer -->
    <footer>
        <div class="container">
            <p>Contact Email: <a href="mailto:kaweeshabudween10@gamil.com">kaweeshabudween10@gamil.com</a></p>
            <div class="footer-spacer">&copy; <?php echo date('Y'); ?> Kaweesha Budween. All Rights Reserved.</div>
        </div>
    </footer>

</body>
</html>