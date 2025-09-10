<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BER Portal Login</title>
    <link rel="stylesheet" href="public/css/login.css">
</head>
<body>
    <header>
        <!-- Top Navigation -->
        <div class="top-nav">
            <div class="social-icons">
                <a href="#" title="Instagram">📷</a>
                <a href="#" title="Twitter">🐦</a>
                <a href="#" title="Facebook">📘</a>
                <a href="#" title="YouTube">📺</a>
                <a href="#" title="LinkedIn">💼</a>
                <a href="#" title="GitHub">🐙</a>
            </div>

            <div class="top-buttons">
                <a href="#">🏠 Home</a>
                <a href="#">🔐 Log In</a>
                <a href="#">BER Training Center</a>
                <a href="#">Join BER</a>
                <a href="#" class="btn-primary">FREE New Sampling Training</a>
            </div>
        </div>

        <!-- Main Navigation -->
        <div class="main-nav">
            <img class="logo" src="public/images/ber_logo.png" alt="logo">
            
            <button class="nav-toggle" onclick="toggleMobileMenu()">☰</button>
            
            <nav>
                <ul class="nav-menu">
                    <li><a href="#">About</a></li>
                    <li>
                        <a href="#" class="dropdown">Services</a>
                        <ul class="dropdown-menu">
                            <li>
                                <a href="#" class="sub-dropdown">HERS Provider & Programs</a>
                                <ul class="sub-dropdown-menu">
                                    <li><a href="#">HERS Rating Provider</a></li>
                                    <li><a href="#">WaterSense & HERSH2O</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#" class="sub-dropdown">Professional Services</a>
                                <ul class="sub-dropdown-menu">
                                    <li><a href="#">Residential Energy Modeling</a></li>
                                    <li><a href="#">Residential HVAC Design</a></li>
                                    <li><a href="#">Commercial Energy Modeling</a></li>
                                    <li><a href="#">Commercial HVAC Design</a></li>
                                </ul>
                            </li>
                            <li><a href="#">QA Contractor</a></li>
                            <li>
                                <a href="#" class="sub-dropdown">Green Building Provider</a>
                                <ul class="sub-dropdown-menu">
                                    <li><a href="#">LEED for Homes Provider</a></li>
                                    <li><a href="#">Enterprise Green Communities TA Provider</a></li>
                                </ul>
                            </li>
                            <li><a href="#">Multifamily Review Organization (MRO)</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#" class="dropdown">Training</a>
                        <ul class="dropdown-menu">
                            <li>
                                <a href="#" class="sub-dropdown">RESNET Training & Certification</a>
                                <ul class="sub-dropdown-menu">
                                    <li><a href="#"><strong>NEW!</strong> Standard 310 Field Training</a></li>
                                    <li><a href="#">HERS Rater Training</a></li>
                                    <li><a href="#">HERS Modeler Training</a></li>
                                    <li><a href="#">HERS Rating Field Inspector Training</a></li>
                                    <li><a href="#">RESNET Professional Development Course</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#" class="sub-dropdown">ENERGY STAR Training</a>
                                <ul class="sub-dropdown-menu">
                                    <li><a href="#">ENERGY STAR Single-Family Rater Training</a></li>
                                    <li><a href="#">ENERGY STAR Multifamily Training</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#" class="sub-dropdown">Code Compliance</a>
                                <ul class="sub-dropdown-menu">
                                    <li><a href="#">State Energy Code Training</a></li>
                                    <li><a href="#">IECC/HERS Compliance Specialist Training</a></li>
                                    <li><a href="#">Energy Code Fundamentals: The 2021 IECC</a></li>
                                </ul>
                            </li>
                            <li><a href="#">Maximizing the 45L Tax Credit Training</a></li>
                            <li><a href="#"><strong>Free!</strong> New Sampling Training</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#" class="dropdown">Resources</a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Articles</a></li>
                            <li><a href="#">Join Our Mailing List</a></li>
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">The BER Podcast</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#" class="dropdown">Contact</a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Contact Us</a></li>
                            <li><a href="#">Careers</a></li>
                            <li><a href="#">Dispute Resolution</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Page Title -->
        <div class="page-title">
            <h1>BER PORTAL LOGIN</h1>
        </div>
    </header>

    <!-- Mobile Navigation Overlay -->
    <div class="mobile-nav-overlay" id="mobileNavOverlay">
        <div class="mobile-nav-header">
            <img class="logo" src="public/images/ber_logo.png" alt="logo">
            <button class="mobile-nav-close" onclick="closeMobileMenu()">✕</button>
        </div>
        
        <ul class="mobile-nav-menu">
            <li><a href="#">About</a></li>
            
            <li>
                <div class="mobile-dropdown-toggle" onclick="toggleMobileDropdown(this)">
                    <span>Services</span>
                </div>
                <div class="mobile-dropdown-content">
                    <div class="mobile-dropdown-toggle" onclick="toggleMobileDropdown(this)">
                        <span>HERS Provider & Programs</span>
                    </div>
                    <div class="mobile-dropdown-content mobile-sub-dropdown">
                        <a href="#">HERS Rating Provider</a>
                        <a href="#">WaterSense & HERSH2O</a>
                    </div>
                    
                    <div class="mobile-dropdown-toggle" onclick="toggleMobileDropdown(this)">
                        <span>Professional Services</span>
                    </div>
                    <div class="mobile-dropdown-content mobile-sub-dropdown">
                        <a href="#">Residential Energy Modeling</a>
                        <a href="#">Residential HVAC Design</a>
                        <a href="#">Commercial Energy Modeling</a>
                        <a href="#">Commercial HVAC Design</a>
                    </div>
                    
                    <a href="#">QA Contractor</a>
                    
                    <div class="mobile-dropdown-toggle" onclick="toggleMobileDropdown(this)">
                        <span>Green Building Provider</span>
                    </div>
                    <div class="mobile-dropdown-content mobile-sub-dropdown">
                        <a href="#">LEED for Homes Provider</a>
                        <a href="#">Enterprise Green Communities TA Provider</a>
                    </div>
                    
                    <a href="#">Multifamily Review Organization (MRO)</a>
                </div>
            </li>
            
            <li>
                <div class="mobile-dropdown-toggle" onclick="toggleMobileDropdown(this)">
                    <span>Training</span>
                </div>
                <div class="mobile-dropdown-content">
                    <div class="mobile-dropdown-toggle" onclick="toggleMobileDropdown(this)">
                        <span>RESNET Training & Certification</span>
                    </div>
                    <div class="mobile-dropdown-content mobile-sub-dropdown">
                        <a href="#"><strong>NEW!</strong> Standard 310 Field Training</a>
                        <a href="#">HERS Rater Training</a>
                        <a href="#">HERS Modeler Training</a>
                        <a href="#">HERS Rating Field Inspector Training</a>
                        <a href="#">RESNET Professional Development Course</a>
                    </div>
                    
                    <div class="mobile-dropdown-toggle" onclick="toggleMobileDropdown(this)">
                        <span>ENERGY STAR Training</span>
                    </div>
                    <div class="mobile-dropdown-content mobile-sub-dropdown">
                        <a href="#">ENERGY STAR Single-Family Rater Training</a>
                        <a href="#">ENERGY STAR Multifamily Training</a>
                    </div>
                    
                    <div class="mobile-dropdown-toggle" onclick="toggleMobileDropdown(this)">
                        <span>Code Compliance</span>
                    </div>
                    <div class="mobile-dropdown-content mobile-sub-dropdown">
                        <a href="#">State Energy Code Training</a>
                        <a href="#">IECC/HERS Compliance Specialist Training</a>
                        <a href="#">Energy Code Fundamentals: The 2021 IECC</a>
                    </div>
                    
                    <a href="#">Maximizing the 45L Tax Credit Training</a>
                    <a href="#"><strong>Free!</strong> New Sampling Training</a>
                </div>
            </li>
            
            <li>
                <div class="mobile-dropdown-toggle" onclick="toggleMobileDropdown(this)">
                    <span>Resources</span>
                </div>
                <div class="mobile-dropdown-content">
                    <a href="#">Articles</a>
                    <a href="#">Join Our Mailing List</a>
                    <a href="#">FAQ</a>
                    <a href="#">The BER Podcast</a>
                </div>
            </li>
            
            <li>
                <div class="mobile-dropdown-toggle" onclick="toggleMobileDropdown(this)">
                    <span>Contact</span>
                </div>
                <div class="mobile-dropdown-content">
                    <a href="#">Contact Us</a>
                    <a href="#">Careers</a>
                    <a href="#">Dispute Resolution</a>
                </div>
            </li>
        </ul>
    </div>

    <!-- Login Form -->
    <main>
        <div class="login-container">
            <div class="form-header">
                <h2>REM 2025 & Ekotrope v5.0.2</h2>
            </div>
            
            <div class="form-body">
                <div class="form-info">
                    Projects permitted after 7/1/2025 must use at least REM 2025 and Ekotrope v5.0.2. 
                    Raters may use up to Ekotrope v5.2 at their discretion. New projects which were 
                    permitted before 7/1/2025 may use REM 2023 or Ekotrope v4.2.3. Raters may submit a 
                    confirmed rating in the same software version that was used to create the projected 
                    rating if the file was shared with BER at projected phase.
                </div>

                <form class="login-form-cred" onsubmit="handleSubmit(event)">
                    <div class="form-group">
                        <label for="username">Username*</label>
                        <input type="text" id="username" name="username" placeholder="BER_user" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password*</label>
                        <input type="password" id="password" name="password" placeholder="••••••••••••" required>
                        <div class="form-hint">* Fields are case sensitive</div>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember Me</label>
                    </div>

                    <button type="submit" class="submit-btn">Submit</button>

                    <div class="signup-link">
                        Not signed up yet? <a href="#">Click here</a> to become a member.
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-search">
            <div class="search-container">
                <input type="search" placeholder="Search...">
                <button>Search</button>
            </div>
        </div>

        <div class="footer-content">
            <div class="footer-top">
                <div class="footer-brand">
                    <img class="logo" src="public/images/ber_logo.png" alt="logo">
                    <div class="contact-info">
                        <span>📞 1-800-399-9620</span>
                        <span>✉️ info@theber.com</span>
                    </div>
                    <div class="footer-social">
                        <a href="#" title="Instagram">📷</a>
                        <a href="#" title="Twitter">🐦</a>
                        <a href="#" title="Facebook">📘</a>
                        <a href="#" title="YouTube">📺</a>
                        <a href="#" title="LinkedIn">💼</a>
                        <a href="#" title="GitHub">🐙</a>
                    </div>
                </div>

                <div class="footer-columns">
                    <div class="footer-col">
                        <h4>ABOUT</h4>
                        <a href="#">About Us</a>
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms of Use</a>
                    </div>

                    <div class="footer-col">
                        <h4>SERVICES</h4>
                        <a href="#">HERS Rating Provider</a>
                        <a href="#">Training & Certification</a>
                        <a href="#">Professional Services</a>
                        <a href="#">Quality Assurance Contractor</a>
                        <a href="#">Green Building Provider</a>
                    </div>

                    <div class="footer-col">
                        <h4>RESOURCES</h4>
                        <a href="#">Articles</a>
                        <a href="#">Join Our Mailing List</a>
                        <a href="#">FAQ</a>
                    </div>

                    <div class="footer-col">
                        <h4>CONTACT</h4>
                        <a href="#">Join BER</a>
                        <a href="#">Careers</a>
                        <a href="#">Dispute Resolution</a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                © 2025 Building Efficiency Resources. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="public/js/login.js"></script>
</body>
</html>