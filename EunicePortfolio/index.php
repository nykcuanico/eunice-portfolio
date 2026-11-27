<?php
$currentYear = date("Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eunice Cuanico | IT Portfolio</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVIGATION -->
    <header class="navbar">
        <div class="nav-container">

            <a href="#home" class="logo">EUNICE - PORTFOLIO</a>

            <nav class="nav-links">
                <a href="#home">HOME</a>
                <a href="#about">ABOUT</a>
                <a href="#projects">PROJECTS</a>
                <a href="#contact">CONTACT</a>
            </nav>

        </div>
    </header>


    <!-- HERO -->
    <main>

        <section id="home" class="hero">

            <div class="hero-content">

                <p class="eyebrow">IT SUPPORT • SYSTEMS • AUTOMATION</p>

                <h1>
                    Hi, I'm<br>
                    <span>Eunice Cuanico.</span>
                </h1>

                <p class="hero-description">
                    A BSIT graduate focused on practical IT solutions,
                    systems development, troubleshooting, and workflow
                    automation.
                </p>

                <div class="hero-buttons">
                    <a href="#projects" class="btn btn-primary">
                        VIEW PROJECTS
                    </a>

                    <a href="#contact" class="btn btn-outline">
                        CONTACT ME
                    </a>
                </div>

            </div>


            <!-- SIMPLE TECH CARD -->
            <div class="hero-card">

                <div class="card-top">
                    <span>IT PORTFOLIO</span>
                    <span>●</span>
                </div>

                <div class="terminal-content">

                    

                    <p>
                        <span class="terminal-symbol"></span>
                        FOCUS
                    </p>

                    <div class="terminal-tags">
                        <span>IT Support</span>
                        <span>Systems</span>
                        <span>Automation</span>
                    </div>

                    <p>
                        <span class="terminal-symbol"></span>
                        STATUS
                    </p>

                    <p class="available">
                        ● Open to opportunities
                    </p>

                </div>

            </div>

        </section>


        <!-- PROJECTS -->
        <section id="projects" class="projects-section">

            <div class="section-heading">

                <div>
                    <p class="section-label">SELECTED WORK</p>

                    <h2>Featured Projects</h2>
                </div>

                <p class="section-intro">
                    A selection of systems and automation projects
                    demonstrating my technical skills and problem-solving
                    approach.
                </p>

            </div>


            <div class="project-grid">

                <!-- PROJECT 1 -->
                <article class="project-card featured-project">

                    <div class="project-image">
                        <img src="images\helpdesk-dashboard.png.png" alt="IT Help Desk Dashboard">
                    </div>

                    <div class="project-info">

                        <p class="project-number">01 / SYSTEM DEVELOPMENT</p>

                        <h3>IT Help Desk & Ticketing System</h3>

                        <p>
                            A role-based internal IT support system where
                            employees can submit tickets while technicians
                            and administrators manage, assign, update,
                            and resolve IT concerns.
                        </p>

                        <div class="tech-stack">
                            <span>PHP</span>
                            <span>MySQL</span>
                            <span>HTML</span>
                            <span>CSS</span>
                            <span>JavaScript</span>
                        </div>

                        <a href="project-helpdesk.php" class="project-link">
                            VIEW PROJECT →
                        </a>

                    </div>

                </article>


                <!-- PROJECT 2 -->
                <article class="project-card">

                    <div class="project-image">
    <img src="images\wfautomation.jpg" alt="Workflow Automation Project">
</div>

                    <div class="project-info">

                        <p class="project-number">02 / WORKFLOW AUTOMATION</p>

                        <h3>Workflow Automation</h3>

                        <p>
                            Workflow automation research and implementation
                            using tools such as n8n and GoHighLevel to
                            streamline repetitive operational processes.
                        </p>

                        <div class="tech-stack">
                            <span>n8n</span>
                            <span>Webhooks</span>
                            <span>GoHighLevel</span>
                        </div>

                    </div>

                </article>


                <!-- PROJECT 3 -->
                <article class="project-card">

                    <div class="project-image">
    <img src="images\bdrs.jpg" alt="Barangay Document Request System">
</div>

                    <div class="project-info">

                        <p class="project-number">03 / WEB DEVELOPMENT</p>

                        <h3>Barangay Document Request System</h3>

                        <p>
                            A web-based document request system designed
                            to organize requests and improve the management
                            of barangay document transactions.
                        </p>

                        <div class="tech-stack">
                            <span>PHP</span>
                            <span>MySQL</span>
                            <span>HTML</span>
                            <span>CSS</span>
                        </div>

                    </div>

                </article>

            </div>

        </section>


        <!-- ABOUT -->
        <section id="about" class="about-section">

            <div>
                <p class="section-label">ABOUT ME</p>
                <h2>Building practical<br>IT solutions.</h2>
            </div>

            <div class="about-text">

                <p>
                    I am a BSIT graduate with hands-on experience in
                    systems development, IT support, database management,
                    troubleshooting, and workflow automation.
                </p>

                <p>
                    During my internship, I worked with tools and platforms
                    such as ClickUp, n8n, and GoHighLevel while also gaining
                    experience in documenting processes and improving
                    operational workflows.
                </p>

            </div>

        </section>


        <!-- CONTACT -->
        <section id="contact" class="contact-section">

            <p class="section-label">GET IN TOUCH</p>

            <h2>Let's connect.</h2>

            <p>
                Interested in discussing an IT support, systems,
                or technology opportunity?
            </p>


            <!-- CONTACT INFORMATION -->
            <div class="contact-details">

                <!-- EMAIL -->
                <div class="contact-item">

                    <span class="contact-icon">✉</span>

                    <div>
                        <small>EMAIL:</small>

                        <a href="mailto:cuanicoeunice@gmail.com">
                            cuanicoeunice@gmail.com
                        </a>
                    </div>

                </div>


                <!-- PHONE -->
                <div class="contact-item">

                    <span class="contact-icon">☎</span>

                    <div>
                        <small>PHONE:</small>

                        <a href="tel:+639524801824">
                            +63 952 480 1824
                        </a>
                    </div>

                </div>

            </div>


            <!-- CV / RESUME -->
            <div class="resume-buttons">

                <!-- VIEW CV -->
                <a
                    href="assets\Cuanico_Eunice-Resume.pdf"
                    target="_blank"
                    class="contact-button"
                >
                    VIEW MY CV →
                </a>


                <!-- DOWNLOAD CV -->
                <a
                    href="assets\Cuanico_Eunice-Resume.pdf"
                    download
                    class="contact-button contact-button-outline"
                >
                    DOWNLOAD CV ↓
                </a>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <span>© <?php echo $currentYear; ?> Eunice Cuanico</span>

        <span>IT PORTFOLIO</span>

    </footer>


    <script src="script.js"></script>

</body>
</html>