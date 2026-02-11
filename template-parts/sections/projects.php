<!-- PROJECTS SECTION -->
<section class="py-24 bg-white relative overflow-hidden" id="projects">
    <!-- Background decorative elements -->
    <div class="absolute inset-0 pointer-events-none">
        <div
            class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-primary/5 to-accent/5 rounded-full blur-3xl -translate-y-32 translate-x-32">
        </div>
        <div
            class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-gradient-to-tr from-secondary/5 to-primary/5 rounded-full blur-3xl translate-y-48 -translate-x-48">
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Section Header -->
        <div class="text-center mb-16">
            <span
                class="inline-block px-5 py-2 bg-gradient-to-r from-primary/10 to-accent/10 text-primary rounded-full text-sm font-semibold tracking-wide mb-5 shadow-sm">
                <i class="fas fa-star mr-2" aria-hidden="true"></i>
                NOS RÉALISATIONS
            </span>
            <h2 class="font-heading text-4xl md:text-5xl font-bold text-dark mb-5">
                Projets
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-accent">Récents</span>
            </h2>
            <div class="w-24 h-1 bg-gradient-to-r from-primary to-accent mx-auto rounded-full mb-6"></div>
            <p class="text-lg md:text-xl text-graytext max-w-3xl mx-auto leading-relaxed">
                Découvrez une sélection de nos projets les plus remarquables en plomberie, climatisation,
                piscines et fluides industriels.
            </p>
        </div>

        <!-- Filter Buttons -->
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <button
                class="filter-btn active px-6 py-3 rounded-full border border-gray-300 hover:border-primary transition-all duration-300 text-sm font-medium flex items-center gap-2"
                data-filter="all">
                <i class="fas fa-th-large"></i>
                Tous les projets
            </button>
            <button
                class="filter-btn px-6 py-3 rounded-full border border-gray-300 hover:border-primary transition-all duration-300 text-sm font-medium flex items-center gap-2"
                data-filter="plumbing">
                <i class="fas fa-faucet"></i>
                Plomberie
            </button>
            <button
                class="filter-btn px-6 py-3 rounded-full border border-gray-300 hover:border-primary transition-all duration-300 text-sm font-medium flex items-center gap-2"
                data-filter="hvac">
                <i class="fas fa-thermometer-half"></i>
                Climatisation
            </button>
            <button
                class="filter-btn px-6 py-3 rounded-full border border-gray-300 hover:border-primary transition-all duration-300 text-sm font-medium flex items-center gap-2"
                data-filter="pool">
                <i class="fas fa-swimming-pool"></i>
                Piscines
            </button>
            <button
                class="filter-btn px-6 py-3 rounded-full border border-gray-300 hover:border-primary transition-all duration-300 text-sm font-medium flex items-center gap-2"
                data-filter="industrial">
                <i class="fas fa-industry"></i>
                Industriel
            </button>
        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">

            <!-- Project 1 - Luxury Bathroom -->
            <div class="project-card group bg-white rounded-3xl shadow-card hover:shadow-magical overflow-hidden border border-gray-100"
                data-category="plumbing" data-project="luxury-bathroom">
                <div class="project-image-wrapper relative h-64 overflow-hidden">
                    <img src="https://images.pexels.com/photos/5878706/pexels-photo-5878706.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop"
                        alt="Rénovation salle de bain luxe" class="project-image w-full h-full object-cover"
                        loading="lazy">
                    <div class="project-overlay absolute inset-0 flex flex-col justify-end p-6">
                        <span
                            class="inline-flex items-center px-4 py-2 bg-primary/15 text-primary rounded-full text-xs font-semibold uppercase tracking-wide backdrop-blur-sm border border-primary/30 mb-2 w-fit">
                            <i class="fas fa-faucet mr-2"></i>
                            Plomberie
                        </span>
                        <div class="flex items-center text-white text-sm">
                            <i class="fas fa-map-marker-alt mr-2 text-white/80"></i>
                            <span>Villa Anfa, Casablanca</span>
                        </div>
                    </div>
                    <div class="absolute top-4 right-4">
                        <span
                            class="bg-white/95 backdrop-blur-sm text-dark px-4 py-2 rounded-full text-sm font-medium shadow-lg flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-primary"></i>
                            2 Semaines
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-heading text-xl font-bold text-dark group-hover:text-primary transition-colors">
                            Rénovation Salle de Bain Luxe
                        </h3>
                        <span class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-users mr-1"></i>
                            3 experts
                        </span>
                    </div>
                    <p class="text-graytext mb-4 line-clamp-2">
                        Installation complète de plomberie haut de gamme avec douche à l'italienne,
                        baignoire îlot et robinetterie design.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="text-xs text-gray-500">Terminé</span>
                        </div>
                        <button
                            class="view-project-trigger relative text-primary font-semibold text-sm flex items-center gap-2 group/btn">
                            <span>Voir le projet</span>
                            <i
                                class="fas fa-arrow-right text-xs group-hover/btn:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project 2 - Smart HVAC -->
            <div class="project-card group bg-white rounded-3xl shadow-card hover:shadow-magical overflow-hidden border border-gray-100"
                data-category="hvac" data-project="smart-hvac">
                <div class="project-image-wrapper relative h-64 overflow-hidden">
                    <img src="https://images.pexels.com/photos/8972472/pexels-photo-8972472.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop"
                        alt="Installation climatisation centrale" class="project-image w-full h-full object-cover"
                        loading="lazy">
                    <div class="project-overlay absolute inset-0 flex flex-col justify-end p-6">
                        <span
                            class="inline-flex items-center px-4 py-2 bg-secondary/15 text-secondary rounded-full text-xs font-semibold uppercase tracking-wide backdrop-blur-sm border border-secondary/30 mb-2 w-fit">
                            <i class="fas fa-thermometer-half mr-2"></i>
                            Climatisation
                        </span>
                        <div class="flex items-center text-white text-sm">
                            <i class="fas fa-map-marker-alt mr-2 text-white/80"></i>
                            <span>Tour Hassan, Rabat</span>
                        </div>
                    </div>
                    <div class="absolute top-4 right-4">
                        <span
                            class="bg-white/95 backdrop-blur-sm text-dark px-4 py-2 rounded-full text-sm font-medium shadow-lg flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-secondary"></i>
                            3 Jours
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3
                            class="font-heading text-xl font-bold text-dark group-hover:text-secondary transition-colors">
                            Système HVAC Intelligent
                        </h3>
                        <span class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-users mr-1"></i>
                            4 experts
                        </span>
                    </div>
                    <p class="text-graytext mb-4 line-clamp-2">
                        Installation de climatisation centrale avec gestion par zone et contrôle via application mobile.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="text-xs text-gray-500">Terminé</span>
                        </div>
                        <button
                            class="view-project-trigger relative text-secondary font-semibold text-sm flex items-center gap-2 group/btn">
                            <span>Voir le projet</span>
                            <i
                                class="fas fa-arrow-right text-xs group-hover/btn:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project 3 - Infinity Pool -->
            <div class="project-card group bg-white rounded-3xl shadow-card hover:shadow-magical overflow-hidden border border-gray-100"
                data-category="pool" data-project="infinity-pool">
                <div class="project-image-wrapper relative h-64 overflow-hidden">
                    <img src="https://images.pexels.com/photos/261045/pexels-photo-261045.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop"
                        alt="Piscine à débordement" class="project-image w-full h-full object-cover" loading="lazy">
                    <div class="project-overlay absolute inset-0 flex flex-col justify-end p-6">
                        <span
                            class="inline-flex items-center px-4 py-2 bg-accent/15 text-accent rounded-full text-xs font-semibold uppercase tracking-wide backdrop-blur-sm border border-accent/30 mb-2 w-fit">
                            <i class="fas fa-swimming-pool mr-2"></i>
                            Piscine
                        </span>
                        <div class="flex items-center text-white text-sm">
                            <i class="fas fa-map-marker-alt mr-2 text-white/80"></i>
                            <span>Palmeraie, Marrakech</span>
                        </div>
                    </div>
                    <div class="absolute top-4 right-4">
                        <span
                            class="bg-white/95 backdrop-blur-sm text-dark px-4 py-2 rounded-full text-sm font-medium shadow-lg flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-accent"></i>
                            4 Semaines
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-heading text-xl font-bold text-dark group-hover:text-accent transition-colors">
                            Piscine à Débordement
                        </h3>
                        <span class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-users mr-1"></i>
                            5 experts
                        </span>
                    </div>
                    <p class="text-graytext mb-4 line-clamp-2">
                        Conception et construction d'une piscine à débordement avec système de filtration automatique.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="text-xs text-gray-500">Terminé</span>
                        </div>
                        <button
                            class="view-project-trigger relative text-accent font-semibold text-sm flex items-center gap-2 group/btn">
                            <span>Voir le projet</span>
                            <i
                                class="fas fa-arrow-right text-xs group-hover/btn:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project 4 - Industrial Fluids -->
            <div class="project-card group bg-white rounded-3xl shadow-card hover:shadow-magical overflow-hidden border border-gray-100"
                data-category="industrial" data-project="industrial-fluid-system">
                <div class="project-image-wrapper relative h-64 overflow-hidden">
                    <img src="https://images.pexels.com/photos/25631280/pexels-photo-25631280/free-photo-of-machine-tools-in-an-industrial-plant.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop"
                        alt="Installation réseau fluides industriels" class="project-image w-full h-full object-cover"
                        loading="lazy">
                    <div class="project-overlay absolute inset-0 flex flex-col justify-end p-6">
                        <span
                            class="inline-flex items-center px-4 py-2 bg-gray-500/15 text-gray-600 rounded-full text-xs font-semibold uppercase tracking-wide backdrop-blur-sm border border-gray-500/30 mb-2 w-fit">
                            <i class="fas fa-industry mr-2"></i>
                            Fluides Industriels
                        </span>
                        <div class="flex items-center text-white text-sm">
                            <i class="fas fa-map-marker-alt mr-2 text-white/80"></i>
                            <span>Zone Industrielle, Tanger</span>
                        </div>
                    </div>
                    <div class="absolute top-4 right-4">
                        <span
                            class="bg-white/95 backdrop-blur-sm text-dark px-4 py-2 rounded-full text-sm font-medium shadow-lg flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-blue-600"></i>
                            8 Semaines
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3
                            class="font-heading text-xl font-bold text-dark group-hover:text-blue-600 transition-colors">
                            Réseau Fluides Industriel
                        </h3>
                        <span class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-users mr-1"></i>
                            6 experts
                        </span>
                    </div>
                    <p class="text-graytext mb-4 line-clamp-2">
                        Installation complète de circuits d'air comprimé, gaz techniques et fluides spéciaux.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="text-xs text-gray-500">Terminé</span>
                        </div>
                        <button
                            class="view-project-trigger relative text-blue-600 font-semibold text-sm flex items-center gap-2 group/btn">
                            <span>Voir le projet</span>
                            <i
                                class="fas fa-arrow-right text-xs group-hover/btn:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project 5 - Emergency Pipe -->
            <div class="project-card group bg-white rounded-3xl shadow-card hover:shadow-magical overflow-hidden border border-gray-100"
                data-category="plumbing" data-project="emergency-pipe">
                <div class="project-image-wrapper relative h-64 overflow-hidden">
                    <img src="https://images.pexels.com/photos/5824886/pexels-photo-5824886.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop"
                        alt="Dépannage urgence canalisation" class="project-image w-full h-full object-cover"
                        loading="lazy">
                    <div class="project-overlay absolute inset-0 flex flex-col justify-end p-6">
                        <span
                            class="inline-flex items-center px-4 py-2 bg-primary/15 text-primary rounded-full text-xs font-semibold uppercase tracking-wide backdrop-blur-sm border border-primary/30 mb-2 w-fit">
                            <i class="fas fa-faucet mr-2"></i>
                            Plomberie - Urgence
                        </span>
                        <div class="flex items-center text-white text-sm">
                            <i class="fas fa-map-marker-alt mr-2 text-white/80"></i>
                            <span>Résidence Fès</span>
                        </div>
                    </div>
                    <div class="absolute top-4 right-4">
                        <span
                            class="bg-white/95 backdrop-blur-sm text-dark px-4 py-2 rounded-full text-sm font-medium shadow-lg flex items-center gap-2">
                            <i class="fas fa-bolt text-yellow-500"></i>
                            4 Heures
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-heading text-xl font-bold text-dark group-hover:text-primary transition-colors">
                            Dépannage Canalisation Urgent
                        </h3>
                        <span class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-users mr-1"></i>
                            2 experts
                        </span>
                    </div>
                    <p class="text-graytext mb-4 line-clamp-2">
                        Intervention d'urgence 24h/24 pour réparation de canalisation principale éclatée.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="text-xs text-gray-500">Terminé</span>
                        </div>
                        <button
                            class="view-project-trigger relative text-primary font-semibold text-sm flex items-center gap-2 group/btn">
                            <span>Voir le projet</span>
                            <i
                                class="fas fa-arrow-right text-xs group-hover/btn:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project 6 - HVAC Maintenance -->
            <div class="project-card group bg-white rounded-3xl shadow-card hover:shadow-magical overflow-hidden border border-gray-100"
                data-category="hvac" data-project="hvac-maintenance">
                <div class="project-image-wrapper relative h-64 overflow-hidden">
                    <img src="https://images.pexels.com/photos/8972479/pexels-photo-8972479.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop"
                        alt="Maintenance système ventilation" class="project-image w-full h-full object-cover"
                        loading="lazy">
                    <div class="project-overlay absolute inset-0 flex flex-col justify-end p-6">
                        <span
                            class="inline-flex items-center px-4 py-2 bg-secondary/15 text-secondary rounded-full text-xs font-semibold uppercase tracking-wide backdrop-blur-sm border border-secondary/30 mb-2 w-fit">
                            <i class="fas fa-thermometer-half mr-2"></i>
                            Maintenance HVAC
                        </span>
                        <div class="flex items-center text-white text-sm">
                            <i class="fas fa-map-marker-alt mr-2 text-white/80"></i>
                            <span>Mall de Casablanca</span>
                        </div>
                    </div>
                    <div class="absolute top-4 right-4">
                        <span
                            class="bg-white/95 backdrop-blur-sm text-dark px-4 py-2 rounded-full text-sm font-medium shadow-lg flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-secondary"></i>
                            1 Jour
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3
                            class="font-heading text-xl font-bold text-dark group-hover:text-secondary transition-colors">
                            Maintenance Ventilation
                        </h3>
                        <span class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-users mr-1"></i>
                            3 experts
                        </span>
                    </div>
                    <p class="text-graytext mb-4 line-clamp-2">
                        Contrat de maintenance annuelle pour système de ventilation centrale.
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="text-xs text-gray-500">En cours</span>
                        </div>
                        <button
                            class="view-project-trigger relative text-secondary font-semibold text-sm flex items-center gap-2 group/btn">
                            <span>Voir le projet</span>
                            <i
                                class="fas fa-arrow-right text-xs group-hover/btn:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div
            class="mt-20 bg-gradient-to-br from-primary/5 via-accent/5 to-secondary/5 rounded-4xl p-8 md:p-12 border border-primary/10 shadow-lg">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12">
                <div class="stat-counter text-center group">
                    <div
                        class="text-4xl md:text-5xl font-bold text-primary mb-2 group-hover:scale-110 transition-transform">
                        500+
                    </div>
                    <div class="text-sm text-gray-600 font-medium uppercase tracking-wide">
                        Projets Réalisés
                    </div>
                </div>
                <div class="stat-counter text-center group">
                    <div
                        class="text-4xl md:text-5xl font-bold text-secondary mb-2 group-hover:scale-110 transition-transform">
                        98%
                    </div>
                    <div class="text-sm text-gray-600 font-medium uppercase tracking-wide">
                        Clients Satisfaits
                    </div>
                </div>
                <div class="stat-counter text-center group">
                    <div
                        class="text-4xl md:text-5xl font-bold text-accent mb-2 group-hover:scale-110 transition-transform">
                        24/7
                    </div>
                    <div class="text-sm text-gray-600 font-medium uppercase tracking-wide">
                        Service Urgence
                    </div>
                </div>
                <div class="stat-counter text-center group">
                    <div
                        class="text-4xl md:text-5xl font-bold text-dark mb-2 group-hover:scale-110 transition-transform">
                        14+
                    </div>
                    <div class="text-sm text-gray-600 font-medium uppercase tracking-wide">
                        Années d'Expertise
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center mt-16">
            <p class="text-lg text-graytext mb-6">
                Prêt à réaliser votre projet avec les meilleurs experts ?
            </p>
            <a href="#contact"
                class="inline-flex items-center bg-gradient-to-r from-primary to-secondary text-white px-8 py-4 rounded-xl font-semibold shadow-lg hover:shadow-magical transition-all duration-300 transform hover:-translate-y-1 group">
                <i class="fas fa-file-signature mr-3"></i>
                Demander un devis gratuit
                <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
            </a>
        </div>
    </div>
</section>

<!-- TAILWIND CSS MODAL - 100% Tailwind, no custom CSS -->
<div id="modalOverlay" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[9998] hidden"></div>

<div id="modalContent"
    class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[95%] max-w-[1000px] max-h-[90vh] bg-white rounded-3xl z-[9999] hidden overflow-hidden shadow-2xl"
    role="dialog" aria-modal="true" aria-labelledby="modalTitle">

    <!-- Close Button -->
    <button id="closeModal"
        class="absolute top-5 right-5 w-11 h-11 bg-white rounded-full flex items-center justify-center cursor-pointer z-[10000] shadow-lg hover:bg-gray-50 hover:rotate-90 transition-all duration-300 border-none"
        aria-label="Fermer la modale">
        <i class="fas fa-times text-dark text-xl"></i>
    </button>

    <!-- Scrollable Content -->
    <div class="overflow-y-auto max-h-[90vh] scrollbar-thin scrollbar-thumb-primary scrollbar-track-gray-100">

        <!-- Image Gallery -->
        <div class="relative h-[350px] md:h-[450px] bg-gray-900 overflow-hidden">
            <div id="modalImageGallery" class="relative w-full h-full"></div>

            <!-- Navigation Dots -->
            <div id="imageNavigation" class="absolute bottom-5 left-0 right-0 flex justify-center gap-3 z-20"></div>
        </div>

        <!-- Content Area -->
        <div class="p-6 md:p-8 lg:p-10">

            <!-- Badge and Duration -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                <div id="modalBadge"
                    class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-wide">
                </div>
                <span id="modalDuration" class="text-sm font-medium text-gray-500 flex items-center gap-2">
                    <i class="fas fa-clock"></i>
                    <span id="durationText"></span>
                </span>
            </div>

            <!-- Title -->
            <h2 id="modalTitle" class="font-heading text-2xl md:text-3xl lg:text-4xl font-bold text-dark mb-4"></h2>

            <!-- Location -->
            <p id="modalLocation" class="text-primary font-medium mb-6 flex items-center">
                <i class="fas fa-map-marker-alt mr-2"></i>
                <span id="locationText"></span>
            </p>

            <!-- Project Details Grid -->
            <div class="grid md:grid-cols-2 gap-6 mb-8">

                <!-- Left Column -->
                <div class="space-y-4">
                    <!-- Timeline Card -->
                    <div class="bg-light p-5 rounded-xl">
                        <h4 class="font-semibold text-dark mb-3 flex items-center">
                            <i class="fas fa-calendar-alt text-primary mr-2"></i>
                            Chronologie du projet
                        </h4>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-graytext">Date de début</span>
                                <span id="startDate" class="font-medium text-dark"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-graytext">Date de fin</span>
                                <span id="completionDate" class="font-medium text-dark"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-graytext">Durée totale</span>
                                <span id="projectDuration"
                                    class="font-medium text-primary bg-primary/10 px-3 py-1 rounded-full"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Team Card -->
                    <div class="bg-light p-5 rounded-xl">
                        <h4 class="font-semibold text-dark mb-3 flex items-center">
                            <i class="fas fa-users text-primary mr-2"></i>
                            Équipe & Ressources
                        </h4>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-graytext">Taille de l'équipe</span>
                                <span id="teamSize" class="font-medium text-dark"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-graytext">Spécialistes</span>
                                <span id="specialists" class="font-medium text-dark"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-4">
                    <!-- Key Features Card -->
                    <div class="bg-light p-5 rounded-xl">
                        <h4 class="font-semibold text-dark mb-3 flex items-center">
                            <i class="fas fa-check-circle text-primary mr-2"></i>
                            Caractéristiques clés
                        </h4>
                        <ul id="keyFeatures" class="space-y-2"></ul>
                    </div>

                    <!-- Services Card -->
                    <div class="bg-light p-5 rounded-xl">
                        <h4 class="font-semibold text-dark mb-3 flex items-center">
                            <i class="fas fa-tools text-primary mr-2"></i>
                            Services utilisés
                        </h4>
                        <div id="servicesUsed" class="flex flex-wrap gap-2"></div>
                    </div>
                </div>
            </div>

            <!-- Project Description -->
            <div class="mb-8">
                <h3 class="font-heading text-xl font-bold text-dark mb-4">
                    Aperçu du projet
                </h3>
                <div id="modalDescription" class="text-graytext leading-relaxed space-y-4"></div>
            </div>

            <!-- Testimonial -->
            <div class="bg-gradient-to-r from-primary/5 to-accent/5 p-6 rounded-2xl mb-8">
                <h4 class="font-heading text-lg font-bold text-dark mb-3 flex items-center">
                    <i class="fas fa-quote-left text-primary mr-2"></i>
                    Témoignage client
                </h4>
                <p id="clientTestimonial" class="text-graytext italic mb-4"></p>
                <div class="flex items-center">
                    <div
                        class="w-12 h-12 rounded-full bg-gradient-to-br from-primary to-accent flex items-center justify-center text-white font-bold mr-3">
                        <span id="clientInitials">CL</span>
                    </div>
                    <div>
                        <div id="clientName" class="font-medium text-dark"></div>
                        <div id="clientLocation" class="text-sm text-graytext"></div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                <a href="#contact"
                    class="flex-1 bg-primary text-white py-3 px-6 rounded-xl hover:bg-blue-700 transition-colors text-center font-medium flex items-center justify-center gap-2 group">
                    <i class="fas fa-magic"></i>
                    Démarrer un projet similaire
                    <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                </a>
                <button id="closeModalBtn"
                    class="flex-1 border-2 border-primary text-primary py-3 px-6 rounded-xl hover:bg-primary/5 transition-colors font-medium">
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>