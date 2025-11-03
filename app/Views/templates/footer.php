<!-- FOOTER -->
<footer class="footer bg-dark-green text-white mt-5" style=" background: #075244ff; color: #ffffff;">
    <div class="container py-4">
        <div class="row">

            <!-- Brand & Description -->
            <div class="col-md-6 mb-4 mb-md-0" data-aos="fade-up">
                <h5 class="fw-bold">GreenFarm</h5>
                <p class="small text-white-50">
                    Delivering fresh and organic vegetables directly from local farms. Sustainable, healthy, and reliable.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-3 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                <h6 class="fw-bold">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?= base_url('/home') ?>" class="text-white text-decoration-none footer-link">Home</a></li>
                    <li><a href="#services" class="text-white text-decoration-none footer-link">Services</a></li>
                    <li><a href="#products" class="text-white text-decoration-none footer-link">Products</a></li>
                    <li><a href="#about" class="text-white text-decoration-none footer-link">About</a></li>
                    <li><a href="#contact" class="text-white text-decoration-none footer-link">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <h6 class="fw-bold">Contact</h6>
                <p class="small mb-1"><i class="bi bi-envelope-fill me-2"></i> info@greenfarm.com</p>
                <p class="small mb-0"><i class="bi bi-telephone-fill me-2"></i> +62 812-3456-7890</p>
            </div>

        </div>
    </div>

    <div class="bg-dark text-center text-white py-3 small">
        © <?= date('Y') ?> GreenFarm. All rights reserved.
    </div>
</footer>

<!-- Smooth Scroll Script -->
<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>