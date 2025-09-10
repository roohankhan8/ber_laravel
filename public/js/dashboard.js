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
setupSortDropdown('dailyWorkSort', 'dailyWorkSortMenu', 'dailyWorkItems');
setupSortDropdown('hersSort', 'hersSortMenu', 'hersItems');

// Close sort menus when clicking outside
document.addEventListener('click', function() {
    document.querySelectorAll('.sort-menu').forEach(menu => {
        menu.classList.remove('show');
    });
});