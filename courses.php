<?php include 'includes/header.php'; ?>

<section class="hero-section py-5" style="padding-top: 150px !important; padding-bottom: 50px !important;">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Our Courses</h1>
        <p class="lead text-white-50">Explore our wide range of professional courses designed to boost your career.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Filter/Search (Optional improvement) -->
        <div class="row mb-4">
            <div class="col-md-6 offset-md-3">
                <form action="" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-lg"
                        placeholder="Search courses..."
                        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" class="btn btn-primary-custom">Search</button>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <?php
            $search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%%";
            $sql = "SELECT * FROM courses WHERE title LIKE :search OR description LIKE :search ORDER BY id DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['search' => $search]);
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
                                    <?php echo htmlspecialchars($course['course_type']); ?>
                                </span>
                                <h4 class="fw-bold mb-2">
                                    <?php echo htmlspecialchars($course['title']); ?>
                                </h4>
                                <p class="text-secondary small mb-3">
                                    <?php echo htmlspecialchars(substr($course['description'], 0, 100)); ?>...
                                </p>

                                <?php if ($course['price'] > 0): ?>
                                    <h5 class="text-dark fw-bold mb-3">$
                                        <?php echo number_format($course['price'], 2); ?>
                                    </h5>
                                <?php else: ?>
                                    <h5 class="text-success fw-bold mb-3">Free</h5>
                                <?php endif; ?>

                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="student/apply.php?course_id=<?php echo $course['id']; ?>"
                                        class="btn btn-primary-custom w-100">Apply Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
            } else {
                ?>
                <div class="col-12 text-center py-5">
                    <h3 class="text-muted">No courses found matching your search.</h3>
                    <a href="courses.php" class="btn btn-outline-primary mt-3">View All Courses</a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>