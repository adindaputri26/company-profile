<?= $this->include('templates/navbar') ?>

<!-- AOS CSS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>
    body,
    html {
        margin: 0;
        padding: 0;
        width: 100%;
        height: 100%;
        font-family: 'Arial', sans-serif;
        background: #16a085;
        scroll-behavior: smooth;
    }

    /* HERO FULLSCREEN */
    #hero {
        width: 100%;
        height: 100vh;
        background-image: url('<?= base_url('images/wallpaper.png') ?>');
        background-size: cover;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        color: #ffffff;
        position: relative;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);
        padding: 0 70px;
    }

    #hero::before {
        content: "";
        position: absolute;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.2);
        top: 0;
        left: 0;
    }

    #hero .hero-content {
        position: left;
        z-index: 2;
        max-width: 700px;
    }

    /* ABOUT SECTION */
    #about {
        padding: 80px 0;
        color: #ffffff;
        text-align: center;
    }

    #about h2 {
        font-size: 2.5rem;
        margin-bottom: 30px;
        font-weight: 700;
    }

    #about p {
        max-width: 700px;
        margin: 0 auto;
        font-size: 1.1rem;
        line-height: 1.8;
    }

    /* SERVICES SECTION */
    #services {
        padding: 80px 0;
        text-align: center;
    }

    #services h2 {
        font-size: 2.5rem;
        margin-bottom: 40px;
        font-weight: 700;
        color: #ffffff;
    }

    #services .col-md-4 i {
        font-size: 3rem;
        color: #ffffff;
        margin-bottom: 15px;
    }

    #services .col-md-4 h5,
    #services .col-md-4 p {
        color: #ffffff;
    }

    #products {
        padding: 80px 0;
        color: #ffffff;
        text-align: center;
    }

    #products h2 {
        font-size: 2.5rem;
        margin-bottom: 50px;
        font-weight: 700;
    }

    #products .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    }

    #products .card {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        border-radius: 15px;
        overflow: hidden;
        color: #ffffff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 350px;
        /* tetap sama */
        display: flex;
        flex-direction: column;
    }

    #products .card img {
        width: 100%;
        height: auto;
        max-height: 150px;
        /* gambar maksimal setinggi ini */
        object-fit: contain;
        /* agar tidak terpotong */
        margin: 0 auto;
        display: block;
    }

    #products .card-body h5,
    #products .card-body p {
        color: #ffffff;
    }
</style>

<!-- HERO SECTION -->
<section id="hero">
    <div class="hero-content" data-aos="fade-left" data-aos-duration="1000">
        <h1 class="fw-bold" style="font-size:3.5rem;">Fresh Vegetables Direct from the Farm</h1>
        <p class="mt-3">
            Providing high-quality organic vegetables, harvested directly from local fields.
        </p>
        <a href="#services" class="btn btn-light px-4 py-2 mt-3 rounded-pill fw-semibold">
            Explore Services
        </a>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about">
    <div class="container" data-aos="fade-up" data-aos-duration="1000">
        <h2>About Us</h2>
        <p>
            We are a family-owned farm dedicated to providing fresh and organic vegetables directly to our customers.
            Our mission is to support healthy living and sustainable agriculture while maintaining strong relationships
            with local farmers. We pride ourselves on quality, transparency, and care for the environment.
        </p>
    </div>
</section>

<!-- SERVICES SECTION -->
<div class="container mt-5">
    <section id="services" class="py-5">
        <h2 class="fw-bold" data-aos="fade-down" data-aos-duration="1000">Our Services</h2>
        <div class="row text-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                <i class="bi bi-egg-fried display-4"></i>
                <h5 class="fw-bold mt-3">Organic Farming</h5>
                <p>We grow vegetables organically without harmful chemicals.</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <i class="bi bi-truck display-4"></i>
                <h5 class="fw-bold mt-3">Direct Delivery</h5>
                <p>Fresh produce delivered straight to your home or business.</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                <i class="bi bi-cart display-4"></i>
                <h5 class="fw-bold mt-3">Wholesale Supply</h5>
                <p>Supplying fresh vegetables to restaurants, markets, and stores.</p>
            </div>
        </div>
    </section>
</div>

<!-- PRODUCTS SECTION -->
<section id="products">
    <div class="container">
        <h2 data-aos="fade-up" data-aos-duration="1000">Our Products</h2>
        <div class="row g-4 mt-4">
            <div class="col-md-4" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="100">
                <div class="card">
                    <img src="<?= base_url('images/lettuce.png') ?>" alt="Lettuce">
                    <div class="card-body">
                        <h5 class="fw-bold">Fresh Lettuce</h5>
                        <p>Crispy and green, perfect for salads and sandwiches.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="200">
                <div class="card">
                    <img src="<?= base_url('images/tomato.png') ?>" alt="Tomato">
                    <div class="card-body">
                        <h5 class="fw-bold">Organic Tomatoes</h5>
                        <p>Juicy and sweet, grown without pesticides.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="300">
                <div class="card">
                    <img src="<?= base_url('images/carrot.png') ?>" alt="Carrots">
                    <div class="card-body">
                        <h5 class="fw-bold">Fresh Carrots</h5>
                        <p>Rich in nutrients, perfect for cooking or snacking.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        once: true, // Animasi hanya sekali ketika muncul
    });
</script>