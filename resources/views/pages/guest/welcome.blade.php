<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ElectroTech - Cartes Mères & Appareils Électroniques</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: "#4f46e5", secondary: "#f97316" },
                    borderRadius: {
                        none: "0px",
                        sm: "4px",
                        DEFAULT: "8px",
                        md: "12px",
                        lg: "16px",
                        xl: "20px",
                        "2xl": "24px",
                        "3xl": "32px",
                        full: "9999px",
                        button: "8px",
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Pacifico&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css"
    />
    <style>
        :where([class^="ri-"])::before { content: "\f3c2"; }
        body {
            font-family: 'Inter', sans-serif;
        }
        .hero-section {
            background-image: linear-gradient(to right, rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0.65)),
            url('https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>
<body class="bg-white text-gray-900">
<!-- Header -->
{{--<header class="sticky top-0 z-50 bg-white shadow-sm">--}}
{{--    <div class="container mx-auto px-4 py-4 flex items-center justify-between">--}}
{{--        <!-- Logo -->--}}
{{--        <a href="#" class="font-['Pacifico'] text-2xl text-primary">ElectroTech</a>--}}

{{--        <!-- Main Navigation -->--}}
{{--        <nav class="hidden md:flex space-x-8">--}}
{{--            <a href="#" class="text-gray-900 font-medium hover:text-primary transition-colors">Accueil</a>--}}
{{--            <div class="relative group">--}}
{{--                <button class="text-gray-900 font-medium hover:text-primary transition-colors flex items-center">--}}
{{--                    Boutique--}}
{{--                    <span class="w-4 h-4 ml-1 flex items-center justify-center">--}}
{{--                        <i class="ri-arrow-down-s-line"></i>--}}
{{--                    </span>--}}
{{--                </button>--}}
{{--                <div class="absolute left-0 mt-2 w-52 bg-white shadow-lg rounded hidden group-hover:block py-1">--}}
{{--                    <a href="#categories" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Cartes Mères</a>--}}
{{--                    <a href="#categories" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Composants & CPU</a>--}}
{{--                    <a href="#categories" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Ordinateurs & Portables</a>--}}
{{--                    <a href="#categories" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Audio & Périphériques</a>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <a href="#illustration-hardware" class="text-gray-900 font-medium hover:text-primary transition-colors">Illustration</a>--}}
{{--            <a href="#produits" class="text-gray-900 font-medium hover:text-primary transition-colors">Produits</a>--}}
{{--        </nav>--}}

{{--        <!-- Utility Icons -->--}}
{{--        <div class="flex items-center space-x-6">--}}
{{--            <!-- Search -->--}}
{{--            <div class="relative">--}}
{{--                <button--}}
{{--                    id="searchToggle"--}}
{{--                    class="w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary transition-colors"--}}
{{--                >--}}
{{--                    <i class="ri-search-line text-xl"></i>--}}
{{--                </button>--}}
{{--                <div--}}
{{--                    id="searchDropdown"--}}
{{--                    class="hidden absolute right-0 mt-2 w-72 bg-white shadow-lg rounded-lg p-4"--}}
{{--                >--}}
{{--                    <div class="relative">--}}
{{--                        <input--}}
{{--                            type="text"--}}
{{--                            placeholder="Rechercher une carte mère, un appareil..."--}}
{{--                            class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm"--}}
{{--                        />--}}
{{--                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">--}}
{{--                            <i class="ri-search-line"></i>--}}
{{--                        </span>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <!-- Account -->--}}
{{--            <div class="relative group">--}}
{{--                <button class="w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary transition-colors">--}}
{{--                    <i class="ri-user-line text-xl"></i>--}}
{{--                </button>--}}
{{--                <div class="absolute right-0 mt-2 w-48 bg-white shadow-lg rounded hidden group-hover:block py-1">--}}
{{--                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Connexion</a>--}}
{{--                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Inscription</a>--}}
{{--                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Commandes</a>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <!-- Cart -->--}}
{{--            <div class="relative">--}}
{{--                <button--}}
{{--                    id="cartToggle"--}}
{{--                    class="w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary transition-colors"--}}
{{--                >--}}
{{--                    <i class="ri-shopping-bag-line text-xl"></i>--}}
{{--                    <span class="absolute -top-1 -right-1 bg-primary text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">--}}
{{--                        3--}}
{{--                    </span>--}}
{{--                </button>--}}
{{--                <div--}}
{{--                    id="cartDropdown"--}}
{{--                    class="hidden absolute right-0 mt-2 w-80 bg-white shadow-lg rounded-lg p-4"--}}
{{--                >--}}
{{--                    <h3 class="font-medium text-gray-900 mb-3">Votre panier (3)</h3>--}}
{{--                    <div class="space-y-3 max-h-80 overflow-y-auto">--}}
{{--                        <div class="flex items-center space-x-3">--}}
{{--                            <img--}}
{{--                                src="https://images.unsplash.com/photo-1555617981-dac3880eac6e?auto=format&fit=crop&w=200&q=80"--}}
{{--                                alt="Carte mère ATX"--}}
{{--                                class="w-16 h-16 object-cover rounded"--}}
{{--                            />--}}
{{--                            <div class="flex-1">--}}
{{--                                <h4 class="text-sm font-medium">Carte Mère ATX Pro</h4>--}}
{{--                                <p class="text-xs text-gray-500">Socket AM5 | Qté : 1</p>--}}
{{--                                <p class="text-sm font-medium">219,99 €</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="flex items-center space-x-3">--}}
{{--                            <img--}}
{{--                                src="https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?auto=format&fit=crop&w=200&q=80"--}}
{{--                                alt="Processeur et circuit"--}}
{{--                                class="w-16 h-16 object-cover rounded"--}}
{{--                            />--}}
{{--                            <div class="flex-1">--}}
{{--                                <h4 class="text-sm font-medium">Processeur 12 Cœurs</h4>--}}
{{--                                <p class="text-xs text-gray-500">Modèle 2025 | Qté : 1</p>--}}
{{--                                <p class="text-sm font-medium">349,00 €</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="flex items-center space-x-3">--}}
{{--                            <img--}}
{{--                                src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=200&q=80"--}}
{{--                                alt="Casque audio sans fil"--}}
{{--                                class="w-16 h-16 object-cover rounded"--}}
{{--                            />--}}
{{--                            <div class="flex-1">--}}
{{--                                <h4 class="text-sm font-medium">Casque Studio Sans Fil</h4>--}}
{{--                                <p class="text-xs text-gray-500">Noir mat | Qté : 1</p>--}}
{{--                                <p class="text-sm font-medium">149,99 €</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="mt-4 pt-3 border-t border-gray-100">--}}
{{--                        <div class="flex justify-between mb-3">--}}
{{--                            <span class="text-sm text-gray-600">Sous-total</span>--}}
{{--                            <span class="text-sm font-medium">718,98 €</span>--}}
{{--                        </div>--}}
{{--                        <a--}}
{{--                            href="#"--}}
{{--                            class="block w-full py-2 px-4 bg-primary text-white text-center font-medium rounded-button hover:bg-primary/90 transition-colors"--}}
{{--                        >--}}
{{--                            Commander--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <!-- Mobile Menu Toggle -->--}}
{{--            <button--}}
{{--                id="mobileMenuToggle"--}}
{{--                class="md:hidden w-10 h-10 flex items-center justify-center text-gray-700"--}}
{{--            >--}}
{{--                <i class="ri-menu-line text-2xl"></i>--}}
{{--            </button>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <!-- Mobile Menu -->--}}
{{--    <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-100">--}}
{{--        <div class="container mx-auto px-4 py-3 space-y-2">--}}
{{--            <a href="#" class="block py-2 text-gray-900 font-medium">Accueil</a>--}}
{{--            <a href="#categories" class="block py-2 text-gray-900 font-medium">Catégories</a>--}}
{{--            <a href="#illustration-hardware" class="block py-2 text-gray-900 font-medium">Illustration</a>--}}
{{--            <a href="#produits" class="block py-2 text-gray-900 font-medium">Produits</a>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</header>--}}
<x-layouts.partials.mega_navbar/>
<!-- Hero Section -->
<section class="hero-section relative">
    <div class="container mx-auto px-4 py-24 md:py-32 w-full">
        <div class="max-w-lg">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Cartes Mères & Électronique Haute Précision
            </h1>
            <p class="text-lg text-gray-700 mb-8">
                Circuits imprimés, cartes mères haute performance, composants embarqués et appareils électroniques sélectionnés pour vos montages et projets.
            </p>
            <div class="flex flex-wrap gap-4">
                <a
                    href="#produits"
                    class="py-3 px-6 bg-primary text-white font-medium rounded-button hover:bg-primary/90 transition-colors"
                >
                    Voir le catalogue
                </a>
                <a
                    href="#illustration-hardware"
                    class="py-3 px-6 bg-white text-gray-800 font-medium rounded-button border border-gray-200 hover:bg-gray-50 transition-colors"
                >
                    Explorer l'illustration
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Section Illustration : Cartes Mères & Appareils Électroniques -->
<section id="illustration-hardware" class="py-16 bg-white border-b border-gray-100">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto text-center mb-12">
            <span class="inline-block text-xs font-semibold uppercase tracking-wider text-primary bg-primary/10 px-3 py-1 rounded-full mb-3">
                Galerie d'illustration matérielle
            </span>
            <h2 class="text-3xl font-bold mb-3">
                Cartes Mères Électroniques & Appareils
            </h2>
            <p class="text-gray-600">
                Aperçu visuel de cartes mères, circuits intégrés, microcontrôleurs et équipements électroniques grand public.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Grande illustration principale : Carte mère électronique -->
            <div class="lg:col-span-7 rounded-xl overflow-hidden border border-gray-200 bg-gray-900 relative group min-h-[340px]">
                <img
                    src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1400&q=80"
                    alt="Carte mère électronique et circuit imprimé détaillé"
                    class="w-full h-full object-cover opacity-90 transition-transform duration-500 group-hover:scale-105"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent flex items-end p-6 md:p-8">
                    <div class="text-white">
                        <p class="text-xs uppercase tracking-wider text-indigo-300 font-semibold mb-1">
                            Architecture PCB & Bus Système
                        </p>
                        <h3 class="text-xl md:text-2xl font-bold mb-1">
                            Carte Mère Électronique Haute Densité
                        </h3>
                        <p class="text-sm text-gray-200">
                            Pistes cuivre multicouches, condensateurs, connecteurs d'extension et contrôleurs d'alimentation.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Colonne latérale : Autres appareils électroniques -->
            <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6">
                <div class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center group">
                    <img
                        src="https://images.unsplash.com/photo-1555617981-dac3880eac6e?auto=format&fit=crop&w=600&q=80"
                        alt="Composants internes de carte mère et slots d'extension"
                        class="w-full sm:w-44 h-44 object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-900 mb-1">Slots & Étages VRM</h4>
                        <p class="text-sm text-gray-600">
                            Distribution d'énergie et interfaces d'extension pour stations de travail et serveurs.
                        </p>
                    </div>
                </div>

                <div class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center group">
                    <img
                        src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&q=80"
                        alt="Smartphone et appareil électronique mobile"
                        class="w-full sm:w-44 h-44 object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-900 mb-1">Appareils Mobiles & SoC</h4>
                        <p class="text-sm text-gray-600">
                            Smartphones et systèmes embarqués intégrant processeur, mémoire et connectivité sans fil.
                        </p>
                    </div>
                </div>

                <div class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center group">
                    <img
                        src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=600&q=80"
                        alt="Ordinateur portable et appareil électronique de bureau"
                        class="w-full sm:w-44 h-44 object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-900 mb-1">Ordinateurs & Périphériques</h4>
                        <p class="text-sm text-gray-600">
                            Postes informatiques, écrans et accessoires électroniques du quotidien.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section id="categories" class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Catégories Électroniques</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="#" class="group">
                <div class="relative overflow-hidden rounded-lg aspect-[3/4]">
                    <img
                        src="https://images.unsplash.com/photo-1555617981-dac3880eac6e?auto=format&fit=crop&w=600&q=80"
                        alt="Cartes Mères"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex items-end p-6">
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-1">Cartes Mères</h3>
                            <p class="text-white/80 text-sm">ATX, Micro-ATX & Mini-ITX</p>
                        </div>
                    </div>
                </div>
            </a>

            <a href="#" class="group">
                <div class="relative overflow-hidden rounded-lg aspect-[3/4]">
                    <img
                        src="https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?auto=format&fit=crop&w=600&q=80"
                        alt="Composants Électroniques"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex items-end p-6">
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-1">Composants</h3>
                            <p class="text-white/80 text-sm">CPU, RAM & Circuits</p>
                        </div>
                    </div>
                </div>
            </a>

            <a href="#" class="group">
                <div class="relative overflow-hidden rounded-lg aspect-[3/4]">
                    <img
                        src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&q=80"
                        alt="Appareils Mobiles"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex items-end p-6">
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-1">Appareils Mobiles</h3>
                            <p class="text-white/80 text-sm">Smartphones & Tablettes</p>
                        </div>
                    </div>
                </div>
            </a>

            <a href="#" class="group">
                <div class="relative overflow-hidden rounded-lg aspect-[3/4]">
                    <img
                        src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80"
                        alt="Audio et Accessoires"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex items-end p-6">
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-1">Audio & Tech</h3>
                            <p class="text-white/80 text-sm">Casques & Périphériques</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section id="produits" class="py-16">
    <div class="container mx-auto px-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-12">
            <h2 class="text-3xl font-bold">Produits en Vedette</h2>
            <div class="flex space-x-1 px-1 py-1 bg-gray-100 rounded-full">
                <button class="px-4 py-1.5 bg-white text-gray-800 rounded-full shadow-sm text-sm font-medium">
                    Tout
                </button>
                <button class="px-4 py-1.5 text-gray-600 rounded-full text-sm font-medium hover:bg-white hover:shadow-sm transition">
                    Cartes Mères
                </button>
                <button class="px-4 py-1.5 text-gray-600 rounded-full text-sm font-medium hover:bg-white hover:shadow-sm transition">
                    Appareils
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Product 1 -->
            <div class="group">
                <div class="relative overflow-hidden rounded-lg mb-4 bg-gray-100">
                    <span class="absolute top-3 left-3 bg-primary text-white text-xs px-2 py-1 rounded z-10">
                        Nouveau
                    </span>
                    <img
                        src="https://images.unsplash.com/photo-1555617981-dac3880eac6e?auto=format&fit=crop&w=600&q=80"
                        alt="Carte Mère ATX Z790"
                        class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105"
                    />
                </div>
                <h3 class="font-medium text-gray-900 mb-1">Carte Mère ATX Pro Series</h3>
                <p class="text-sm text-gray-500 mb-2">PCIe Gen5 • DDR5 • Wi-Fi</p>
                <p class="text-gray-900 font-semibold">219,99 €</p>
            </div>

            <!-- Product 2 -->
            <div class="group">
                <div class="relative overflow-hidden rounded-lg mb-4 bg-gray-100">
                    <span class="absolute top-3 left-3 bg-amber-500 text-white text-xs px-2 py-1 rounded z-10">
                        Populaire
                    </span>
                    <img
                        src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80"
                        alt="Carte de développement électronique"
                        class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105"
                    />
                </div>
                <h3 class="font-medium text-gray-900 mb-1">Carte Électronique Industrielle</h3>
                <p class="text-sm text-gray-500 mb-2">Contrôle embarqué • E/S multiples</p>
                <p class="text-gray-900 font-semibold">139,00 €</p>
            </div>

            <!-- Product 3 -->
            <div class="group">
                <div class="relative overflow-hidden rounded-lg mb-4 bg-gray-100">
                    <img
                        src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&q=80"
                        alt="Smartphone connecté"
                        class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105"
                    />
                </div>
                <h3 class="font-medium text-gray-900 mb-1">Smartphone Écran OLED</h3>
                <p class="text-sm text-gray-500 mb-2">256 Go • Double SIM • 5G</p>
                <p class="text-gray-900 font-semibold">589,00 €</p>
            </div>

            <!-- Product 4 -->
            <div class="group">
                <div class="relative overflow-hidden rounded-lg mb-4 bg-gray-100">
                    <img
                        src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=600&q=80"
                        alt="Ordinateur portable"
                        class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105"
                    />
                </div>
                <h3 class="font-medium text-gray-900 mb-1">Ultrabook Créateur 14"</h3>
                <p class="text-sm text-gray-500 mb-2">16 Go RAM • SSD NVMe • Châssis alu</p>
                <p class="text-gray-900 font-semibold">949,00 €</p>
            </div>
        </div>
    </div>
</section>

<script>
    const toggleDropdown = (btnId, menuId) => {
        const btn = document.getElementById(btnId);
        const menu = document.getElementById(menuId);
        if (!btn || !menu) return;
        btn.addEventListener("click", (e) => {
            e.stopPropagation();
            menu.classList.toggle("hidden");
        });
        document.addEventListener("click", () => {
            menu.classList.add("hidden");
        });
    };

    toggleDropdown("searchToggle", "searchDropdown");
    toggleDropdown("cartToggle", "cartDropdown");

    const mobileMenuToggle = document.getElementById("mobileMenuToggle");
    const mobileMenu = document.getElementById("mobileMenu");
    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
    }
</script>
</body>
</html>
