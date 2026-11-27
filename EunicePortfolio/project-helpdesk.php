<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>IT Help Desk & Ticketing System | Eunice Cuanico</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVIGATION -->
    <header class="navbar">

        <div class="nav-container">

            <a href="index.php" class="logo">EUNICE - PORTFOLIO</a>

            <nav class="nav-links">
                <a href="index.php">HOME</a>
                <a href="index.php#about">ABOUT</a>
                <a href="index.php#projects">PROJECTS</a>
                <a href="index.php#contact">CONTACT</a>
            </nav>

        </div>

    </header>


    <!-- PROJECT HEADER -->
    <main>

        <section class="project-detail-hero">

            <div>

                <p class="section-label">
                    PROJECT 01 / SYSTEM DEVELOPMENT
                </p>

                <h1>
                    IT Help Desk<br>
                    <span>& Ticketing System</span>
                </h1>

                <p class="project-detail-intro">
                    A web-based internal IT support and ticketing system
                    designed to help employees submit IT concerns and
                    allow technicians and administrators to manage,
                    assign, update, and resolve support requests.
                </p>

            </div>

            <div class="project-meta">

                <div>
                    <span>ROLE</span>
                    <strong>System Developer</strong>
                </div>

                <div>
                    <span>TYPE</span>
                    <strong>Web Application</strong>
                </div>

                <div>
                    <span>DATABASE</span>
                    <strong>MySQL</strong>
                </div>

                <div>
                    <span>ENVIRONMENT</span>
                    <strong>XAMPP</strong>
                </div>

            </div>

        </section>


        <!-- PROJECT PREVIEW -->
        <section class="project-preview">

    <div class="project-slideshow">

        <div class="slide active">
            <img src="images\helpdesk-dashboard.png.png" alt="IT Help Desk Dashboard">
            <div class="slide-caption">Login Dashboard</div>
        </div>

        <div class="slide">
            <img src="images\helpdesk-technician.png.png" alt="IT Help Desk Technician Dashboard">
            <div class="slide-caption">Technician Dashboard</div>
        </div>

        <div class="slide">
            <img src="images\helpdesk-admin.png.png" alt="IT Help Desk Admin Dashboard">
            <div class="slide-caption">Admin Dashboard</div>
        </div>

        <button class="slide-btn prev" onclick="changeSlide(-1)">‹</button>
        <button class="slide-btn next" onclick="changeSlide(1)">›</button>

    </div>

    <div class="slide-dots">
        <span class="dot active" onclick="showSlide(0)"></span>
        <span class="dot" onclick="showSlide(1)"></span>
        <span class="dot" onclick="showSlide(2)"></span>
    </div>

</section>


        <!-- PROJECT OVERVIEW -->
        <section class="project-overview">

            <div class="overview-title">

                <p class="section-label">
                    OVERVIEW
                </p>

                <h2>
                    A practical workflow<br>
                    for internal IT support.
                </h2>

            </div>

            <div class="overview-text">

                <p>
                    The system was developed to simulate a real-world
                    internal IT help desk environment. Employees can
                    report technical concerns through a centralized
                    ticketing system instead of relying on informal
                    requests.
                </p>

                <p>
                    Technicians can then review assigned requests,
                    update ticket statuses, provide support updates,
                    and resolve issues. Administrators have a broader
                    view of users, tickets, and system activity.
                </p>

            </div>

        </section>


        <!-- WORKFLOW -->
        <section class="workflow-section">

            <div class="workflow-heading">

                <p class="section-label">
                    TICKET WORKFLOW
                </p>

                <h2>
                    From request<br>
                    to resolution.
                </h2>

            </div>


            <div class="workflow-grid">

                <div class="workflow-step">

                    <span>01</span>

                    <h3>Submit</h3>

                    <p>
                        An employee creates a support ticket and
                        provides the category, priority, subject,
                        and description of the issue.
                    </p>

                </div>


                <div class="workflow-step">

                    <span>02</span>

                    <h3>Assign</h3>

                    <p>
                        A technician or administrator reviews the
                        request and assigns it to the appropriate
                        technician.
                    </p>

                </div>


                <div class="workflow-step">

                    <span>03</span>

                    <h3>Work</h3>

                    <p>
                        The technician investigates the issue,
                        updates the ticket status, and records
                        support information.
                    </p>

                </div>


                <div class="workflow-step">

                    <span>04</span>

                    <h3>Resolve</h3>

                    <p>
                        Once the issue has been addressed, the
                        technician can mark the ticket as resolved
                        and the employee can view the update.
                    </p>

                </div>

            </div>

        </section>


        <!-- FEATURES -->
        <section class="features-section">

            <div class="section-heading">

                <div>

                    <p class="section-label">
                        SYSTEM FEATURES
                    </p>

                    <h2>
                        What I built.
                    </h2>

                </div>

            </div>


            <div class="feature-grid">

                <div class="feature-card">

                    <span>01</span>

                    <h3>Role-Based Access</h3>

                    <p>
                        Separate access and dashboards for
                        employees, technicians, and administrators.
                    </p>

                </div>


                <div class="feature-card">

                    <span>02</span>

                    <h3>Ticket Management</h3>

                    <p>
                        Create, view, assign, update, resolve,
                        and track IT support tickets.
                    </p>

                </div>


                <div class="feature-card">

                    <span>03</span>

                    <h3>Status & Priority</h3>

                    <p>
                        Tickets can be categorized by priority
                        and tracked through different statuses.
                    </p>

                </div>


                <div class="feature-card">

                    <span>04</span>

                    <h3>Support Updates</h3>

                    <p>
                        Technicians can provide comments and
                        updates directly on support tickets.
                    </p>

                </div>


                <div class="feature-card">

                    <span>05</span>

                    <h3>Activity Logs</h3>

                    <p>
                        Important ticket actions are recorded
                        with the responsible user and timestamp.
                    </p>

                </div>


                <div class="feature-card">

                    <span>06</span>

                    <h3>Admin Dashboard</h3>

                    <p>
                        Administrators can monitor users, tickets,
                        statuses, and overall system activity.
                    </p>

                </div>

            </div>

        </section>


        <!-- TECHNOLOGIES -->
        <section class="technology-section">

            <div>

                <p class="section-label">
                    TECHNOLOGY
                </p>

                <h2>
                    Built with practical<br>
                    web technologies.
                </h2>

            </div>


            <div class="technology-list">

                <span>PHP</span>
                <span>MySQL</span>
                <span>HTML5</span>
                <span>CSS3</span>
                <span>JavaScript</span>
                <span>XAMPP</span>

            </div>

        </section>


        <!-- LIVE DEMO -->
        <section class="demo-section">

            <p class="section-label">
                TRY THE SYSTEM
            </p>

            <h2>
                Explore the<br>
                Help Desk System.
            </h2>

            <p>
                Open the working system to explore the employee,
                technician, and administrator workflows.
            </p>

            <a
                href="http://localhost/ITHelpDesk/"
                target="_blank"
                class="btn btn-primary"
            >
                OPEN LIVE DEMO →
            </a>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <span>© <?php echo date("Y"); ?> Eunice Cuanico</span>

        <a href="index.php">
            ← BACK TO PORTFOLIO
        </a>

    </footer>


</body>

<script>

let currentSlide = 0;
const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");

function showSlide(index) {

    if (index >= slides.length) {
        currentSlide = 0;
    } else if (index < 0) {
        currentSlide = slides.length - 1;
    } else {
        currentSlide = index;
    }

    slides.forEach(slide => {
        slide.classList.remove("active");
    });

    dots.forEach(dot => {
        dot.classList.remove("active");
    });

    slides[currentSlide].classList.add("active");
    dots[currentSlide].classList.add("active");
}

function changeSlide(direction) {
    showSlide(currentSlide + direction);
}

/* Automatically change screenshot every 4 seconds */
setInterval(() => {
    showSlide(currentSlide + 1);
}, 4000);

</script>
</html>