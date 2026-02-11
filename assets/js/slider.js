/**
 * SG Fluide - Image Slider
 * WordPress optimized version
 */
(function() {
    'use strict';
    
    function initImageSlider() {
        const slider = document.getElementById("image-slider");
        const handle = document.getElementById("slider-handle");
        const afterContainer = document.getElementById("after-container");
        const percentageDisplay = document.getElementById("slider-percentage");
        
        if (!slider || !handle || !afterContainer) {
            // Retry after a short delay
            setTimeout(initImageSlider, 300);
            return;
        }
        
        let isDragging = false;
        let currentPosition = 50;
        let rafId = null;
        
        // Initial update
        updateSlider(currentPosition);
        
        function updateSlider(position) {
            currentPosition = Math.max(0, Math.min(100, position));
            const percentage = Math.round(currentPosition);
            
            afterContainer.style.clipPath = `polygon(0 0, ${currentPosition}% 0, ${currentPosition}% 100%, 0 100%)`;
            handle.style.left = `${currentPosition}%`;
            
            if (percentageDisplay) {
                percentageDisplay.textContent = `${percentage}%`;
            }
            
            handle.setAttribute("aria-valuenow", percentage);
        }
        
        function startDrag(e) {
            e.preventDefault();
            isDragging = true;
            handle.classList.add("opacity-80");
        }
        
        function stopDrag() {
            isDragging = false;
            handle.classList.remove("opacity-80");
            if (rafId) {
                cancelAnimationFrame(rafId);
                rafId = null;
            }
        }
        
        function onDrag(e) {
            if (!isDragging) return;
            if (e.type === "touchmove") e.preventDefault();
            
            if (!rafId) {
                rafId = requestAnimationFrame(() => {
                    const rect = slider.getBoundingClientRect();
                    const clientX = e.type === "touchmove" ? e.touches[0].clientX : e.clientX;
                    const position = ((clientX - rect.left) / rect.width) * 100;
                    updateSlider(position);
                    rafId = null;
                });
            }
        }
        
        function onSliderClick(e) {
            if (e.target === handle || handle.contains(e.target)) return;
            
            const rect = slider.getBoundingClientRect();
            const clientX = e.type === "touchstart" ? e.touches[0].clientX : e.clientX;
            const position = ((clientX - rect.left) / rect.width) * 100;
            updateSlider(position);
        }
        
        function onKeyDown(e) {
            const step = 5;
            let newPosition = currentPosition;
            
            switch (e.key) {
                case "ArrowLeft": newPosition = Math.max(0, currentPosition - step); break;
                case "ArrowRight": newPosition = Math.min(100, currentPosition + step); break;
                case "Home": newPosition = 0; break;
                case "End": newPosition = 100; break;
                default: return;
            }
            
            e.preventDefault();
            updateSlider(newPosition);
        }
        
        // Event listeners
        handle.addEventListener("mousedown", startDrag);
        slider.addEventListener("mousedown", onSliderClick);
        document.addEventListener("mousemove", onDrag);
        document.addEventListener("mouseup", stopDrag);
        
        handle.addEventListener("touchstart", startDrag, { passive: false });
        slider.addEventListener("touchstart", onSliderClick, { passive: false });
        document.addEventListener("touchmove", onDrag, { passive: false });
        document.addEventListener("touchend", stopDrag);
        
        handle.addEventListener("keydown", onKeyDown);
        
        // Prevent image drag
        slider.querySelectorAll("img").forEach(img => {
            img.addEventListener("dragstart", e => e.preventDefault());
        });
        
        // Handle window resize
        window.addEventListener("resize", function() {
            updateSlider(currentPosition);
        });
        
        console.log('✅ SG Fluide slider initialized');
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initImageSlider);
    } else {
        initImageSlider();
    }
})();