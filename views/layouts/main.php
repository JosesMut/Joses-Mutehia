<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Mount Kenya Milk | HOME</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="" name="keywords" />
    <meta content="" name="description" />

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&family=Open+Sans:wght@400;500;600&display=swap"
        rel="stylesheet" />

    <!-- Icon Font Stylesheet -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css"
        rel="stylesheet" />
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css"
        rel="stylesheet" />

    <!-- Libraries Stylesheet -->
    <link href="/lib/animate/animate.min.css" rel="stylesheet" />
    <link href="/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />
    <link href="/lib/lightbox/css/lightbox.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="/css/style.css" rel="stylesheet" />

    <style>
        
        /* Custom styles for blue boxes */
        .blue-experience-box {
            background-color: #0d6efd !important;
            color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .blue-experience-box h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .blue-experience-box small {
            font-size: 1rem;
        }

        .blue-feature-box {
            background-color: #0d6efd !important;
            color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        .blue-feature-box h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .blue-feature-box span {
            font-size: 1rem;
        }

        .light-blue-feature-box {
            background-color: #e3f2fd !important;
            color: #0d6efd;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        .light-blue-feature-box h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
            color: #0d6efd;
        }

        .light-blue-feature-box span {
            font-size: 1rem;
            color: #0d6efd;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .products-section {
            display: flex;
            gap: 20px;
            padding: 40px 30px;
            max-width: 100%;
            margin: 0 auto;
            background: #f8f9fa;
            overflow-x: auto;
        }

        .content-wrapper {
            display: flex;
            flex-direction: column;
            gap: 0;
            /* No space between items */
            background: white;
        }

        .content-block {
            background: white;
            padding: 12px 15px;
            margin: 0;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            min-width: 300px;
            flex: 1;
            gap: 0;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
        }

        .product-icon {
            width: 60px;
            height: 60px;
            min-width: 60px;
            background: linear-gradient(135deg, #17a2b8, #138496);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            margin-bottom: 15px;
        }

        .product-icon::before {
            content: "";
            width: 30px;
            height: 28px;
            border: 3px solid white;
            border-radius: 0 0 8px 8px;
            border-top: none;
            background: white;
            display: block;
            position: relative;
            z-index: 1;
        }

        .product-icon::after {
            content: "";
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            width: 14px;
            height: 18px;
            border: 3px solid white;
            border-left: none;
            border-radius: 0 10px 10px 0;
            background: transparent;
        }

        .product-content {
            flex: 1;
        }

        .product-card h3 {
            color: #2c3e50;
            font-size: 1.3rem;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .product-card p {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 15px;
            word-break: keep-all;
            hyphens: none;
        }

        .arrow {
            color: #17a2b8;
            font-size: 1.2rem;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .products-section {
                grid-template-columns: 1fr;
                padding: 40px 20px;
            }

            .about-section {
                padding: 60px 20px;
            }

            .about-section h2 {
                font-size: 2rem;
            }

            .about-content {
                padding: 30px 20px;
            }

            .values-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        @media (max-width: 1024px) and (min-width: 769px) {
            .products-section {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>
    <!-- Spinner Start -->
    <div
        id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div
            class="spinner-border text-primary"
            role="status"
            style="width: 3rem; height: 3rem"></div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->

    <div
        class="container-fluid px-0"
        style="background-color: #5900ffd3 !important">
        <div
            class="row g-0 d-none d-lg-flex"
            style="background-color: hsla(253, 100%, 50%, 0.89) !important">
            <div
                class="col-lg-6 ps-5 text-start"
                style="background-color: #5900ffd3 !important">
                <div
                    class="h-100 d-inline-flex align-items-center text-light"
                    style="background-color: #5900ffd3 !important">
                    <span>Follow Us:</span>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-instagram"></i></a>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-link text-light" href="">
                        <svg
                            width="16"
                            height="16"
                            fill="currentColor"
                            viewBox="0 0 16 16"
                            style="vertical-align: middle">
                            <path
                                d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3V0Z" />
                        </svg>
                    </a>
                </div>
            </div>
            <div
                class="col-lg-6 text-end"
                style="background-color: #5900ffd3 !important">
                <div
                    class="h-100 d-inline-flex align-items-center text-light py-2 px-4"
                    style="background-color: #5900ffd3 !important">
                    <span class="me-2 fw-semi-bold"><i class="fa fa-phone-alt me-2"></i>Call Us:</span>
                    <span>+254 710 901 376</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
     
    <nav
        class="navbar navbar-expand-lg bg-white navbar-light sticky-top px-4 px-lg-5">
        <a href="/home" class="navbar-brand d-flex align-items-center">
            <a href="/">
                <img style="width: 70px" src="img/logo.png" alt="Your Company" />
            </a>
        </a>
        <button
            type="button"
            class="navbar-toggler me-0"
            data-bs-toggle="collapse"
            data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="/home" class="nav-item nav-link active">Home</a>
                <a href="/about" class="nav-item nav-link">About</a>

                <a href="/products" class="nav-item nav-link">Products</a>
                <div class="nav-item dropdown">
                    <a
                        href="#"
                        class="nav-link dropdown-toggle"
                        data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu bg-light m-0">
                        <a href="CSR" class="dropdown-item">CSR</a>
                        <a href="/Features" class="dropdown-item">Features</a>
                    </div>
                </div>
                
                <a href="/contact" class="nav-item nav-link">Contact</a>
                
                <a href="/Careers" class="nav-item nav-link active">Careers</a>
                 <a href="/BirthdayNominations" class="nav-item nav-link active">Birthday Nominations</a>
            </div>
            <div class="border-start ps-4 d-none d-lg-block"></div>
        </div>
    </nav>
    <!-- Navbar End -->

    {{content}}

    
    <!-- Footer Start -->
    <div
        class="container-fluid footer mt-5 py-5 wow fadeIn"
        data-wow-delay="0.1s"
        style="background-color: #0c2461 !important">
        <div class="container py-5" style="background-color: #0c2461 !important">
            <div class="row g-5" style="background-color: #0c2461 !important">
                <div
                    class="col-lg-3 col-md-6"
                    style="background-color: #0c2461 !important">
                    <h5 class="text-white mb-4">Our Office</h5>
                    <p class="mb-2 text-white">
                        <i class="fa fa-map-marker-alt me-3"></i>P.O. Box 2919 Meru-Kenya
                    </p>
                    <p class="mb-2 text-white">
                        <i class="fa fa-phone-alt me-3"></i>+254710901376
                    </p>
                    <p class="mb-2 text-white">
                        <i class="fa fa-envelope me-3"></i>maziwa@merudairy.co.ke
                    </p>
                    <div class="d-flex pt-3">
                        <a class="btn btn-square btn-light rounded-circle me-2" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-square btn-light rounded-circle me-2" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square btn-light rounded-circle me-2" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-square btn-light rounded-circle me-2" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div
                    class="col-lg-3 col-md-6"
                    style="background-color: #0c2461 !important">
                    <h5 class="text-white mb-4" style="text-align: center">
                        Quick Links
                    </h5>
                    <div style="text-align: center">
                        <a
                            class="btn btn-link text-white"
                            href=""
                            style="display: block; text-align: center">About Us</a>
                        <a
                            class="btn btn-link text-white"
                            href=""
                            style="display: block; text-align: center">Contact Us</a>
                        <a
                            class="btn btn-link text-white"
                            href=""
                            style="display: block; text-align: center">products</a>
                        <a
                            class="btn btn-link text-white"
                            href=""
                            style="display: block; text-align: center">Terms & Condition</a>
                        <a
                            class="btn btn-link text-white"
                            href=""
                            style="display: block; text-align: center">Support</a>
                    </div>
                </div>
                <div
                    class="col-lg-3 col-md-6"
                    style="background-color: #0c2461 !important"></div>
                <div
                    class="col-lg-3 col-md-6"
                    style="background-color: #0c2461 !important">
                    <h5 class="text-white mb-4">Newsletter</h5>
                    <p class="text-white">
                        Dont miss our updates. Sign in to our news letter today
                    </p>
                    <div class="position-relative w-100">
                        <input
                            class="form-control bg-light w-100 py-3 ps-4 pe-5"
                            type="text"
                            placeholder="Your email" />
                        <button
                            type="button"
                            class="btn btn-light py-2 position-absolute top-0 end-0 mt-2 me-2">
                            SignUp
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div
        class="container-fluid copyright py-4"
        style="background-color: #2d3748 !important">
        <div class="container">
            <div class="row">
                <div
                    class="col-md-6 text-center text-md-start mb-3 mb-md-0 text-white">
                    &copy;
                    <a class="fw-semi-bold text-white" href="#">Copyright 2025 Mount Kenya milk</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end text-white">
                    <!-- Additional content can go here -->
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->

    <!-- JavaScript Libraries -->
    <script src="/js/jquery-3.4.1.min.js"></script>
    <script src="/jsbootstrap.js"></script>
    <script src="/lib/wow/wow.min.js"></script>
    <script src="/lib/easing/easing.min.js"></script>
    <script src="/lib/waypoints/waypoints.min.js"></script>
    <script src="/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="/lib/counterup/counterup.min.js"></script>
    <script src="/lib/parallax/parallax.min.js"></script>
    <script src="/lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="/js/main.js"></script>
</body>

</html>
