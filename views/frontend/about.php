
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
       
        
        .banner .container {
            position: relative;
            z-index: 2;
        }

        /* Vision Mission Styles */
        :root {
            --primary-blue: #1e3a8a;
            --secondary-blue: #3b82f6;
            --light-blue: #dbeafe;
        }
        
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f8f9fa;
        }
        
        h1, h2, h3 {
            font-family: 'Libre Baskerville', serif;
            color: var(--primary-blue);
        }
        
        .vision-mission-section {
            padding: 60px 0;
        }
        
        /* Smaller Cards with Hover Effects */
        .vm-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(30, 58, 138, 0.1);
            padding: 30px 25px;
            height: 100%;
            border-top: 4px solid var(--primary-blue);
            text-align: center;
            margin-bottom: 25px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .vm-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 20px 40px rgba(30, 58, 138, 0.2);
            border-top: 4px solid var(--secondary-blue);
            z-index: 10;
        }
        
        .vm-icon {
            width: 70px;
            height: 70px;
            background: var(--light-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--primary-blue);
            font-size: 28px;
            transition: all 0.3s ease;
        }
        
        .vm-card:hover .vm-icon {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            transform: scale(1.1);
        }
        
        .vm-card h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            transition: color 0.3s ease;
        }
        
        .vm-card:hover h3 {
            color: var(--secondary-blue);
        }
        
        .vm-card p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 0.95rem;
            transition: transform 0.3s ease;
        }
        
        .vm-card:hover p {
            transform: translateY(-2px);
        }
        
        /* Value Items with Hover */
        .value-item {
            text-align: center;
            padding: 20px 15px;
            transition: all 0.3s ease;
            border-radius: 10px;
            cursor: pointer;
        }
        
        .value-item:hover {
            background: var(--light-blue);
            transform: translateY(-5px);
        }
        
        .value-item:hover .value-icon {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            transform: scale(1.1);
        }
        
        .value-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            color: white;
            font-size: 22px;
            transition: all 0.3s ease;
        }
        
        .value-item h5 {
            font-size: 1rem;
            margin-bottom: 8px;
            transition: color 0.3s ease;
        }
        
        .value-item:hover h5 {
            color: var(--secondary-blue);
        }
        
        .value-item .small {
            font-size: 0.85rem;
            color: #666;
        }
        
        /* Container adjustments for better spacing */
        .container {
            max-width: 1200px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .vm-card {
                padding: 25px 20px;
                margin-bottom: 20px;
            }
            
            .vm-icon {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }
            
            .vision-mission-section {
                padding: 40px 0;
            }
            
            .banner {
                min-height: 250px;
            }
        }
    </style>
</head>

<body>
    <!-- Banner Section -->
    <div class="banner">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center text-white">
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Vision & Mission Section -->
    <section class="vision-mission-section">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10 text-center">
                    <h2 class="text-primary mb-3"> About Us </h2>
                    <h1 class="mb-4">Vision & Mission</h1>
                    <p class="lead">Guided by our core principles, we strive to make a positive impact on our community and the dairy industry through sustainable practices and quality products.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="vm-card">
                        <div class="vm-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Our Vision</h3>
                        <p>To be the leading dairy cooperative in Kenya, recognized for excellence in quality products, sustainable farming practices, and empowering our farmer community.</p>
                        <p>We envision a future where every farmer in the Mount Kenya region thrives through our cooperative model, and consumers enjoy the purest dairy products nature can provide.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="vm-card">
                        <div class="vm-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Our Mission</h3>
                        <p>To process and market high-quality dairy products while improving the livelihoods of our member farmers through sustainable agricultural practices, innovation, and fair trade.</p>
                        <p>We are committed to delivering nutritious dairy products to consumers, supporting our farming community, and implementing environmentally responsible operations.</p>
                    </div>
                </div>
            </div>

            <!-- Values Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="bg-light rounded p-4">
                        <h4 class="text-center mb-4" style="color: var(--primary-blue);">Our Core Values</h4>
                        <div class="row text-center">
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="value-item">
                                    <div class="value-icon">
                                        <i class="fas fa-leaf"></i>
                                    </div>
                                    <h5>Quality</h5>
                                    <p class="small">Highest standards in all products</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="value-item">
                                    <div class="value-icon">
                                        <i class="fas fa-hands-helping"></i>
                                    </div>
                                    <h5>Integrity</h5>
                                    <p class="small">Honest and transparent practices</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="value-item">
                                    <div class="value-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <h5>Community</h5>
                                    <p class="small">Supporting our farming community</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="value-item">
                                    <div class="value-icon">
                                        <i class="fas fa-seedling"></i>
                                    </div>
                                    <h5>Sustainability</h5>
                                    <p class="small">Environmentally responsible practices</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Enhanced animation script with hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.vm-card');
            const valueItems = document.querySelectorAll('.value-item');
            
            // Initial animation for cards
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });
            
            // Initial animation for value items
            valueItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    item.style.transition = 'all 0.5s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, 400 + (index * 100));
            });
        });
    </script>
</body>
</html>