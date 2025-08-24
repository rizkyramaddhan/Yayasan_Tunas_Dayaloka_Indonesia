import './bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';


// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    // Highlight active navigation link based on current URL
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    navLinks.forEach(link => {
        link.classList.remove('active'); // Remove all active first
        const href = link.getAttribute('href');
        if (href === currentPath || (currentPath === '/' && href === '/')) {
            link.classList.add('active');
        }
    });

    // Smooth scrolling for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                // Close mobile menu if open
                const navbarCollapse = document.querySelector('#navbarNav');
                if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                        toggle: false
                    });
                    bsCollapse.hide();
                }
                
                // Smooth scroll to target
                setTimeout(() => {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }, 300);
            }
        });
    });

    // Gallery Show More/Less functionality
    const showMoreBtn = document.getElementById('show-more-btn');
    const showLessBtn = document.getElementById('show-less-btn');
    const additionalItems = document.getElementById('additional-gallery-items');
    
    if (showMoreBtn) {
  showMoreBtn.addEventListener('click', function () {
    if (additionalItems) {
      additionalItems.classList.remove('d-none');      // tampilkan
      // optional: pastikan tetap flex & wrap (biasanya .row sudah flex)
      // additionalItems.classList.add('d-flex', 'flex-wrap');

      // animasi stagger
      const items = additionalItems.querySelectorAll('.gallery-item');
      items.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(30px)';
        setTimeout(() => {
          item.style.transition = 'all 0.6s ease';
          item.style.opacity = '1';
          item.style.transform = 'translateY(0)';
        }, index * 100);
      });

      showMoreBtn.style.display = 'none';
      showLessBtn.style.display = 'inline-block';

      setTimeout(() => {
        additionalItems.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }, 300);
    }
  });
}
    
    if (showLessBtn) {
  showLessBtn.addEventListener('click', function () {
    if (additionalItems) {
      const items = additionalItems.querySelectorAll('.gallery-item');
      items.forEach((item, index) => {
        setTimeout(() => {
          item.style.transition = 'all 0.4s ease';
          item.style.opacity = '0';
          item.style.transform = 'translateY(30px)';
        }, index * 50);
      });

      setTimeout(() => {
        additionalItems.classList.add('d-none');       // sembunyikan (kembalikan ke default flex)
        showMoreBtn.style.display = 'inline-block';
        showLessBtn.style.display = 'none';
        document.getElementById('galeri').scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 400);
    }
  });
}

    // Gallery card click to zoom image (optional enhancement)
    const galleryOverlays = document.querySelectorAll('.gallery-overlay');
    galleryOverlays.forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            e.preventDefault();
            const img = this.parentElement.querySelector('.gallery-image');
            if (img) {
                // Simple modal or lightbox could be implemented here
                console.log('Image clicked:', img.src);
                // For now, just show an alert or implement your preferred lightbox
            }
        });
    });

    // Add fade-in animation to cards when they come into view
    const cards = document.querySelectorAll('.card');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fadeIn');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });

    cards.forEach(card => {
        observer.observe(card);
    });
});