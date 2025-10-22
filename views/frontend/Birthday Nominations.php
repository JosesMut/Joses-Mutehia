
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary-blue: #1e3a8a;
            --secondary-blue: #3b82f6;
            --light-blue: #eff6ff;
            --dark-blue: #0a2463;
            --accent: #10b981;
        }

        body {
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--primary-blue) 50%, var(--secondary-blue) 100%);
            color: #333;
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 1000px;
            width: 100%;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .logo-icon {
            font-size: 2.5rem;
            color: var(--primary-blue);
        }

        h1 {
            color: var(--primary-blue);
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #4b5563;
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
        }

        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        @media (max-width: 768px) {
            .content {
                grid-template-columns: 1fr;
            }
        }

        .auth-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
        }

        .nomination-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: none;
        }

        .info-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-blue);
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #d1d5db;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--secondary-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        .category-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 10px;
        }

        @media (max-width: 480px) {
            .category-options {
                grid-template-columns: 1fr;
            }
        }

        .category-card {
            border: 2px solid #d1d5db;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .category-card:hover {
            border-color: var(--secondary-blue);
            transform: translateY(-3px);
        }

        .category-card.selected {
            border-color: var(--secondary-blue);
            background-color: var(--light-blue);
        }

        .category-icon {
            font-size: 24px;
            margin-bottom: 8px;
            color: var(--primary-blue);
        }

        .auth-btn {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: block;
            margin: 20px auto 0;
            width: 100%;
        }

        .auth-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(59, 130, 246, 0.4);
        }

        .submit-btn {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: block;
            margin: 30px auto 0;
            width: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(59, 130, 246, 0.4);
        }

        .submit-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .auth-tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #d1d5db;
        }

        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 15px;
            cursor: pointer;
            font-weight: 600;
            color: #6b7280;
            transition: all 0.3s;
        }

        .auth-tab.active {
            color: var(--primary-blue);
            border-bottom: 3px solid var(--primary-blue);
        }

        .auth-form {
            display: none;
        }

        .auth-form.active {
            display: block;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding: 15px;
            background: var(--light-blue);
            border-radius: 10px;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .logout-btn {
            background: transparent;
            border: 1px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            margin-left: auto;
        }

        .logout-btn:hover {
            background: var(--primary-blue);
            color: white;
        }

        .info-card h2 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }

        .benefits-list {
            list-style-type: none;
        }

        .benefits-list li {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
        }

        .benefits-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: var(--accent);
            font-weight: bold;
            font-size: 1.2rem;
        }

        .nomination-counter {
            text-align: center;
            margin-top: 20px;
            color: #6b7280;
            font-style: italic;
        }

        .testimonial {
            background: var(--light-blue);
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
            border-left: 4px solid var(--secondary-blue);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 10px;
        }

        .testimonial-author {
            text-align: right;
            font-weight: 600;
            color: var(--primary-blue);
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: rgba(255, 255, 255, 0.8);
            padding: 20px;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 15px;
        }

        .social-links a {
            color: white;
            font-size: 1.5rem;
            transition: transform 0.3s;
        }

        .social-links a:hover {
            transform: translateY(-3px);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .form-error {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 5px;
            display: none;
        }

        .loading {
            opacity: 0.7;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-cow logo-icon"></i>
                <h1>Meru Dairy</h1>
            </div>
            <p class="subtitle">Celebrating our valued customers! Login to nominate someone special for our Birthday Honors program.</p>
        </header>

        <div class="content">
            <div class="auth-section" id="authSection">
                <div class="auth-tabs">
                    <div class="auth-tab active" onclick="switchAuthTab('login')">Login</div>
                    <div class="auth-tab" onclick="switchAuthTab('register')">Register</div>
                </div>

                <div class="alert" id="authAlert"></div>

                <div class="auth-form active" id="loginForm">
                    <div class="form-group">
                        <label for="loginEmail">Email</label>
                        <input type="email" id="loginEmail" placeholder="Enter your email">
                    </div>
                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <input type="password" id="loginPassword" placeholder="Enter your password">
                    </div>
                    <button class="auth-btn" onclick="login()">Login</button>
                    <p style="text-align: center; margin-top: 15px;">
                        <a href="#" style="color: var(--primary-blue);">Forgot your password?</a>
                    </p>
                </div>

                <div class="auth-form" id="registerForm">
                    <div class="form-group">
                        <label for="registerName">Full Name</label>
                        <input type="text" id="registerName" placeholder="Enter your full name">
                    </div>
                    <div class="form-group">
                        <label for="registerEmail">Email</label>
                        <input type="email" id="registerEmail" placeholder="Enter your email">
                    </div>
                    <div class="form-group">
                        <label for="registerPassword">Password</label>
                        <input type="password" id="registerPassword" placeholder="Create a password">
                    </div>
                    <div class="form-group">
                        <label for="registerConfirmPassword">Confirm Password</label>
                        <input type="password" id="registerConfirmPassword" placeholder="Confirm your password">
                    </div>
                    <button class="auth-btn" onclick="register()">Create Account</button>
                </div>
            </div>

            <div class="nomination-section" id="nominationSection">
                <div class="user-info">
                    <div class="user-avatar" id="userAvatar">JD</div>
                    <div>
                        <div id="userName">John Doe</div>
                        <div style="font-size: 0.9rem; color: #6b7280;" id="userEmail">john.doe@example.com</div>
                    </div>
                    <button class="logout-btn" onclick="logout()">Logout</button>
                </div>

                <form id="nominationForm">
                    <div class="form-group">
                        <label for="customerName">Customer's Full Name *</label>
                        <input type="text" id="customerName" name="customerName" required placeholder="Enter customer's full name">
                        <div class="form-error" id="customerNameError">Please enter customer's name</div>
                    </div>

                    <div class="form-group">
                        <label for="location">Location *</label>
                        <input type="text" id="location" name="location" required placeholder="Enter customer's location">
                        <div class="form-error" id="locationError">Please enter customer's location</div>
                    </div>

                    <div class="form-group">
                        <label for="customerSince">Customer Since</label>
                        <input type="text" id="customerSince" name="customerSince" placeholder="e.g., 5 years, since 2018">
                    </div>

                    <div class="form-group">
                        <label>Award Category *</label>
                        <div class="category-options">
                            <div class="category-card" onclick="selectCategory(this)" data-category="loyalty">
                                <div class="category-icon"><i class="fas fa-heart"></i></div>
                                <strong>Loyalty Champion</strong>
                                <p>Long-term dedicated customer</p>
                            </div>
                            <div class="category-card" onclick="selectCategory(this)" data-category="community">
                                <div class="category-icon"><i class="fas fa-users"></i></div>
                                <strong>Community Builder</strong>
                                <p>Supports local initiatives</p>
                            </div>
                            <div class="category-card" onclick="selectCategory(this)" data-category="innovation">
                                <div class="category-icon"><i class="fas fa-lightbulb"></i></div>
                                <strong>Product Innovator</strong>
                                <p>Creative use of our products</p>
                            </div>
                            <div class="category-card" onclick="selectCategory(this)" data-category="advocate">
                                <div class="category-icon"><i class="fas fa-bullhorn"></i></div>
                                <strong>Brand Advocate</strong>
                                <p>Promotes Meru Dairy products</p>
                            </div>
                        </div>
                        <input type="hidden" id="selectedCategory" name="category" required>
                        <div class="form-error" id="categoryError">Please select an award category</div>
                    </div>

                    <div class="form-group">
                        <label for="nominationReason">Why are you nominating this customer? *</label>
                        <textarea id="nominationReason" name="nominationReason" required placeholder="Tell us why this customer deserves special recognition..."></textarea>
                        <div class="form-error" id="nominationReasonError">Please provide a reason for nomination</div>
                    </div>

                    <div class="form-group">
                        <label for="specialMemory">Special Memory with Meru Dairy (Optional)</label>
                        <textarea id="specialMemory" name="specialMemory" placeholder="Share a memorable story involving this customer and Meru Dairy..."></textarea>
                    </div>

                    <button type="submit" class="submit-btn" id="submitNominationBtn">
                        <i class="fas fa-paper-plane"></i> Submit Nomination
                    </button>
                </form>

                <div class="nomination-counter">
                    <p><strong id="nominationCount">124</strong> nominations received so far!</p>
                </div>
            </div>

            <div class="info-card">
                <h2><i class="fas fa-info-circle"></i> About the Program</h2>
                <p>As part of our birthday celebration, we're honoring the customers who make Meru Dairy special. Selected nominees will receive:</p>
                
                <ul class="benefits-list">
                    <li>Special birthday recognition on our social media</li>
                    <li>Exclusive Meru Dairy gift hamper</li>
                    <li>Feature in our customer spotlight newsletter</li>
                    <li>Invitation to our annual customer appreciation event</li>
                    <li>Personalized certificate of appreciation</li>
                </ul>

                <div class="testimonial">
                    <p class="testimonial-text">"Being nominated last year was such a wonderful surprise! The gift hamper was amazing, and I felt truly valued as a Meru Dairy customer."</p>
                    <p class="testimonial-author">- Jane Wanjiku, Meru</p>
                </div>

                <h2 style="margin-top: 30px;"><i class="fas fa-question-circle"></i> How It Works</h2>
                <ol class="benefits-list">
                    <li>Create an account or login to nominate</li>
                    <li>Fill out the nomination form with customer details</li>
                    <li>Our team reviews all nominations</li>
                    <li>Winners are selected based on impact and stories</li>
                    <li>Celebration events take place throughout the month</li>
                </ol>
            </div>
        </div>

        <footer>
            <p>Celebrating Our Customers | Meru Dairy - Quality Dairy Products Since 1980</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
        </footer>
    </div>

    <script>
        // Authentication state
        let currentUser = null;
        let selectedCategoryCard = null;

        // Switch between login and register tabs
        function switchAuthTab(tab) {
            document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
            
            if (tab === 'login') {
                document.querySelector('.auth-tab:nth-child(1)').classList.add('active');
                document.getElementById('loginForm').classList.add('active');
            } else {
                document.querySelector('.auth-tab:nth-child(2)').classList.add('active');
                document.getElementById('registerForm').classList.add('active');
            }
        }

        // Show alert message
        function showAlert(message, type) {
            const alert = document.getElementById('authAlert');
            alert.textContent = message;
            alert.className = `alert alert-${type}`;
            alert.style.display = 'block';
            
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        }

        // Show form error
        function showError(fieldId, message) {
            const errorElement = document.getElementById(fieldId + 'Error');
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.style.display = 'block';
            }
        }

        // Hide form error
        function hideError(fieldId) {
            const errorElement = document.getElementById(fieldId + 'Error');
            if (errorElement) {
                errorElement.style.display = 'none';
            }
        }

        // Register new user
        function register() {
            const name = document.getElementById('registerName').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('registerConfirmPassword').value;
            
            if (!name || !email || !password) {
                showAlert('Please fill in all fields', 'error');
                return;
            }
            
            if (password !== confirmPassword) {
                showAlert('Passwords do not match', 'error');
                return;
            }
            
            // In a real app, you would send this to a server
            // For demo, we'll just store in localStorage
            const users = JSON.parse(localStorage.getItem('meruDairyUsers') || '[]');
            
            if (users.find(u => u.email === email)) {
                showAlert('An account with this email already exists', 'error');
                return;
            }
            
            users.push({
                name,
                email,
                password // In a real app, this should be hashed
            });
            
            localStorage.setItem('meruDairyUsers', JSON.stringify(users));
            showAlert('Account created successfully! Please login.', 'success');
            switchAuthTab('login');
            
            // Clear form
            document.getElementById('registerForm').reset();
        }

        // Login user
        function login() {
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            if (!email || !password) {
                showAlert('Please enter both email and password', 'error');
                return;
            }
            
            // In a real app, you would verify with a server
            const users = JSON.parse(localStorage.getItem('meruDairyUsers') || '[]');
            const user = users.find(u => u.email === email && u.password === password);
            
            if (!user) {
                showAlert('Invalid email or password', 'error');
                return;
            }
            
            // Login successful
            currentUser = user;
            document.getElementById('authSection').style.display = 'none';
            document.getElementById('nominationSection').style.display = 'block';
            
            // Update user info
            document.getElementById('userName').textContent = user.name;
            document.getElementById('userEmail').textContent = user.email;
            document.getElementById('userAvatar').textContent = 
                user.name.split(' ').map(n => n[0]).join('').toUpperCase();
            
            // Clear form
            document.getElementById('loginForm').reset();
        }

        // Logout user
        function logout() {
            currentUser = null;
            document.getElementById('authSection').style.display = 'flex';
            document.getElementById('nominationSection').style.display = 'none';
            document.getElementById('nominationForm').reset();
            
            if (selectedCategoryCard) {
                selectedCategoryCard.classList.remove('selected');
                selectedCategoryCard = null;
            }
        }

        // Category selection
        function selectCategory(card) {
            if (selectedCategoryCard) {
                selectedCategoryCard.classList.remove('selected');
            }
            
            card.classList.add('selected');
            selectedCategoryCard = card;
            document.getElementById('selectedCategory').value = card.getAttribute('data-category');
            hideError('category');
        }

        // Validate nomination form
        function validateNominationForm() {
            let isValid = true;
            
            // Validate customer name
            const customerName = document.getElementById('customerName').value.trim();
            if (!customerName) {
                showError('customerName', 'Please enter customer name');
                isValid = false;
            } else {
                hideError('customerName');
            }
            
            // Validate location
            const location = document.getElementById('location').value.trim();
            if (!location) {
                showError('location', 'Please enter customer location');
                isValid = false;
            } else {
                hideError('location');
            }
            
            // Validate category
            const category = document.getElementById('selectedCategory').value;
            if (!category) {
                showError('category', 'Please select an award category');
                isValid = false;
            } else {
                hideError('category');
            }
            
            // Validate nomination reason
            const nominationReason = document.getElementById('nominationReason').value.trim();
            if (!nominationReason) {
                showError('nominationReason', 'Please provide a reason for nomination');
                isValid = false;
            } else {
                hideError('nominationReason');
            }
            
            return isValid;
        }

        // Handle nomination form submission
        function handleNominationSubmit(e) {
            e.preventDefault();
            console.log('Form submission triggered');
            
            if (!currentUser) {
                showAlert('Please login to submit a nomination', 'error');
                return;
            }
            
            // Validate form
            if (!validateNominationForm()) {
                return;
            }
            
            // Disable submit button and show loading state
            const submitBtn = document.getElementById('submitNominationBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            document.getElementById('nominationForm').classList.add('loading');
            
            // Get form data
            const formData = {
                customerName: document.getElementById('customerName').value.trim(),
                location: document.getElementById('location').value.trim(),
                customerSince: document.getElementById('customerSince').value.trim(),
                category: document.getElementById('selectedCategory').value,
                nominationReason: document.getElementById('nominationReason').value.trim(),
                specialMemory: document.getElementById('specialMemory').value.trim(),
                nominator: currentUser.name,
                nominatorEmail: currentUser.email,
                timestamp: new Date().toISOString()
            };

            console.log('Form data:', formData);
            
            // Simulate API call with timeout
            setTimeout(() => {
                // Save nomination to localStorage for demo
                const nominations = JSON.parse(localStorage.getItem('meruDairyNominations') || '[]');
                nominations.push(formData);
                localStorage.setItem('meruDairyNominations', JSON.stringify(nominations));
                
                // Show success message
                alert(`Thank you for nominating ${formData.customerName} for the ${formData.category} award! We'll be in touch soon.`);
                
                // Reset form
                document.getElementById('nominationForm').reset();
                if (selectedCategoryCard) {
                    selectedCategoryCard.classList.remove('selected');
                    selectedCategoryCard = null;
                }
                
                // Update nomination counter
                const counter = document.getElementById('nominationCount');
                counter.textContent = parseInt(counter.textContent) + 1;
                
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Nomination';
                document.getElementById('nominationForm').classList.remove('loading');
                
                console.log('Nomination submitted successfully');
            }, 1500);
        }

        // Add event listeners when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize nomination form submission
            const nominationForm = document.getElementById('nominationForm');
            if (nominationForm) {
                nominationForm.addEventListener('submit', handleNominationSubmit);
                console.log('Nomination form event listener attached');
            }
            
            // Initialize nomination count
            const nominations = JSON.parse(localStorage.getItem('meruDairyNominations') || '[]');
            document.getElementById('nominationCount').textContent = nominations.length + 124;
            
            // Add input event listeners to hide errors when user starts typing
            document.getElementById('customerName').addEventListener('input', () => hideError('customerName'));
            document.getElementById('location').addEventListener('input', () => hideError('location'));
            document.getElementById('nominationReason').addEventListener('input', () => hideError('nominationReason'));
        });

        // Add some interactive effects
        document.querySelectorAll('.category-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                if (!this.classList.contains('selected')) {
                    this.style.transform = 'translateY(-3px)';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                if (!this.classList.contains('selected')) {
                    this.style.transform = 'translateY(0)';
                }
            });
        });
    </script>
