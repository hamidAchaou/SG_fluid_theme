<!-- CONTACT SECTION - Using existing Tailwind config -->
<section class="py-24 bg-gradient-to-br from-light via-white to-light relative overflow-hidden" id="contact">

    <!-- Background decorative elements - Using Tailwind classes -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-20 left-10 w-80 h-80 bg-primary/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-80 h-80 bg-accent/5 rounded-full blur-3xl"></div>
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-secondary/5 rounded-full blur-3xl">
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Section Header - Using Tailwind animations -->
        <div class="text-center mb-16 animate-slideUp">
            <span
                class="inline-block px-5 py-2 bg-gradient-to-r from-primary/10 to-accent/10 text-primary rounded-full text-sm font-semibold tracking-wide mb-5 shadow-sm">
                <i class="fas fa-headset mr-2" aria-hidden="true"></i>
                CONTACT & DEVIS
            </span>
            <h2 class="font-heading text-4xl md:text-5xl font-bold text-dark mb-5">
                Contactez
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-accent">SG Fluide</span>
            </h2>
            <div class="w-24 h-1 bg-gradient-to-r from-primary to-accent mx-auto rounded-full mb-6"></div>
            <p class="text-lg md:text-xl text-graytext max-w-2xl mx-auto leading-relaxed">
                Pour un devis gratuit ou une intervention urgente, notre équipe est à votre écoute
                <span class="font-semibold text-primary">24h/24 et 7j/7</span>
            </p>
        </div>

        <!-- Main Grid -->
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-start">

            <!-- LEFT COLUMN - Contact Cards -->
            <div class="space-y-8">

                <!-- Phone Card - Using Tailwind classes -->
                <div
                    class="contact-card group bg-white rounded-3xl p-8 shadow-card hover:shadow-magical transition-all duration-300 border border-gray-100">
                    <div class="flex items-start gap-5">
                        <div
                            class="w-16 h-16 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-phone text-3xl text-primary"></i>
                        </div>
                        <div class="flex-1">
                            <h3
                                class="font-heading text-xl font-bold text-dark mb-2 group-hover:text-primary transition-colors">
                                Appelez-nous
                            </h3>
                            <p class="text-graytext text-sm mb-3">
                                Ligne directe - Lun-Ven, 8h-18h
                            </p>
                            <a href="tel:+212522312345"
                                class="text-2xl md:text-3xl font-bold text-primary hover:text-blue-700 transition-colors inline-flex items-center gap-2">
                                +212 522 31 23 45
                                <i
                                    class="fas fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
                            </a>
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center gap-2 text-sm text-gray-500">
                                    <i class="fas fa-clock text-primary"></i>
                                    <span>Service urgence: 24h/24 - 7j/7</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- WhatsApp Card -->
                <div
                    class="contact-card group bg-white rounded-3xl p-8 shadow-card hover:shadow-magical transition-all duration-300 border border-gray-100">
                    <div class="flex items-start gap-5">
                        <div
                            class="w-16 h-16 bg-gradient-to-br from-green-500/10 to-green-500/5 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fab fa-whatsapp text-3xl text-green-600"></i>
                        </div>
                        <div class="flex-1">
                            <h3
                                class="font-heading text-xl font-bold text-dark mb-2 group-hover:text-green-600 transition-colors">
                                WhatsApp Urgence
                            </h3>
                            <p class="text-graytext text-sm mb-3">
                                Réponse immédiate - 24h/24
                            </p>
                            <a href="https://wa.me/212661234567" target="_blank" rel="noopener noreferrer"
                                class="text-2xl md:text-3xl font-bold text-green-600 hover:text-green-700 transition-colors inline-flex items-center gap-2">
                                +212 661 23 45 67
                                <i
                                    class="fas fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
                            </a>
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center gap-2 text-sm text-gray-500">
                                    <i class="fas fa-bolt text-green-600"></i>
                                    <span>Cliquez pour démarrer une conversation</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Email Card -->
                <div
                    class="contact-card group bg-white rounded-3xl p-8 shadow-card hover:shadow-magical transition-all duration-300 border border-gray-100">
                    <div class="flex items-start gap-5">
                        <div
                            class="w-16 h-16 bg-gradient-to-br from-accent/10 to-accent/5 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-envelope text-3xl text-accent"></i>
                        </div>
                        <div class="flex-1">
                            <h3
                                class="font-heading text-xl font-bold text-dark mb-2 group-hover:text-accent transition-colors">
                                Email
                            </h3>
                            <p class="text-graytext text-sm mb-3">
                                Réponse sous 24h ouvrées
                            </p>
                            <a href="mailto:contact@sgfluide.ma"
                                class="text-2xl md:text-3xl font-bold text-accent hover:text-orange-700 transition-colors inline-flex items-center gap-2 break-all">
                                contact@sgfluide.ma
                                <i
                                    class="fas fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
                            </a>
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center gap-2 text-sm text-gray-500">
                                    <i class="fas fa-paper-plane text-accent"></i>
                                    <span>Devis gratuit sous 24h</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Address Card -->
                <div
                    class="contact-card group bg-white rounded-3xl p-8 shadow-card hover:shadow-magical transition-all duration-300 border border-gray-100">
                    <div class="flex items-start gap-5">
                        <div
                            class="w-16 h-16 bg-gradient-to-br from-blue-500/10 to-blue-500/5 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-map-marker-alt text-3xl text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <h3
                                class="font-heading text-xl font-bold text-dark mb-2 group-hover:text-blue-600 transition-colors">
                                Notre Agence
                            </h3>
                            <p class="text-graytext text-sm mb-3">
                                Siège social
                            </p>
                            <p class="text-xl font-semibold text-dark">
                                Zone Industrielle Sidi Bernoussi
                            </p>
                            <p class="text-lg text-gray-600">
                                Casablanca, Maroc
                            </p>
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center gap-2 text-sm text-gray-500">
                                    <i class="fas fa-clock text-blue-600"></i>
                                    <span>Lun-Ven: 8h00 - 18h00 | Sam: 9h00 - 13h00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div
                    class="bg-gradient-to-r from-primary/5 via-accent/5 to-secondary/5 rounded-3xl p-8 border border-primary/10">
                    <h4 class="font-heading text-lg font-bold text-dark mb-4 text-center">
                        Suivez-nous
                    </h4>
                    <div class="flex justify-center items-center gap-4">
                        <?php
                        $socials = [
                            ['facebook-f', 'Facebook'],
                            ['instagram', 'Instagram'],
                            ['linkedin-in', 'LinkedIn'],
                            ['youtube', 'YouTube']
                        ];
                        foreach ($socials as $social): ?>
                        <a href="#"
                            class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1"
                            aria-label="Suivez-nous sur <?php echo $social[1]; ?>">
                            <i class="fab fa-<?php echo $social[0]; ?> text-xl"></i>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Map -->
                <div
                    class="map-container h-[300px] rounded-3xl shadow-card border border-gray-100 overflow-hidden group hover:shadow-magical transition-all duration-300">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3323.512!2d-7.589!3d33.573!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7cd4778a113b3%3A0xcbd4c3c2d1b4c8b0!2sCasablanca%2C%20Maroc!5e0!3m2!1sfr!2sma!4v1698765432100"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade" title="SG Fluide - Localisation"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </iframe>
                </div>
            </div>

            <!-- RIGHT COLUMN - Contact Form -->
            <div
                class="bg-white rounded-4xl shadow-deep p-8 md:p-10 lg:p-12 border border-gray-100 relative overflow-hidden group">

                <!-- Decorative elements -->
                <div
                    class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-primary/5 to-accent/5 rounded-full blur-2xl -translate-y-20 translate-x-20">
                </div>
                <div
                    class="absolute bottom-0 left-0 w-40 h-40 bg-gradient-to-tr from-secondary/5 to-primary/5 rounded-full blur-2xl translate-y-20 -translate-x-20">
                </div>

                <div class="relative z-10">

                    <!-- Form Header -->
                    <div class="text-center mb-8">
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-primary to-accent rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-file-signature text-white text-3xl"></i>
                        </div>
                        <h3 class="font-heading text-2xl md:text-3xl font-bold text-dark mb-2">
                            Demande de Devis
                        </h3>
                        <p class="text-graytext">
                            Remplissez le formulaire, nous vous répondrons sous
                            <span class="font-semibold text-primary">2 heures</span>
                        </p>
                    </div>

                    <!-- Form -->
                    <form class="space-y-6" id="contact-form">

                        <!-- Name & Phone -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-dark mb-2">
                                    Nom complet <span class="text-primary">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" id="name" name="name" placeholder="Votre nom"
                                        class="w-full pl-11 pr-4 py-4 rounded-xl border border-gray-200 input-focus-effect bg-gray-50/50 focus:bg-white transition-all duration-200"
                                        required>
                                </div>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-dark mb-2">
                                    Téléphone <span class="text-primary">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                    <input type="tel" id="phone" name="phone" placeholder="+212 6 XX XX XX XX"
                                        class="w-full pl-11 pr-4 py-4 rounded-xl border border-gray-200 input-focus-effect bg-gray-50/50 focus:bg-white transition-all duration-200"
                                        required>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-dark mb-2">
                                Adresse email <span class="text-primary">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input type="email" id="email" name="email" placeholder="votre@email.com"
                                    class="w-full pl-11 pr-4 py-4 rounded-xl border border-gray-200 input-focus-effect bg-gray-50/50 focus:bg-white transition-all duration-200"
                                    required>
                            </div>
                        </div>

                        <!-- Service Selection -->
                        <div>
                            <label for="service" class="block text-sm font-semibold text-dark mb-2">
                                Service demandé <span class="text-primary">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-tools text-gray-400"></i>
                                </div>
                                <select id="service" name="service"
                                    class="w-full pl-11 pr-10 py-4 rounded-xl border border-gray-200 input-focus-effect bg-gray-50/50 focus:bg-white transition-all duration-200 appearance-none"
                                    required>
                                    <option value="" disabled selected>Sélectionnez un service</option>
                                    <option value="plomberie">🔧 Plomberie & Sanitaires</option>
                                    <option value="climatisation">❄️ Climatisation & Chauffage</option>
                                    <option value="piscine">🏊 Piscines & Spas</option>
                                    <option value="fluides">🏭 Fluides Industriels</option>
                                    <option value="maintenance">⚡ Maintenance & Dépannage</option>
                                    <option value="ventilation">💨 Ventilation</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-semibold text-dark mb-2">
                                Description du projet <span class="text-primary">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute top-4 left-0 pl-4 pointer-events-none">
                                    <i class="fas fa-pencil-alt text-gray-400"></i>
                                </div>
                                <textarea id="message" name="message" rows="5"
                                    placeholder="Décrivez votre projet, vos besoins ou questions..."
                                    class="w-full pl-11 pr-4 py-4 rounded-xl border border-gray-200 input-focus-effect bg-gray-50/50 focus:bg-white transition-all duration-200 resize-none"
                                    required></textarea>
                            </div>
                        </div>

                        <!-- Contact Preference -->
                        <div class="bg-light/50 p-5 rounded-xl border border-gray-100">
                            <p class="text-sm font-semibold text-dark mb-3 flex items-center">
                                <i class="fas fa-bell text-primary mr-2"></i>
                                Préférence de contact
                            </p>
                            <div class="flex flex-wrap gap-4">
                                <label class="flex items-center gap-2 text-sm text-graytext">
                                    <input type="radio" name="contact-preference" value="phone"
                                        class="w-4 h-4 text-primary focus:ring-primary border-gray-300 rounded" checked>
                                    <span>Téléphone</span>
                                </label>
                                <label class="flex items-center gap-2 text-sm text-graytext">
                                    <input type="radio" name="contact-preference" value="email"
                                        class="w-4 h-4 text-primary focus:ring-primary border-gray-300 rounded">
                                    <span>Email</span>
                                </label>
                                <label class="flex items-center gap-2 text-sm text-graytext">
                                    <input type="radio" name="contact-preference" value="whatsapp"
                                        class="w-4 h-4 text-primary focus:ring-primary border-gray-300 rounded">
                                    <span>WhatsApp</span>
                                </label>
                            </div>
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-primary to-secondary text-white py-5 px-8 rounded-xl text-lg font-semibold shadow-lg hover:shadow-magical transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-3 group/btn">
                            <span>Envoyer ma demande</span>
                            <i
                                class="fas fa-paper-plane group-hover/btn:translate-x-1 group-hover/btn:-translate-y-1 transition-transform duration-300"></i>
                        </button>

                        <!-- Footer -->
                        <div class="text-center mt-6">
                            <div class="flex items-center justify-center gap-2 text-sm text-gray-500">
                                <i class="fas fa-shield-alt text-primary"></i>
                                <span>Vos données sont confidentielles</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-4">
                                * Champs obligatoires • Réponse garantie sous 24h
                            </p>
                        </div>
                    </form>

                    <!-- Response Time Badge -->
                    <div
                        class="absolute -bottom-3 -right-3 bg-white rounded-full p-2 shadow-lg border border-gray-100 animate-float-slow hidden lg:block">
                        <div
                            class="bg-gradient-to-r from-primary/10 to-accent/10 rounded-full px-6 py-3 flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-gradient-to-br from-primary to-accent rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Délai de réponse</p>
                                <p class="font-bold text-dark">2 heures max.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trust Badges -->
        <div class="mt-20 pt-10 border-t border-gray-200">
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12">
                <div class="flex items-center gap-3 bg-white px-6 py-3 rounded-full shadow-sm">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    <span class="text-sm font-medium text-dark">Devis gratuit</span>
                </div>
                <div class="flex items-center gap-3 bg-white px-6 py-3 rounded-full shadow-sm">
                    <i class="fas fa-clock text-primary text-xl"></i>
                    <span class="text-sm font-medium text-dark">Intervention 24h/24</span>
                </div>
                <div class="flex items-center gap-3 bg-white px-6 py-3 rounded-full shadow-sm">
                    <i class="fas fa-award text-yellow-500 text-xl"></i>
                    <span class="text-sm font-medium text-dark">Experts certifiés</span>
                </div>
                <div class="flex items-center gap-3 bg-white px-6 py-3 rounded-full shadow-sm">
                    <i class="fas fa-shield-alt text-blue-600 text-xl"></i>
                    <span class="text-sm font-medium text-dark">Assurance RC Pro</span>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contact-form');

    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Simple validation
            let isValid = true;
            const required = ['name', 'phone', 'email', 'service', 'message'];

            required.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('border-red-500', 'bg-red-50');
                    setTimeout(() => {
                        input.classList.remove('border-red-500', 'bg-red-50');
                    }, 3000);
                }
            });

            if (!isValid) {
                showToast('error', 'Formulaire incomplet',
                    'Veuillez remplir tous les champs obligatoires');
                return;
            }

            // Success
            showToast('success', 'Demande envoyée !', 'Nous vous répondrons sous 2 heures');
            this.reset();

            // Here you would send the form data
            console.log('Form submitted');
        });
    }

    function showToast(type, title, message) {
        const toast = document.createElement('div');
        toast.className = `fixed top-5 right-5 px-6 py-4 rounded-xl shadow-lg animate-slideUp text-white ${
            type === 'success' ? 'bg-gradient-to-r from-primary to-secondary' : 'bg-red-500'
        }`;

        toast.innerHTML = `
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-${type === 'success' ? 'check' : 'exclamation-circle'} text-white text-xl"></i>
                </div>
                <div>
                    <p class="font-semibold">${title}</p>
                    <p class="text-sm opacity-90">${message}</p>
                </div>
            </div>
        `;

        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 5000);
    }
});
</script>