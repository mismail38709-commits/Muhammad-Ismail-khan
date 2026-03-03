<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center">
    <div class="hero-shape" style="top: -50px; left: -50px;"></div>
    <div class="hero-shape" style="bottom: -100px; right: -50px; width: 400px; height: 400px;"></div>

    <div class="container position-relative z-2">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 fade-in">
                <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill fw-bold">🚀 Start Your Career
                    Today</span>
                <h1 class="display-3 fw-bold mb-4">Master Digital Skills with <span class="text-white"
                        style="text-shadow: 0 0 20px rgba(255,255,255,0.3);">Real Experts</span></h1>
                <p class="lead mb-4 text-white-50">Join thousands of students learning YouTube Automation, Freelancing,
                    and Web Development. Get certified and start earning online.</p>
                <div class="d-flex gap-3">
                    <a href="student/apply.php" class="btn btn-light btn-lg px-4 fw-bold text-primary">Apply Now</a>
                    <a href="courses.php" class="btn btn-outline-light btn-lg px-4 fw-bold">View Courses</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://source.unsplash.com/random/600x600/?student,learning" alt="Students Learning"
                    class="img-fluid rounded-4 shadow-lg border border-3 border-white fade-in"
                    style="animation-delay: 0.2s;">
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container py-5">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                        style="width: 70px; height: 70px; font-size: 2rem;">
                        <i class="fab fa-youtube"></i>
                    </div>
                    <h4 class="fw-bold">YouTube Automation</h4>
                    <p class="text-secondary">Learn how to grow channels without showing your face and earn passive
                        income.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100">
                    <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                        style="width: 70px; height: 70px; font-size: 2rem;">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h4 class="fw-bold">Web Development</h4>
                    <p class="text-secondary">Master HTML, CSS, PHP, and Modern Frameworks to build professional
                        websites.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100">
                    <div class="icon-box bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                        style="width: 70px; height: 70px; font-size: 2rem;">
                        <i class="fas fa-sack-dollar"></i>
                    </div>
                    <h4 class="fw-bold">Online Earning</h4>
                    <p class="text-secondary">Discover legitimate ways to earn money online through freelancing and
                        digital sales.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Courses -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title fw-bold text-dark">Popular Courses</h2>
            <p class="text-secondary">Choose from our most requested skill development programs.</p>
        </div>

        <div class="row g-4">
            <!-- Dynamic Courses Loop (Example placeholders for now) -->
            <?php
            // Limit to 3 for homepage
            $stmt = $pdo->query("SELECT * FROM courses ORDER BY id DESC LIMIT 3");
            $courses = $stmt->fetchAll();

            if (count($courses) > 0) {
                foreach ($courses as $course) {
                    ?>
                    <div class="col-md-4">
                        <div class="course-card">
                            <img src="<?php echo !empty($course['thumbnail']) ? $course['thumbnail'] : 'assets/images/course-default.jpg'; ?>"
                                class="course-img" alt="<?php echo $course['title']; ?>">
                            <div class="p-4">
                                <span class="badge bg-primary mb-2">
                                    <?php echo $course['course_type']; ?>
                                </span>
                                <h4 class="fw-bold mb-2">
                                    <?php echo $course['title']; ?>
                                </h4>
                                <p class="text-secondary small mb-3">
                                    <?php echo substr($course['description'], 0, 100); ?>...
                                </p>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="text-primary fw-bold mb-0">Free</h5>
                                    <a href="student/apply.php?course_id=<?php echo $course['id']; ?>"
                                        class="btn btn-outline-primary btn-sm rounded-pill">Apply Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
            } else {
                ?>
                <div class="col-12 text-center">
                    <p class="alert alert-info">No courses available at the moment. Please check back later.</p>
                </div>
            <?php } ?>
        </div>

        <div class="text-center mt-5">
            <a href="courses.php" class="btn btn-primary-custom">View All Courses <i
                    class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-dark text-white position-relative">
    <div class="container py-4 text-center z-2 position-relative">
        <h2 class="display-5 fw-bold mb-4">Ready to Start Your Learning Journey?</h2>
        <p class="lead mb-4 text-white-50">Join our institute and get access to premium content, expert mentorship, and
            career guidance.</p>
        <a href="student/apply.php" class="btn btn-light btn-lg px-5 fw-bold text-primary">Join Now</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>