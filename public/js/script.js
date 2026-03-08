 // Intersection Observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        // Observe elements
        document.querySelectorAll('.profile, .content, .hobby-card, .project-card, .edu-item').forEach(el => {
            observer.observe(el);
        });

        // Smooth scroll
        document.querySelectorAll('nav a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Form handler
        document.querySelector('.contact-form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Terima kasih! Pesan Anda telah terkirim.');
            this.reset();
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(255, 255, 255, 0.98)';
            } else {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
            }
        });

        // ===== ADDITIONAL JAVASCRIPT FOR SEPARATE PAGES =====

// Fade in animation on scroll
const fadeElements = document.querySelectorAll('.fade-in');
const fadeObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

fadeElements.forEach(el => fadeObserver.observe(el));

// Animate time bars when they come into view
const timeBars = document.querySelectorAll('.time-fill');
const barObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Reset animation by removing and adding the class
            entry.target.style.animation = 'none';
            entry.target.offsetHeight; // Trigger reflow
            entry.target.style.animation = 'fillBar 1.5s ease';
        }
    });
}, { threshold: 0.5 });

timeBars.forEach(bar => barObserver.observe(bar));

// Add active class to nav links based on current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-menu a');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        
        // Untuk halaman home (/) aktifkan link About
        if (currentPath === '/' && href === '/about') {
            link.classList.add('active');
        }
        // Untuk halaman lain
        else if (href === currentPath) {
            link.classList.add('active');
        }
        // Handle case ketika href adalah '/'
        else if (href === '/' && currentPath === '/') {
            link.classList.add('active');
        }
    });
});

// Enhanced form validation for contact page
document.querySelector('.contact-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const name = this.querySelector('input[name="name"]');
    const email = this.querySelector('input[name="email"]');
    const subject = this.querySelector('input[name="subject"]');
    const message = this.querySelector('textarea[name="message"]');
    let isValid = true;
    
    // Remove existing error messages
    this.querySelectorAll('.error-message').forEach(el => el.remove());
    this.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
    
    // Validate name
    if (!name.value.trim()) {
        showError(name, 'Nama harus diisi');
        isValid = false;
    } else if (name.value.trim().length < 3) {
        showError(name, 'Nama minimal 3 karakter');
        isValid = false;
    }
    
    // Validate email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email.value.trim()) {
        showError(email, 'Email harus diisi');
        isValid = false;
    } else if (!emailRegex.test(email.value)) {
        showError(email, 'Format email tidak valid');
        isValid = false;
    }
    
    // Validate subject
    if (!subject.value.trim()) {
        showError(subject, 'Subjek harus diisi');
        isValid = false;
    }
    
    // Validate message
    if (!message.value.trim()) {
        showError(message, 'Pesan harus diisi');
        isValid = false;
    } else if (message.value.trim().length < 10) {
        showError(message, 'Pesan minimal 10 karakter');
        isValid = false;
    }
    
    if (isValid) {
        const submitBtn = this.querySelector('.send-btn');
        const originalText = submitBtn.innerHTML;
        
        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;
        
        // Simulate form submission (ganti dengan AJAX nanti)
        setTimeout(() => {
            alert('Terima kasih! Pesan Anda telah terkirim.');
            this.reset();
            
            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 1500);
    }
});

// Helper function to show error
function showError(input, message) {
    input.classList.add('error');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.color = '#EF4444';
    errorDiv.style.fontSize = '0.85rem';
    errorDiv.style.marginTop = '0.3rem';
    errorDiv.style.paddingLeft = '1rem';
    errorDiv.textContent = message;
    input.parentNode.appendChild(errorDiv);
    
    // Add error style to input
    input.style.borderColor = '#EF4444';
    
    // Remove error on input
    input.addEventListener('input', function() {
        this.classList.remove('error');
        this.style.borderColor = '';
        const error = this.parentNode.querySelector('.error-message');
        if (error) error.remove();
    }, { once: true });
}

// Smooth scroll for anchor links (if any)
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href === '#') return;
        
        const target = document.querySelector(href);
        if (target) {
            e.preventDefault();
            const navHeight = document.querySelector('nav').offsetHeight;
            const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navHeight;
            
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// Add scroll to top button (optional)
const scrollBtn = document.createElement('button');
scrollBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
scrollBtn.className = 'scroll-top';
scrollBtn.style.cssText = `
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: var(--gradient);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    box-shadow: 0 5px 15px rgba(139, 92, 246, 0.3);
    transition: all 0.3s ease;
    z-index: 999;
`;

scrollBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

document.body.appendChild(scrollBtn);

window.addEventListener('scroll', () => {
    if (window.scrollY > 500) {
        scrollBtn.style.display = 'flex';
    } else {
        scrollBtn.style.display = 'none';
    }
});

// Add CSS for error state
const style = document.createElement('style');
style.textContent = `
    .form-group input.error,
    .form-group textarea.error {
        border-color: #EF4444 !important;
    }
    
    .scroll-top:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.5);
    }
`;
document.head.appendChild(style);