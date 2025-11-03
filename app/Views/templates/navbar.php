<div class="navbar-wrapper">
    <nav class="navbar navbar-expand-lg modern-nav shadow">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">GreenFarm</a>
            <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/home') ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
</div>

<style>
    /* Navbar wrapper */
    .navbar-wrapper {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        width: 92%;
        z-index: 9999;
        display: flex;
        justify-content: center;
    }

    /* Modern Navbar */
    .modern-nav {
        width: 100%;
        display: flex;
        align-items: center;
        padding: 12px 35px;
        border-radius: 50px;
        background: linear-gradient(135deg, #075244 0%, #27ae60 100%);
        transition: .3s ease-in-out;
        border: none;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .modern-nav:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18);
    }

    .navbar-brand {
        color: #ffffff !important;
        /* Brand GreenFarm berwarna putih */
    }

    .nav-link {
        color: #ffffff !important;
        font-weight: 600;
        transition: .3s;
    }

    .nav-link:hover {
        opacity: 0.85;
    }

    /* HERO SECTION */
    #hero {
        width: 100%;
        height: 100vh;
        background: url('https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
        display: flex;
        align-items: flex-start;
        position: relative;
        color: white;
        padding-top: 150px;
        padding-right: 70px;
    }

    #hero .container-hero {
        max-width: 88%;
        margin: 0 auto;
        display: flex;
        justify-content: flex-end;
        padding-right: 20px;
    }

    .hero-content {
        max-width: 520px;
        position: relative;
        z-index: 5;
        text-align: left;
    }
</style>