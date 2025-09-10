<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
    <link rel="stylesheet" href="public/css/dashboard.css">    
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="dashboard-sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">
                    <span class="sidebar-icon">📊</span>
                    <span class="sidebar-text">Staff Dashboard</span>
                </h2>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <span class="toggle-icon">←</span>
                </button>
            </div>
            
            <div class="sidebar-search-container">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="General Search..." class="sidebar-search">
            </div>
            
            <ul class="sidebar-nav">
                <li><a href="#"><span class="nav-icon">🏠</span><span class="nav-text">Dashboard</span></a></li>
                <li><a href="#"><span class="nav-icon">➕</span><span class="nav-text">Create New</span></a></li>
                <li><a href="#"><span class="nav-icon">👤</span><span class="nav-text">Impersonate</span></a></li>
                <li><a href="#"><span class="nav-icon">📈</span><span class="nav-text">Reports</span></a></li>
                
                <!-- Service Requests with submenu -->
                <li class="has-submenu">
                    <a href="#" class="submenu-toggle">
                        <span class="nav-icon">🎫</span>
                        <span class="nav-text">Service Requests</span>
                        <span class="submenu-arrow">▼</span>
                    </a>
                    <ul class="submenu">
                        <li><a href="#"><span class="nav-text">New Requests</span></a></li>
                        <li><a href="#"><span class="nav-text">In Progress</span></a></li>
                        <li><a href="#"><span class="nav-text">Completed</span></a></li>
                        <li><a href="#"><span class="nav-text">Archived</span></a></li>
                    </ul>
                </li>
                
                <li><a href="#"><span class="nav-icon">📝</span><span class="nav-text">Notes</span></a></li>
                <li><a href="#"><span class="nav-icon">💰</span><span class="nav-text">Fee Schedule</span></a></li>
                
                <!-- Training with submenu -->
                <li class="has-submenu">
                    <a href="#" class="submenu-toggle">
                        <span class="nav-icon">🎓</span>
                        <span class="nav-text">Training</span>
                        <span class="submenu-arrow">▼</span>
                    </a>
                    <ul class="submenu">
                        <li><a href="#"><span class="nav-text">Current Courses</span></a></li>
                        <li><a href="#"><span class="nav-text">Completed</span></a></li>
                        <li><a href="#"><span class="nav-text">Certifications</span></a></li>
                        <li><a href="#"><span class="nav-text">Schedule</span></a></li>
                    </ul>
                </li>
                
                <!-- Resources with submenu -->
                <li class="has-submenu">
                    <a href="#" class="submenu-toggle">
                        <span class="nav-icon">📚</span>
                        <span class="nav-text">Resources</span>
                        <span class="submenu-arrow">▼</span>
                    </a>
                    <ul class="submenu">
                        <li><a href="#"><span class="nav-text">Documents</span></a></li>
                        <li><a href="#"><span class="nav-text">Templates</span></a></li>
                        <li><a href="#"><span class="nav-text">Guidelines</span></a></li>
                        <li><a href="#"><span class="nav-text">Downloads</span></a></li>
                    </ul>
                </li>
                
                <li><a href="#"><span class="nav-icon">📰</span><span class="nav-text">Industry Updates</span><span class="update-badge">NEW</span></a></li>
                <li class="divider"></li>
                <li><a href="#"><span class="nav-icon">📄</span><span class="nav-text">Draft Emails</span></a></li>
                <li><a href="#"><span class="nav-icon">📧</span><span class="nav-text">Email Templates</span></a></li>
            </ul>
        </aside>

        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <button class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
                <button class="dh-btn-responder">
                    🎫 <span class="btn-text">Respond to Support Ticket</span>
                    <span class="notification-badge">5</span>
                </button>
            </div>
            
            <div class="header-right">
                <div class="user-info">
                    <div class="user-details">
                        <span class="user-name">User Name</span>
                        <span class="user-type">User Type</span>
                    </div>
                    <div class="user-avatar">👤</div>
                </div>
                <button onclick="handleLogout(event)" class="dh-btn-logout">
                    🚪 <span class="btn-text">Logout</span>
                </button>

                <!-- <div class="logo-container">
                    
                </div> -->
                <img class="dh-logo" src="public/images/ber_logo.png" alt="logo">
            </div>
        </header>

        <!-- Main -->
        <main class="dashboard-main" id="mainContent">
            <!-- <div class="welcome-section">
                <h1>Welcome to Your Dashboard</h1>
                <p>Manage your tasks and access important information efficiently</p>
            </div> -->

            <div class="grid-container">
                <!-- Left Column -->
                <div class="left-column">
                    <div class="card daily-work-card">
                        <div class="card-header">
                            <h3>📋 Daily Work</h3>
                            <div class="sort-dropdown">
                                <button class="sort-by" id="dailyWorkSort">Sort by date ▼</button>
                                <div class="sort-menu" id="dailyWorkSortMenu">
                                    <div class="sort-option" data-sort="date">Due Date</div>
                                    <div class="sort-option" data-sort="company">Company Name</div>
                                    <div class="sort-option" data-sort="lastname">Last Name</div>
                                    <div class="sort-option" data-sort="type">Request Type</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-content">
                            <p>Sort by due date, company name, last name, request type</p>
                            <p>Hyperlink to company, project number and last name</p>
                            <!-- <div class="feature-list">
                                <div class="feature-item">
                                    <span class="feature-icon">🗓️</span>
                                    <span>Sort by due date, company name, last name, request type</span>
                                </div>
                                <div class="feature-item">
                                    <span class="feature-icon">🔗</span>
                                    <span>Hyperlink to company, project number and last name</span>
                                </div>
                            </div>
                            <div class="work-items" id="dailyWorkItems">
                                <div class="work-item" data-date="2024-01-15" data-company="ABC Corp" data-lastname="Smith" data-type="Assessment">
                                    <div class="work-item-header">
                                        <span class="priority high">HIGH PRIORITY</span>
                                        <span class="due-date">Due: Today</span>
                                    </div>
                                    <h4>Energy Assessment - Smith Project</h4>
                                    <p>Company: <a href="#">ABC Corp</a> | Project: <a href="#">#12345</a> | Contact: <a href="#">John Smith</a></p>
                                </div>
                                <div class="work-item" data-date="2024-01-16" data-company="XYZ Inc" data-lastname="Johnson" data-type="Inspection">
                                    <div class="work-item-header">
                                        <span class="priority medium">MEDIUM PRIORITY</span>
                                        <span class="due-date">Due: Tomorrow</span>
                                    </div>
                                    <h4>Home Inspection - Johnson Project</h4>
                                    <p>Company: <a href="#">XYZ Inc</a> | Project: <a href="#">#12346</a> | Contact: <a href="#">Sarah Johnson</a></p>
                                </div>
                            </div> -->
                        </div>
                    </div>

                    <div class="card hers-card">
                        <div class="card-header">
                            <h3>⚡ HERSPro Service Requests</h3>
                            <div class="sort-dropdown">
                                <button class="sort-by" id="hersSort">Sort by date ▼</button>
                                <div class="sort-menu" id="hersSortMenu">
                                    <div class="sort-option" data-sort="date">Due Date</div>
                                    <div class="sort-option" data-sort="company">Company Name</div>
                                    <div class="sort-option" data-sort="lastname">Last Name</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-content">
                            <p>Sort by due date, company name, last name</p>
                            <p>Project list with hyperlink to project/rating#</p>
                            <!-- <div class="feature-list">
                                <div class="feature-item">
                                    <span class="feature-icon">🗓️</span>
                                    <span>Sort by due date, company name, last name</span>
                                </div>
                                <div class="feature-item">
                                    <span class="feature-icon">🔗</span>
                                    <span>Project list with hyperlink to project/rating#</span>
                                </div>
                            </div>
                            <div class="work-items" id="hersItems">
                                <div class="work-item" data-date="2024-01-14" data-company="Green Energy Co" data-lastname="Williams">
                                    <div class="work-item-header">
                                        <span class="priority high">HIGH PRIORITY</span>
                                        <span class="due-date">Due: Yesterday</span>
                                    </div>
                                    <h4>HERS Rating - Williams Project</h4>
                                    <p>Company: <a href="#">Green Energy Co</a> | Rating: <a href="#">#R789</a> | Contact: <a href="#">Mike Williams</a></p>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="right-column">
                    <div class="card todo-card">
                        <div class="card-header">
                            <h3>✅ To Do (API to Bamboo)</h3>
                        </div>
                        <div class="card-content">
                            <div class="todo-item">
                                <div class="todo-header">
                                    <span class="todo-icon">🎓</span>
                                    <span class="todo-text">Training</span>
                                </div>
                                <p>List training</p>
                                <!-- <div class="progress-bar">
                                    <div class="progress-fill" style="width: 60%"></div>
                                </div> -->
                            </div>
                            <div class="todo-item">
                                <div class="todo-header">
                                    <span class="todo-icon">🎯</span>
                                    <span class="todo-text">Goals</span>
                                </div>
                                <p>List current goals</p>
                                <!-- <div class="progress-bar">
                                    <div class="progress-fill" style="width: 40%"></div>
                                </div> -->
                            </div>
                            <div class="todo-item">
                                <div class="todo-header">
                                    <span class="todo-icon">📋</span>
                                    <span class="todo-text">Assessments</span>
                                </div>
                                <p>Assigned for feedback requested</p>
                                <!-- <div class="progress-bar">
                                    <div class="progress-fill" style="width: 80%"></div>
                                </div> -->
                            </div>
                        </div>
                    </div>

                    <div class="card links-card">
                        <div class="card-header">
                            <h3>🔗 Can this be linked to Outlook?</h3>
                        </div>
                        <div class="card-content">
                            <p class="outlook-subtitle">For calendar and email</p>
                            <div class="common-links">
                                <h4>Common links</h4>
                                <div class="links-list">
                                    <a href="#" class="link-item">RESNET Registry</a>
                                    <a href="#" class="link-item">RESNET Standards</a>
                                    <a href="#" class="link-item">RightSignature</a>
                                    <a href="#" class="link-item">Ekotrope</a>
                                    <a href="#" class="link-item">REM/Rate</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="public/js/dashboard.js"></script>
</body>
</html>
