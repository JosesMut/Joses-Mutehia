      <style>
        /* Custom styles for job opportunities page */
        .hero-section {
            background: #0d6efd;
            padding: 100px 0;
            color: white;
            text-align: center;
        }
        
        .about-section {
            padding: 80px 0;
            background-color: white;
        }
        
        .section-title {
            color: #0d6efd;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 3px;
            background-color: #0d6efd;
            bottom: -10px;
            left: 0;
        }
        
        .job-opportunities {
            background-color: #f8f9fa;
            padding: 80px 0;
        }
        
        .job-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 25px;
            margin-bottom: 25px;
            border-left: 4px solid #0d6efd;
            transition: transform 0.3s;
        }
        
        .job-card:hover {
            transform: translateY(-5px);
        }
        
        .job-title {
            color: #0d6efd;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .job-meta {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        
        .job-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .job-meta-item i {
            color: #0d6efd;
        }
        
        .job-description {
            color: #333;
            margin-bottom: 15px;
        }
        
        .apply-btn {
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        
        .apply-btn:hover {
            background-color: #0b5ed7;
            color: white;
        }
        
        .no-jobs {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .no-jobs i {
            font-size: 3rem;
            color: #6c757d;
            margin-bottom: 15px;
        }
        
        .updates-section {
            padding: 80px 0;
            background-color: white;
        }
        
        .social-updates {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
        }
        
        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background-color: #0d6efd;
            color: white;
            border-radius: 50%;
            font-size: 1.2rem;
            transition: transform 0.3s;
        }
        
        .social-icon:hover {
            transform: translateY(-3px);
            color: white;
        }
        
        .value-box {
            background-color: white;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            height: 100%;
            border-top: 4px solid #0d6efd;
        }
        
        .value-icon {
            font-size: 2.5rem;
            color: #0d6efd;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #6c757d;
            font-weight: 500;
        }
        
        .alert-notice {
            background-color: #e7f1ff;
            border-left: 4px solid #0d6efd;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 4px;
        }
        
        .icon-display {
            background: #e8f2ff;
            border-radius: 50%;
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .icon-display i {
            font-size: 2.5rem;
            color: #0d6efd;
        }
    </style>
<!-- Hero Section Start -->
    <div class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="icon-display mb-4">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h1 class="display-4 fw-bold mb-4">Join Meru Dairy Cooperative Union</h1>
                    <p class="lead mb-4">Be part of Kenya's leading dairy organization, empowering farmers and delivering quality dairy products nationwide.</p>
                    <a href="#opportunities" class="btn btn-light btn-lg px-5 py-3">View Current Openings</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- About Section Start -->
    <div class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <h2 class="section-title text-center">About Meru Dairy Cooperative Union</h2>
                    <p class="mb-4 text-center">Meru Dairy Cooperative Union is one of Kenya's premier dairy organizations, serving thousands of farmers across Meru County and beyond. For decades, we have been at the forefront of dairy farming innovation, quality milk production, and community development.</p>
                    <p class="mb-4 text-center">Our mission is to empower local dairy farmers through sustainable practices, modern technology, and fair market access while providing consumers with the highest quality dairy products.</p>
                    
                    <div class="row mt-5">
                        <div class="col-sm-6 col-lg-3 mb-4">
                            <div class="value-box">
                                <div class="value-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h4>5,000+</h4>
                                <p class="stat-label">Member Farmers</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3 mb-4">
                            <div class="value-box">
                                <div class="value-icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <h4>50+</h4>
                                <p class="stat-label">Collection Centers</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3 mb-4">
                            <div class="value-box">
                                <div class="value-icon">
                                    <i class="fas fa-industry"></i>
                                </div>
                                <h4>600,000L+</h4>
                                <p class="stat-label">Daily Processing</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3 mb-4">
                            <div class="value-box">
                                <div class="value-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <h4>47</h4>
                                <p class="stat-label">Counties Served</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About Section End -->

    <!-- Job Opportunities Section Start -->
    <div class="job-opportunities" id="opportunities">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <div class="icon-display mb-4">
                        <i class="fas fa-search"></i>
                    </div>
                    <h2 class="section-title">Current Job Opportunities</h2>
                    <p class="lead">Join our dedicated team and help us transform the dairy industry in Kenya</p>
                </div>
            </div>
            
            <div class="alert-notice">
                <h5><i class="fas fa-info-circle me-2"></i>Important Notice</h5>
                <p class="mb-0">We currently don't have any open positions. Please check back regularly or follow our social media for updates on new opportunities.</p>
            </div>
            
            <!-- Job Listings will appear here when available -->
            <div class="no-jobs">
                <i class="fas fa-briefcase"></i>
                <h3 class="mb-3">No Current Openings</h3>
                <p class="mb-4">We don't have any job openings at the moment, but we're always looking for talented individuals to join our team.</p>
                <p>Please check this page regularly for updates on new opportunities.</p>
            </div>
        </div>
    </div>
    <!-- Job Opportunities Section End -->

    <!-- Updates Section Start -->
    <div class="updates-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="social-updates">
                        <div class="icon-display mb-4">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h3 class="section-title text-center">Stay Updated on Job Opportunities</h3>
                        <p class="text-center mb-4">Keep checking our social media channels and website for the latest job openings and company news.</p>
                        
                        <div class="social-icons">
                            <a href="#" class="social-icon">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-icon">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="social-icon">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-icon">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                        
                        <div class="mt-4">
                            <p class="mb-3"><strong>How to stay informed:</strong></p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-primary me-2"></i> Follow our social media accounts</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Check this page regularly</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Subscribe to our newsletter</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Register for job alerts</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Updates Section End -->