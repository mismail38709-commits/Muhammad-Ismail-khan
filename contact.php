<?php
include 'includes/header.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $msg = '<div class="alert alert-success">Message sent successfully! We will contact you soon.</div>';
        } else {
            $msg = '<div class="alert alert-danger">Something went wrong. Please try again.</div>';
        }
    } else {
        $msg = '<div class="alert alert-warning">Please fill in all required fields.</div>';
    }
}
?>

<section class="hero-section py-5" style="padding-top: 150px !important; padding-bottom: 50px !important;">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Contact Us</h1>
        <p class="lead text-white-50">Have questions? We're here to help.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="h-100 p-5 bg-white rounded-4 shadow-sm border">
                    <h3 class="fw-bold mb-4">Get in Touch</h3>
                    <div class="d-flex align-items-start mb-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary me-3">
                            <i class="fas fa-map-marker-alt fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Our Location</h5>
                            <p class="text-secondary">123 Education Street, Tech City, NY 10012</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary me-3">
                            <i class="fas fa-phone fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Phone Number</h5>
                            <p class="text-secondary">+1 234 567 890</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary me-3">
                            <i class="fas fa-envelope fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Email Address</h5>
                            <p class="text-secondary">info@institute.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="p-4 p-md-5 bg-white rounded-4 shadow-lg">
                    <h3 class="fw-bold mb-4">Send us a Message</h3>
                    <?php echo $msg; ?>
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control bg-light border-0 py-3" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control bg-light border-0 py-3" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control bg-light border-0 py-3">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message *</label>
                                <textarea name="message" rows="5" class="form-control bg-light border-0 py-3"
                                    required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-custom w-100 py-3">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>