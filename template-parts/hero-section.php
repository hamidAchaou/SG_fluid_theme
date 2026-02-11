<?php
/**
 * Hero Section – SG Fluide
 */
?>

<section class="pt-24 md:pt-32 pb-20 md:pb-32 text-white relative overflow-hidden"
    style="background: linear-gradient(135deg, #0056b3, #28a745); clip-path: polygon(0 0, 100% 0, 100% 80%, 0 100%);">
    <!-- Decorative background -->
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <div class="w-full h-full"
            style="background: radial-gradient(circle at 30% 70%, rgba(255,255,255,0.3) 0%, transparent 60%);"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-8 lg:gap-12 items-center">

            <!-- Left Column - Text Content -->
            <div class="animate-slideUp">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full mb-6">
                    <i class="fas fa-certificate text-yellow-300 animate-pulse"></i>
                    <span class="text-sm font-medium">Expert depuis 2010</span>
                </div>
                <h1 class="font-heading text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6">
                    SG Fluide
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-white">Expert</span>
                    <br class="hidden sm:block" />
                    en Plomberie & Climatisation
                </h1>
                <p class="text-lg md:text-xl opacity-90 mb-8 max-w-xl leading-relaxed">
                    Votre partenaire de confiance pour tous vos projets de plomberie, climatisation, piscines et fluides
                    industriels au Maroc.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#contact"
                        class="group bg-white text-primary px-8 py-4 rounded-lg font-semibold hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-xl text-center flex items-center justify-center gap-3">
                        <span>Demander un Devis Gratuit</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="tel:+212612345678"
                        class="group border-2 border-white/50 text-white px-8 py-4 rounded-lg font-semibold hover:bg-white/10 transition-all duration-300 text-center flex items-center justify-center gap-3">
                        <i class="fas fa-phone"></i>
                        <span>Appelez-nous</span>
                    </a>
                </div>

                <!-- Trust indicators -->
                <div class="mt-10 flex flex-wrap items-center gap-6 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center">
                            <i class="fas fa-check text-green-400 text-xs"></i>
                        </div>
                        <span>500+ Projets Réalisés</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center">
                            <i class="fas fa-star text-yellow-400 text-xs"></i>
                        </div>
                        <span>98% Satisfaction Client</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-orange-500/20 flex items-center justify-center">
                            <i class="fas fa-bolt text-orange-400 text-xs"></i>
                        </div>
                        <span>Intervention 24/7</span>
                    </div>
                </div>
            </div>


            <!-- RIGHT CONTENT (Before/After Slider) -->
            <div class="relative animate-slideUp delay-300">
                <div class="relative rounded-2xl shadow-2xl overflow-hidden border-8 border-white/20 backdrop-blur-sm"
                    style="background: rgba(26, 54, 93, 0.5);">
                    <div class="relative w-full aspect-[4/3] md:aspect-[5/4] overflow-hidden cursor-col-resize"
                        id="image-slider">

                        <!-- Before Image -->
                        <img src="https://images.pexels.com/photos/5878707/pexels-photo-5878707.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop"
                            alt="Avant rénovation - système vétuste"
                            class="absolute inset-0 w-full h-full object-cover select-none" loading="lazy" width="800"
                            height="600" decoding="async" draggable="false">

                        <!-- After Image Container -->
                        <div class="absolute inset-0 overflow-hidden" id="after-container"
                            style="clip-path: polygon(0 0, 50% 0, 50% 100%, 0 100%);">
                            <img src="https://images.pexels.com/photos/19227243/pexels-photo-19227243/free-photo-of-luxury-bathroom-with-a-shower.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop"
                                alt="Après rénovation - installation moderne"
                                class="w-full h-full object-cover select-none" loading="lazy" width="800" height="600"
                                decoding="async" draggable="false" id="after-image">
                        </div>

                        <!-- Slider Handle -->
                        <div class="slider-handle absolute top-0 bottom-0 left-1/2 transform -translate-x-1/2 w-2 cursor-col-resize group"
                            id="slider-handle" role="slider" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50"
                            aria-label="Comparaison avant/après" tabindex="0">
                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                <div class="w-14 h-14 rounded-full flex items-center justify-center shadow-2xl group-hover:shadow-3xl transition-all duration-300 group-hover:scale-110"
                                    style="background: linear-gradient(135deg, #ffffff, #e5e7eb);">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center"
                                        style="background: linear-gradient(135deg, #0056b3, #ff6b35);">
                                        <i class="fa-solid fa-arrows-left-right text-white text-lg"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute inset-y-0 left-1/2 transform -translate-x-1/2 w-0.5"
                                style="background: linear-gradient(to bottom, #ffffff, rgba(255,255,255,0.8), #ffffff);">
                            </div>
                        </div>

                        <!-- Labels -->
                        <div class="label label-before absolute top-4 left-4 text-white px-4 py-2.5 rounded-xl text-sm font-semibold backdrop-blur-md border border-white/10 shadow-lg transition-all duration-300 hover:scale-105"
                            style="background: linear-gradient(to right, rgba(0,0,0,0.8), rgba(0,0,0,0.6));">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-red-500/20 flex items-center justify-center">
                                    <i class="fa-solid fa-history text-red-300 text-xs"></i>
                                </div>
                                <span>AVANT</span>
                            </div>
                        </div>
                        <div class="label label-after absolute top-4 right-4 text-white px-4 py-2.5 rounded-xl text-sm font-semibold backdrop-blur-md border border-white/10 shadow-lg transition-all duration-300 hover:scale-105"
                            style="background: linear-gradient(to right, rgba(22,163,74,0.9), rgba(21,128,61,0.8));">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center">
                                    <i class="fa-solid fa-sparkles text-yellow-300 text-xs"></i>
                                </div>
                                <span>APRÈS</span>
                            </div>
                        </div>

                        <!-- Instruction Hint -->
                        <div
                            class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-black/60 backdrop-blur-sm text-white/90 px-4 py-2 rounded-full text-xs font-medium animate-pulse pointer-events-none">
                            <i class="fa-solid fa-arrows-left-right mr-2"></i>
                            Glissez pour comparer
                        </div>

                        <!-- Percentage Indicator -->
                        <div
                            class="absolute bottom-4 right-4 bg-black/60 backdrop-blur-sm text-white/90 px-3 py-1.5 rounded-full text-xs font-medium">
                            <span id="slider-percentage">50%</span>
                        </div>
                    </div>
                </div>

                <!-- Floating Stats Card -->
                <div
                    class="absolute -bottom-6 -right-6 bg-white p-5 rounded-2xl shadow-2xl border border-gray-100 hidden lg:block animate-float">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                            style="background: linear-gradient(135deg, #0056b3, #ff6b35);">
                            <i class="fa-solid fa-calendar-alt text-white text-lg"></i>
                        </div>
                        <div class="text-left">
                            <p class="font-bold text-lg" style="color: #1a365d;">+14 ans</p>
                            <p class="text-sm" style="color: #4a5568;">d'expérience</p>
                        </div>
                    </div>
                </div>

                <!-- Image Credits -->
                <div class="text-center mt-4 text-white/60 text-sm">
                    <p>Réalisation SG Fluide - Projet Casablanca</p>
                </div>
            </div>

        </div>
    </div>
</section>


<script>
// ==================== WORDPRESS OPTIMIZED BEFORE/AFTER SLIDER ====================
(function() {
    'use strict';

    // Wait for WordPress to finish loading
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSlider);
    } else {
        initSlider();
    }

    // Also try after a short delay for lazy-loaded content
    setTimeout(initSlider, 500);

    function initSlider() {
        const slider = document.getElementById("image-slider");
        const handle = document.getElementById("slider-handle");
        const afterContainer = document.getElementById("after-container");
        const percentageDisplay = document.getElementById("slider-percentage");

        // Exit if elements don't exist
        if (!slider || !handle || !afterContainer) {
            console.log('Slider elements not found yet, will retry...');
            setTimeout(initSlider, 500);
            return;
        }

        let isDragging = false;
        let currentPosition = 50;
        let rafId = null;

        // Initial update
        updateSlider(currentPosition);

        // Event listeners
        handle.addEventListener("mousedown", startDrag);
        slider.addEventListener("mousedown", onSliderClick);
        document.addEventListener("mousemove", onDrag);
        document.addEventListener("mouseup", stopDrag);

        handle.addEventListener("touchstart", startDrag, {
            passive: false
        });
        slider.addEventListener("touchstart", onSliderClick, {
            passive: false
        });
        document.addEventListener("touchmove", onDrag, {
            passive: false
        });
        document.addEventListener("touchend", stopDrag);

        handle.addEventListener("keydown", onKeyDown);

        // Prevent image drag
        slider.querySelectorAll("img").forEach(img => {
            img.addEventListener("dragstart", e => e.preventDefault());
        });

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
                    updateFromEvent(e);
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
                case "ArrowLeft":
                    newPosition = Math.max(0, currentPosition - step);
                    break;
                case "ArrowRight":
                    newPosition = Math.min(100, currentPosition + step);
                    break;
                case "Home":
                    newPosition = 0;
                    break;
                case "End":
                    newPosition = 100;
                    break;
                default:
                    return;
            }

            e.preventDefault();
            updateSlider(newPosition);
        }

        function updateFromEvent(e) {
            const rect = slider.getBoundingClientRect();
            const clientX = e.type === "touchmove" ? e.touches[0].clientX : e.clientX;
            const position = ((clientX - rect.left) / rect.width) * 100;

            updateSlider(position);
        }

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

        // Handle window resize
        window.addEventListener('resize', function() {
            updateSlider(currentPosition);
        });

        console.log('✅ SG Fluide slider initialized successfully');
    }
})();
</script>