<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard</title>
    <link rel="stylesheet" href="public/css/member_dashboard.css">
</head>
<body>
<div class="dashboard">

    <!-- Sidebar -->
    <aside class="dashboard-sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2 class="sidebar-title">
                <span class="sidebar-icon">📊</span>
                <span class="sidebar-text">Member Dashboard</span>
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
            <li><a href="#"><span class="nav-icon">👤</span><span class="nav-text">Profile</span></a></li>
            <li><a href="#"><span class="nav-icon">👀</span><span class="nav-text">View</span></a></li>
            <li><a href="#"><span class="nav-icon">📈</span><span class="nav-text">My Projects</span></a></li>
            <li><a href="#"><span class="nav-icon">📝</span><span class="nav-text">Notes</span></a></li>
            <li><a href="#"><span class="nav-icon">💰</span><span class="nav-text">Fee Schedule</span></a></li>
            <li><a href="#"><span class="nav-icon">📚</span><span class="nav-text">Training</span></a></li>
            <li><a href="#"><span class="nav-icon">📄</span><span class="nav-text">Resources</span></a></li>
            <li><a href="#"><span class="nav-icon">📰</span><span class="nav-text">Industry Updates</span></a></li>
            <li class="divider"></li>
            <li><a href="#"><span class="nav-icon">⚙️</span><span class="nav-text">Settings</span></a></li>
            <li><a href="#"><span class="nav-icon">💳</span><span class="nav-text">Billing</span></a></li>
        </ul>
    </aside>

    <!-- Header -->
    <header class="dashboard-header">
        <div class="header-left">
            <button class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
            <button class="dh-btn-responder">
                📩<span class="btn-text">Send us a message</span>
                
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
            <button class="dh-btn-logout">
                🚪 <span class="btn-text">Logout</span>
            </button>
            <img class="dh-logo" src="public/images/ber_logo.png" alt="logo">
        </div>
    </header>

    <!-- Main -->
    <main class="dashboard-main" id="mainContent">
        <div class="grid-container">

            <!-- Left Column -->
            <div class="left-column">

                <!-- Projects In Progress -->
                <div class="card projects-progress-card">
                    <div class="card-header">
                        <h3>Projects In Progress:</h3>
                        <div class="sort-dropdown">
                            <button id="sortButton" class="sort-by">Sort by date ▼</button>
                            <ul id="sortMenu" class="sort-menu">
                                <li class="sort-option" data-sort="date">Date</li>
                                <li class="sort-option" data-sort="name">Name</li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content">
                        <p>List project links here for projects in the following statuses:</p>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                    </div>
                </div>

                <!-- Projects Registered -->
                <div class="card projects-registered-card">
                    <div class="card-content">
                        <p>Projects Registered YTD</p>
                        <p>QA due for {current year}</p>
                        <p>QA scheduled for {current year}</p>
                        <p>QA completed for {current year}</p>
                        <button class="btn-schedule">Schedule Now</button>
                    </div>
                </div>

                <!-- Order Additional Services -->
                <div class="card order-services-card">
                    <div class="card-content">
                        <p>Order Additional Services</p>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="right-column">

                <!-- To Do -->
                <div class="card todo-card">
                    <div class="card-header">
                        <h3>To Do:</h3>
                    </div>
                    <div class="card-content">
                        <ul class="todo-list">
                            <li>NAW files to review<br><span style="font-weight: normal;">List of projects that are in NAW status</span></li>
                            <li>Recertification requirements to be met<br><span style="font-weight: normal;">List current recertification requirements not yet met</span></li>
                            <li>Expiring Equipment Calibration<br><span style="font-weight: normal;">List equipment that are due for calibration.</span></li>
                        </ul>
                    </div>
                    <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                </div>

                <!-- Training Center -->
                <div class="card training-center-card">
                    <a href="#" class="training-btn">BER Training Center</a>
                    <p class="training-subtitle">Active link to the BER Training Center</p>
                </div>

                <!-- Support Queue -->
                <div class="card support-queue-card">
                    <h4>Support Queue</h4>
                    <p>Populate with links to support tickets that have been responded to.</p>
                </div>
            </div>

        </div>
    </main>
</div>
</body>
<script>
    // Sidebar toggle functionality
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const dashboard = document.querySelector('.dashboard');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const toggleIcon = document.querySelector('.toggle-icon');

    let sidebarCollapsed = false;

    function toggleSidebar() {
        sidebarCollapsed = !sidebarCollapsed;
        
        if (sidebarCollapsed) {
            sidebar.classList.add('collapsed');
            dashboard.classList.add('sidebar-collapsed');
            toggleIcon.textContent = '→';
        } else {
            sidebar.classList.remove('collapsed');
            dashboard.classList.remove('sidebar-collapsed');
            toggleIcon.textContent = '←';
        }
    }

    function toggleMobileSidebar() {
        sidebar.classList.toggle('mobile-open');
    }

    sidebarToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        if (window.innerWidth <= 768) {
            toggleMobileSidebar();
        } else {
            toggleSidebar();
        }
    });

    mobileMenuBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleMobileSidebar();
    });

    // Close mobile sidebar when clicking outside
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 768) {
            const isClickInside = sidebar.contains(event.target) || mobileMenuBtn.contains(event.target);
            
            if (!isClickInside) {
                sidebar.classList.remove('mobile-open');
            }
        }
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('mobile-open');
            if (sidebarCollapsed) {
                sidebar.classList.add('collapsed');
                dashboard.classList.add('sidebar-collapsed');
            }
        } else {
            sidebar.classList.remove('collapsed');
            dashboard.classList.remove('sidebar-collapsed');
        }
    });

    // Submenu functionality
    document.querySelectorAll('.submenu-toggle').forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const parentLi = this.parentElement;
            const submenu = parentLi.querySelector('.submenu');
            const arrow = this.querySelector('.submenu-arrow');
            
            // Close other submenus
            document.querySelectorAll('.has-submenu').forEach(item => {
                if (item !== parentLi) {
                    item.classList.remove('submenu-open');
                    item.querySelector('.submenu-arrow').textContent = '▼';
                }
            });
            
            // Toggle current submenu
            parentLi.classList.toggle('submenu-open');
            arrow.textContent = parentLi.classList.contains('submenu-open') ? '▲' : '▼';
        });
    });

    // Sort functionality
    function setupSortDropdown(sortButtonId, sortMenuId, itemsContainerId) {
        const sortButton = document.getElementById(sortButtonId);
        const sortMenu = document.getElementById(sortMenuId);
        const itemsContainer = document.getElementById(itemsContainerId);
        
        sortButton.addEventListener('click', function(e) {
            e.stopPropagation();
            // Close other sort menus
            document.querySelectorAll('.sort-menu').forEach(menu => {
                if (menu !== sortMenu) {
                    menu.classList.remove('show');
                }
            });
            sortMenu.classList.toggle('show');
        });
        
        sortMenu.addEventListener('click', function(e) {
            e.stopPropagation();
            if (e.target.classList.contains('sort-option')) {
                const sortBy = e.target.dataset.sort;
                const sortText = e.target.textContent;
                
                // Update button text
                sortButton.innerHTML = `Sort by ${sortText.toLowerCase()} ▼`;
                
                // Sort items
                sortItems(itemsContainer, sortBy);
                
                // Close menu
                sortMenu.classList.remove('show');
            }
        });
    }

    function sortItems(container, sortBy) {
        const items = Array.from(container.querySelectorAll('.work-item'));
        
        items.sort((a, b) => {
            let aValue = a.dataset[sortBy] || '';
            let bValue = b.dataset[sortBy] || '';
            
            if (sortBy === 'date') {
                aValue = new Date(aValue);
                bValue = new Date(bValue);
                return aValue - bValue;
            } else {
                return aValue.localeCompare(bValue);
            }
        });
        
        // Clear container and re-append sorted items
        container.innerHTML = '';
        items.forEach(item => container.appendChild(item));
    }


    // Initialize sort dropdowns
    setupSortDropdown('sortButton', 'sortMenu', 'itemsContainer');

    // Close sort menus when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('.sort-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    });
</script>
</html>
