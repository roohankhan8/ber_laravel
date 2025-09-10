function toggleMobileMenu() {
    const overlay = document.getElementById('mobileNavOverlay');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeMobileMenu() {
    const overlay = document.getElementById('mobileNavOverlay');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
}

function toggleMobileDropdown(element) {
    const content = element.nextElementSibling;
    const isActive = element.classList.contains('active');
    
    // Close all dropdowns at the same level
    const siblings = element.parentElement.children;
    for (let sibling of siblings) {
        if (sibling.classList.contains('mobile-dropdown-toggle')) {
            sibling.classList.remove('active');
            if (sibling.nextElementSibling) {
                sibling.nextElementSibling.classList.remove('active');
            }
        }
    }
    
    // Toggle current dropdown
    if (!isActive && content) {
        element.classList.add('active');
        content.classList.add('active');
    }
}

function handleSubmit(event) {
    event.preventDefault();

    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    // const remember = document.getElementById('remember').checked;

    // console.log(username,password)
    
    fetch('/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            username: username,
            password: password,
            // remember: remember
        })
    })
    .then(response => {
        console.log('Response:', response);
        return response.json();
    })
    .then(data => {
        if (data.success) {
            window.location.href = "/dashboard";
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
}

function handleLogout(event) {
    event.preventDefault();

    fetch('/logout', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.redirect;
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Logout error:', error);
        alert('An error occurred during logout. Please try again.');
    });
}

// Close mobile menu when clicking outside
document.addEventListener('click', (e) => {
    const overlay = document.getElementById('mobileNavOverlay');
    if (e.target === overlay) {
        closeMobileMenu();
    }
});

// Handle escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeMobileMenu();
    }
});