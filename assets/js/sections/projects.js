(function() {
    'use strict';
    
    // ==================== PROJECTS FILTERING ====================
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');

    function filterProjects(filterValue) {
      projectCards.forEach((card) => {
        const category = card.getAttribute('data-category');
        const shouldShow = filterValue === 'all' || category === filterValue;
        
        if (shouldShow) {
          card.style.display = 'block';
          setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
          }, 10);
        } else {
          card.style.opacity = '0';
          card.style.transform = 'translateY(20px)';
          setTimeout(() => {
            card.style.display = 'none';
          }, 300);
        }
      });
    }

    filterButtons.forEach((button) => {
      button.addEventListener('click', function() {
        filterButtons.forEach((btn) => btn.classList.remove('active'));
        this.classList.add('active');
        filterProjects(this.getAttribute('data-filter'));
      });
    });

    // ==================== PROJECT MODAL - TAILWIND CSS ====================
    const modalOverlay = document.getElementById('modalOverlay');
    const modalContent = document.getElementById('modalContent');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const closeModalIcon = document.getElementById('closeModal');
    let currentImageIndex = 0;

    // Projects data
    const projectsData = {
      'luxury-bathroom': {
        title: 'Rénovation Salle de Bain Luxe',
        category: 'plumbing',
        location: 'Villa Anfa, Casablanca',
        duration: '2 Semaines',
        startDate: '15 Mars 2024',
        completionDate: '30 Mars 2024',
        teamSize: '3 experts',
        specialists: 'Plombier expert, Carreleur, Électricien',
        images: [
          'https://images.pexels.com/photos/5878706/pexels-photo-5878706.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop',
          'https://images.pexels.com/photos/5824536/pexels-photo-5824536.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop',
          'https://images.pexels.com/photos/5824529/pexels-photo-5824529.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop'
        ],
        description: [
          'Ce projet de luxe impliquait la transformation complète d\'une salle de bain traditionnelle en un espace spa moderne. Le client souhaitait un espace alliant fonctionnalité et élégance.',
          'Nous avons commencé par retirer tous les équipements existants et reconfiguré l\'agencement pour maximiser l\'espace. Notre équipe a installé un carrelage en marbre sur mesure, un système de douche à effet pluie avec jets hydromassants, des toilettes intelligentes et un plancher chauffant.',
          'Une attention particulière a été portée à l\'étanchéité et aux systèmes de ventilation pour garantir une durabilité optimale. Le résultat final dépasse les attentes du client.'
        ],
        keyFeatures: [
          'Carrelage en marbre sur mesure',
          'Douche à effet pluie avec jets',
          'Toilettes intelligentes',
          'Plancher chauffant',
          'Meuble vasque sur mesure',
          'Miroir LED anti-buée'
        ],
        servicesUsed: ['Plomberie', 'Électricité', 'Carrelage', 'Menuiserie'],
        clientTestimonial: 'SG Fluide a transformé notre salle de bain vieillotte en un véritable spa de luxe. Leur attention aux détails et leur professionnalisme étaient exceptionnels. Je recommande vivement !',
        clientName: 'Ahmed Alami',
        clientLocation: 'Casablanca',
        clientInitials: 'AA'
      },
      'smart-hvac': {
        title: 'Système HVAC Intelligent',
        category: 'hvac',
        location: 'Tour Hassan, Rabat',
        duration: '3 Jours',
        startDate: '10 Février 2024',
        completionDate: '13 Février 2024',
        teamSize: '4 techniciens',
        specialists: 'Ingénieurs HVAC, Experts domotique',
        images: [
          'https://images.pexels.com/photos/8972472/pexels-photo-8972472.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop',
          'https://images.pexels.com/photos/8972473/pexels-photo-8972473.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop',
          'https://images.pexels.com/photos/8972474/pexels-photo-8972474.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop'
        ],
        description: [
          'Ce projet commercial nécessitait l\'installation d\'un système HVAC intelligent complet pour un immeuble de bureaux moderne. L\'objectif était de créer une solution économe en énergie avec contrôle individuel des zones.',
          'Nous avons installé un système de climatisation central à haute efficacité avec filtration avancée. Le système a été intégré avec des thermostats intelligents dans chaque bureau, permettant aux employés de contrôler leur environnement via application mobile.',
          'Les gaines ont été optimisées pour une efficacité maximale, avec des fonctionnalités d\'économie d\'énergie réduisant les coûts opérationnels de 30%.'
        ],
        keyFeatures: [
          'Contrôle par zone',
          'Application mobile',
          'Mode économie d\'énergie',
          'Filtration avancée',
          'Technologie silencieuse',
          'Diagnostic à distance'
        ],
        servicesUsed: ['Installation HVAC', 'Gaines', 'Domotique', 'Audit énergétique'],
        clientTestimonial: 'Le nouveau système HVAC a transformé le confort de nos bureaux tout en réduisant significativement nos factures d\'énergie. L\'équipe a été efficace et professionnelle.',
        clientName: 'Fatima Zahra',
        clientLocation: 'Rabat',
        clientInitials: 'FZ'
      },
      'infinity-pool': {
        title: 'Piscine à Débordement',
        category: 'pool',
        location: 'Palmeraie, Marrakech',
        duration: '4 Semaines',
        startDate: '5 Janvier 2024',
        completionDate: '2 Février 2024',
        teamSize: '5 spécialistes',
        specialists: 'Ingénieurs piscine, Paysagistes, Électriciens',
        images: [
          'https://images.pexels.com/photos/261045/pexels-photo-261045.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop',
          'https://images.pexels.com/photos/261046/pexels-photo-261046.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop',
          'https://images.pexels.com/photos/261047/pexels-photo-261047.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop'
        ],
        description: [
          'Ce projet de complexe hôtelier de luxe nécessitait la construction d\'une piscine à débordement avec vue panoramique sur l\'Atlas. Le design devait s\'intégrer parfaitement au paysage naturel.',
          'Nous avons excavé le site et construit une structure en béton armé avec bord débordant créant l\'illusion d\'eau à perte de vue. La piscine dispose d\'un éclairage LED multicolore, d\'un système de nettoyage automatique et d\'un chauffage intégré.',
          'L\'aménagement paysager autour de la piscine a été soigneusement conçu avec des plantes locales et des éléments en pierre. Le résultat est une oasis à couper le souffle.'
        ],
        keyFeatures: [
          'Bord à débordement',
          'Éclairage LED chromatique',
          'Nettoyage automatique',
          'Chauffage intégré',
          'Plage en pierre antidérapante',
          'Banquettes immergées'
        ],
        servicesUsed: ['Construction piscine', 'Paysagisme', 'Éclairage', 'Automatisme'],
        clientTestimonial: 'La piscine à débordement dépasse toutes nos attentes. Nos clients sont émerveillés par le design et la qualité de réalisation. SG Fluide a livré la perfection.',
        clientName: 'Karim Benjelloun',
        clientLocation: 'Marrakech',
        clientInitials: 'KB'
      },
      'industrial-fluid-system': {
        title: 'Réseau Fluides Industriel',
        category: 'industrial',
        location: 'Zone Industrielle, Tanger',
        duration: '8 Semaines',
        startDate: '2 Avril 2024',
        completionDate: '28 Mai 2024',
        teamSize: '6 spécialistes',
        specialists: 'Ingénieurs fluides, Automaticiens, Soudeurs',
        images: [
          'https://images.pexels.com/photos/25631280/pexels-photo-25631280/free-photo-of-machine-tools-in-an-industrial-plant.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop'
        ],
        description: [
          'Installation complète d\'un réseau de fluides industriels pour une usine de production automobile. Le projet comprenait l\'air comprimé, les gaz techniques et les circuits hydrauliques.',
          'Notre équipe a conçu et installé un système centralisé avec stations de détente, sécheurs d\'air, filtres et réseau de distribution en acier inoxydable.',
          'Le système répond aux normes les plus strictes de sécurité et d\'efficacité énergétique.'
        ],
        keyFeatures: [
          'Air comprimé haute pression',
          'Gaz techniques',
          'Circuits hydrauliques',
          'Supervision centralisée',
          'Détection de fuites',
          'Maintenance prédictive'
        ],
        servicesUsed: ['Air comprimé', 'Gaz', 'Hydraulique', 'Automatisme'],
        clientTestimonial: 'Une réalisation technique remarquable. Le réseau de fluides est parfaitement dimensionné et extrêmement fiable.',
        clientName: 'Mohammed El Fassi',
        clientLocation: 'Tanger',
        clientInitials: 'MF'
      },
      'emergency-pipe': {
        title: 'Dépannage Canalisation Urgent',
        category: 'plumbing',
        location: 'Résidence Fès',
        duration: '4 Heures',
        startDate: '20 Mars 2024',
        completionDate: '20 Mars 2024',
        teamSize: '2 spécialistes',
        specialists: 'Plombier urgence, Assistant',
        images: [
          'https://images.pexels.com/photos/5824886/pexels-photo-5824886.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop'
        ],
        description: [
          'Intervention d\'urgence 24h/24 suite à l\'éclatement d\'une canalisation principale dans un immeuble résidentiel.',
          'Notre équipe est intervenue en moins de 30 minutes pour stopper la fuite, évacuer l\'eau et remplacer la section endommagée.',
          'Les dégâts ont été limités grâce à notre réactivité et notre expertise.'
        ],
        keyFeatures: [
          'Intervention immédiate',
          'Prévention dégâts des eaux',
          'Remplacement canalisation',
          'Pompage eau'
        ],
        servicesUsed: ['Plomberie urgence', 'Pompage'],
        clientTestimonial: 'Ils nous ont sauvés d\'une catastrophe ! Intervention ultra-rapide et travail de qualité.',
        clientName: 'Mohammed Tazi',
        clientLocation: 'Fès',
        clientInitials: 'MT'
      },
      'hvac-maintenance': {
        title: 'Maintenance Ventilation Centre Commercial',
        category: 'hvac',
        location: 'Mall de Casablanca',
        duration: '1 Jour',
        startDate: '15 Janvier 2024',
        completionDate: '16 Janvier 2024',
        teamSize: '3 techniciens',
        specialists: 'Techniciens HVAC',
        images: [
          'https://images.pexels.com/photos/8972479/pexels-photo-8972479.jpeg?auto=compress&cs=tinysrgb&w=800&h=600&fit=crop'
        ],
        description: [
          'Contrat de maintenance annuelle pour le système de ventilation centrale d\'un centre commercial.',
          'Nettoyage complet des gaines, remplacement des filtres, contrôle des moteurs et optimisation des débits d\'air.',
          'Amélioration significative de la qualité d\'air intérieur et réduction de la consommation énergétique.'
        ],
        keyFeatures: [
          'Nettoyage gaines',
          'Remplacement filtres',
          'Optimisation débits',
          'Contrôle moteurs'
        ],
        servicesUsed: ['Maintenance HVAC', 'Nettoyage gaines'],
        clientTestimonial: 'Service professionnel et minutieux. La qualité de l\'air s\'est nettement améliorée.',
        clientName: 'Leila Mansouri',
        clientLocation: 'Casablanca',
        clientInitials: 'LM'
      }
    };

    // Open modal function
    window.openProjectModal = function(projectId) {
      const project = projectsData[projectId];
      if (!project) return;

      // Set basic info
      document.getElementById('modalTitle').textContent = project.title;
      document.getElementById('locationText').textContent = project.location;
      document.getElementById('durationText').textContent = project.duration;
      document.getElementById('startDate').textContent = project.startDate;
      document.getElementById('completionDate').textContent = project.completionDate;
      document.getElementById('projectDuration').textContent = project.duration;
      document.getElementById('teamSize').textContent = project.teamSize;
      document.getElementById('specialists').textContent = project.specialists;

      // Set badge
      const badge = document.getElementById('modalBadge');
      const iconMap = {
        plumbing: 'faucet',
        hvac: 'thermometer-half',
        pool: 'swimming-pool',
        industrial: 'industry'
      };
      
      const categoryNames = {
        plumbing: 'Plomberie',
        hvac: 'Climatisation',
        pool: 'Piscine',
        industrial: 'Industriel'
      };
      
      const colorClasses = {
        plumbing: 'bg-primary/15 text-primary border-primary/30',
        hvac: 'bg-secondary/15 text-secondary border-secondary/30',
        pool: 'bg-accent/15 text-accent border-accent/30',
        industrial: 'bg-gray-500/15 text-gray-600 border-gray-500/30'
      };
      
      badge.className = `inline-flex items-center px-4 py-2 ${colorClasses[project.category]} rounded-full text-xs font-semibold uppercase tracking-wide backdrop-blur-sm border`;
      badge.innerHTML = `<i class="fas fa-${iconMap[project.category]} mr-2"></i> ${categoryNames[project.category]}`;

      // Set description
      const descriptionContainer = document.getElementById('modalDescription');
      descriptionContainer.innerHTML = '';
      project.description.forEach(paragraph => {
        const p = document.createElement('p');
        p.textContent = paragraph;
        descriptionContainer.appendChild(p);
      });

      // Set key features
      const featuresList = document.getElementById('keyFeatures');
      featuresList.innerHTML = '';
      project.keyFeatures.forEach(feature => {
        const li = document.createElement('li');
        li.className = 'flex items-start gap-2 text-sm';
        li.innerHTML = `<i class="fas fa-check-circle text-green-500 mt-1 flex-shrink-0"></i><span>${feature}</span>`;
        featuresList.appendChild(li);
      });

      // Set services used
      const servicesContainer = document.getElementById('servicesUsed');
      servicesContainer.innerHTML = '';
      project.servicesUsed.forEach(service => {
        const span = document.createElement('span');
        span.className = 'px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-medium';
        span.textContent = service;
        servicesContainer.appendChild(span);
      });

      // Set testimonial
      document.getElementById('clientTestimonial').textContent = project.clientTestimonial;
      document.getElementById('clientName').textContent = project.clientName;
      document.getElementById('clientLocation').textContent = project.clientLocation;
      document.getElementById('clientInitials').textContent = project.clientInitials || 
        project.clientName.split(' ').map(n => n[0]).join('');

      // Set gallery
      const galleryContainer = document.getElementById('modalImageGallery');
      const navigationContainer = document.getElementById('imageNavigation');
      galleryContainer.innerHTML = '';
      navigationContainer.innerHTML = '';

      project.images.forEach((image, index) => {
        const img = document.createElement('img');
        img.src = image;
        img.alt = `${project.title} - Image ${index + 1}`;
        img.className = 'w-full h-full object-cover absolute inset-0 transition-opacity duration-300';
        img.style.opacity = index === 0 ? '1' : '0';
        img.loading = 'lazy';
        galleryContainer.appendChild(img);

        const dot = document.createElement('button');
        dot.className = `w-3 h-3 rounded-full ${index === 0 ? 'bg-white scale-125 border-2 border-primary' : 'bg-white/50'} transition-all duration-300 hover:bg-white hover:scale-110`;
        dot.dataset.index = index;
        dot.setAttribute('aria-label', `Voir l'image ${index + 1}`);
        dot.onclick = function(e) {
          e.stopPropagation();
          switchImage(index);
        };
        navigationContainer.appendChild(dot);
      });

      // Show modal
      modalOverlay.style.display = 'block';
      modalContent.style.display = 'block';
      document.body.classList.add('overflow-hidden');
      currentImageIndex = 0;
    };

    // Switch image function
    window.switchImage = function(index) {
      const images = document.querySelectorAll('#modalImageGallery img');
      const dots = document.querySelectorAll('#imageNavigation button');

      if (images[currentImageIndex]) images[currentImageIndex].style.opacity = '0';
      if (dots[currentImageIndex]) {
        dots[currentImageIndex].className = 'w-3 h-3 rounded-full bg-white/50 transition-all duration-300';
      }

      currentImageIndex = index;
      if (images[currentImageIndex]) images[currentImageIndex].style.opacity = '1';
      if (dots[currentImageIndex]) {
        dots[currentImageIndex].className = 'w-3 h-3 rounded-full bg-white scale-125 border-2 border-primary transition-all duration-300';
      }
    };

    // Close modal function
    window.closeProjectModal = function() {
      if (modalOverlay) modalOverlay.style.display = 'none';
      if (modalContent) modalContent.style.display = 'none';
      document.body.classList.remove('overflow-hidden');
    };

    // Event listeners for project cards
    document.querySelectorAll('.project-card').forEach(card => {
      card.addEventListener('click', function(e) {
        if (!e.target.closest('.view-project-trigger')) {
          const projectId = this.getAttribute('data-project');
          if (projectId && window.openProjectModal) {
            window.openProjectModal(projectId);
          }
        }
      });
    });

    // Event listeners for view buttons
    document.querySelectorAll('.view-project-trigger').forEach(button => {
      button.addEventListener('click', function(e) {
        e.stopPropagation();
        const projectCard = this.closest('.project-card');
        const projectId = projectCard.getAttribute('data-project');
        if (projectId && window.openProjectModal) {
          window.openProjectModal(projectId);
        }
      });
    });

    // Close modal events
    if (closeModalBtn) {
      closeModalBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        window.closeProjectModal();
      });
    }
    
    if (closeModalIcon) {
      closeModalIcon.addEventListener('click', function(e) {
        e.stopPropagation();
        window.closeProjectModal();
      });
    }
    
    if (modalOverlay) {
      modalOverlay.addEventListener('click', function(e) {
        e.stopPropagation();
        window.closeProjectModal();
      });
    }

    // ESC key to close modal
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        window.closeProjectModal();
      }
    });

  })();