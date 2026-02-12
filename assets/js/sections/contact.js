(function() {
    'use strict';
    
    // ==================== CONTACT FORM HANDLER ====================
    const contactForm = document.getElementById('contact-form');
    
    if (contactForm) {
      contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        // Simple validation
        let isValid = true;
        const requiredFields = ['name', 'phone', 'email', 'service', 'message'];
        
        requiredFields.forEach(field => {
          const input = document.getElementById(field);
          if (!data[field] || data[field].trim() === '') {
            isValid = false;
            input.classList.add('border-red-500', 'bg-red-50');
            
            // Remove error styling after 3 seconds
            setTimeout(() => {
              input.classList.remove('border-red-500', 'bg-red-50');
            }, 3000);
          } else {
            input.classList.remove('border-red-500', 'bg-red-50');
            input.classList.add('border-green-500');
            
            setTimeout(() => {
              input.classList.remove('border-green-500');
            }, 3000);
          }
        });
        
        if (!isValid) {
          // Show error message
          const errorToast = document.createElement('div');
          errorToast.className = 'fixed top-5 right-5 bg-red-500 text-white px-6 py-4 rounded-xl shadow-lg z-50 animate-slideUp';
          errorToast.innerHTML = `
            <div class="flex items-center gap-3">
              <i class="fas fa-exclamation-circle text-xl"></i>
              <div>
                <p class="font-semibold">Formulaire incomplet</p>
                <p class="text-sm opacity-90">Veuillez remplir tous les champs obligatoires</p>
              </div>
            </div>
          `;
          document.body.appendChild(errorToast);
          
          setTimeout(() => {
            errorToast.remove();
          }, 4000);
          
          return;
        }
        
        // Success message
        const successToast = document.createElement('div');
        successToast.className = 'fixed top-5 right-5 bg-gradient-to-r from-primary to-secondary text-white px-6 py-4 rounded-xl shadow-lg z-50 animate-slideUp';
        successToast.innerHTML = `
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
              <i class="fas fa-check text-white text-xl"></i>
            </div>
            <div>
              <p class="font-semibold">Demande envoyée !</p>
              <p class="text-sm opacity-90">Nous vous répondrons sous 2 heures</p>
            </div>
          </div>
        `;
        document.body.appendChild(successToast);
        
        // Reset form
        this.reset();
        
        // Remove toast after 5 seconds
        setTimeout(() => {
          successToast.remove();
        }, 5000);
        
        // Optional: Send to your backend
        console.log('Form submitted:', data);
      });
      
      // Remove red border on input focus
      const inputs = contactForm.querySelectorAll('input, select, textarea');
      inputs.forEach(input => {
        input.addEventListener('focus', function() {
          this.classList.remove('border-red-500', 'bg-red-50', 'border-green-500');
        });
      });
    }
    
    // ==================== ANIMATION ON SCROLL ====================
    const contactCards = document.querySelectorAll('#contact .contact-card');
    
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, { threshold: 0.2 });
      
      contactCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `all 0.6s ease-out ${index * 0.1}s`;
        observer.observe(card);
      });
    }
    
  })();
