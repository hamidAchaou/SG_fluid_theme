(function() {
    'use strict';
    
    // 1. Service cards hover effect enhancement
    const serviceCards = document.querySelectorAll('#services .group');
    
    serviceCards.forEach(card => {
      card.addEventListener('mouseenter', function(e) {
        // Optional: add custom behavior on hover
        const icon = this.querySelector('.service-icon');
        if (icon) {
          icon.style.transition = 'transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1)';
        }
      });
    });
    
    // 2. Intersection Observer for scroll animations (fallback for CSS animations)
    if ('IntersectionObserver' in window) {
      const animatedElements = document.querySelectorAll('#services .animate-slideUp');
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.animationPlayState = 'running';
          }
        });
      }, { threshold: 0.1 });
      
      animatedElements.forEach(el => {
        el.style.animationPlayState = 'paused';
        observer.observe(el);
      });
    }
    
    // 3. Smooth scroll for "En savoir plus" links
    const learnMoreLinks = document.querySelectorAll('#services a[href="#contact"]');
    
    learnMoreLinks.forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');
        const targetElement = document.querySelector(targetId);
        
        if (targetElement) {
          targetElement.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
    
  })();