<footer class="bg-[#071522] text-white">

    <div class="max-w-7xl mx-auto px-4 py-14">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10">

            <!-- Brand -->
            <div class="lg:col-span-2">
                <a href="/" class="inline-flex items-center gap-3">
                    <div class="text-orange-500">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="7" y="7" width="10" height="10" rx="2" stroke-width="1.8"/>
                            <path stroke-width="1.8" stroke-linecap="round" d="M9 1v6m6-6v6M9 17v6m6-6v6M1 9h6m-6 6h6m10-6h6m-6 6h6"/>
                        </svg>
                    </div>

                    <div>
                        <span class="text-3xl font-extrabold">
                            Electro<span class="text-orange-500">Shop</span>
                        </span>
                        <p class="text-xs text-slate-400">
                            Pièces électroniques & composants
                        </p>
                    </div>
                </a>

                <p class="mt-6 max-w-sm text-sm leading-7 text-slate-400">
                    Votre boutique spécialisée dans la vente de composants
                    électroniques, cartes mères et pièces de rechange.
                </p>
            </div>

            <!-- Useful links -->
            <div>
                <h3 class="font-bold text-lg mb-5">Liens utiles</h3>

                <ul class="space-y-3 text-sm text-slate-400">
                    <li><a href="/" class="hover:text-orange-400 transition">Accueil</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Boutique</a></li>
                    <li><a href="#categories" class="hover:text-orange-400 transition">Catégories</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">À propos</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Contact</a></li>
                </ul>
            </div>

            <!-- Customer service -->
            <div>
                <h3 class="font-bold text-lg mb-5">Service client</h3>

                <ul class="space-y-3 text-sm text-slate-400">
                    <li><a href="#" class="hover:text-orange-400 transition">FAQ</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Livraison</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Retours & échanges</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Conditions générales</a></li>
                    <li><a href="#" class="hover:text-orange-400 transition">Nous contacter</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="font-bold text-lg mb-5">Contactez-nous</h3>

                <ul class="space-y-4 text-sm text-slate-400">
                    <li class="flex items-center gap-3">
                        <span class="text-orange-500">☎</span>
                        <a href="tel:+2250000000000" class="hover:text-orange-400">
                            +225 XX XX XX XX XX
                        </a>
                    </li>

                    <li class="flex items-center gap-3">
                        <span class="text-orange-500">✉</span>
                        <a href="mailto:contact@example.com" class="hover:text-orange-400">
                            contact@example.com
                        </a>
                    </li>

                    <li class="flex items-center gap-3">
                        <span class="text-orange-500">📍</span>
                        Côte d'Ivoire
                    </li>
                </ul>

                <div class="mt-6">
                    <h4 class="text-sm font-bold mb-3">Paiement sécurisé</h4>
                    <p class="text-xs text-slate-400">
                        Vos transactions sont protégées.
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- Copyright -->
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-500">

            <p>
                © {{ date('Y') }} ElectroShop. Tous droits réservés.
            </p>

            <p>
                Conçu pour les passionnés d'électronique.
            </p>

        </div>
    </div>

</footer>
