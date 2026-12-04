<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ElectroTech - Cartes Mères TV & Ordinateurs</title>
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
<header class="sticky top-0 z-50 bg-white shadow-sm">
    <div class="container mx-auto px-4 py-4 flex items-center justify-between">
        <!-- Logo -->
        <a href="#" class="font-['Pacifico'] text-2xl text-primary">ElectroTech</a>

        <!-- Main Navigation -->
        <nav class="hidden md:flex space-x-8">
            <a href="#" class="text-gray-900 font-medium hover:text-primary transition-colors">Accueil</a>
            <div class="relative group">
                <button class="text-gray-900 font-medium hover:text-primary transition-colors flex items-center">
                    Boutique
                    <span class="w-4 h-4 ml-1 flex items-center justify-center">
                        <i class="ri-arrow-down-s-line"></i>
                    </span>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-white shadow-lg rounded hidden group-hover:block py-1">
                    <a href="#categories" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Cartes Mères TV (Samsung, LG, Sony)</a>
                    <a href="#categories" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Cartes Mères PC (Dell, HP, Lenovo, ASUS)</a>
                    <a href="#categories" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Ordinateurs de Bureau & Portables</a>
                    <a href="#categories" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Télévisions & Écrans</a>
                </div>
            </div>
            <a href="#illustration-hardware" class="text-gray-900 font-medium hover:text-primary transition-colors">Illustration</a>
            <a href="{{ route('chips.index') }}" class="text-gray-900 font-medium hover:text-primary transition-colors">Produits</a>
        </nav>

        <!-- Utility Icons -->
        <div class="flex items-center space-x-6">
            <!-- Search -->
            <div class="relative">
                <button
                    id="searchToggle"
                    class="w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary transition-colors"
                >
                    <i class="ri-search-line text-xl"></i>
                </button>
                <div
                    id="searchDropdown"
                    class="hidden absolute right-0 mt-2 w-72 bg-white shadow-lg rounded-lg p-4"
                >
                    <div class="relative">
                        <input
                            type="text"
                            placeholder="Samsung, LG, Dell, HP, Lenovo, ASUS..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm"
                        />
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                            <i class="ri-search-line"></i>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Account -->
            <div class="relative group">
                <button class="w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary transition-colors">
                    <i class="ri-user-line text-xl"></i>
                </button>
                <div class="absolute right-0 mt-2 w-48 bg-white shadow-lg rounded hidden group-hover:block py-1">
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Connexion</a>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Inscription</a>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Commandes</a>
                </div>
            </div>

            <!-- Cart -->
            <div class="relative">
                <button
                    id="cartToggle"
                    class="w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary transition-colors"
                >
                    <i class="ri-shopping-bag-line text-xl"></i>
                    <span class="absolute -top-1 -right-1 bg-primary text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                        3
                    </span>
                </button>
                <div
                    id="cartDropdown"
                    class="hidden absolute right-0 mt-2 w-80 bg-white shadow-lg rounded-lg p-4"
                >
                    <h3 class="font-medium text-gray-900 mb-3">Votre panier (3)</h3>
                    <div class="space-y-3 max-h-80 overflow-y-auto">
                        <div class="flex items-center space-x-3">
                            <img
                                src="https://images.unsplash.com/photo-1555617981-dac3880eac6e?auto=format&fit=crop&w=200&q=80"
                                alt="Carte mère Dell OptiPlex"
                                class="w-16 h-16 object-cover rounded"
                            />
                            <div class="flex-1">
                                <h4 class="text-sm font-medium">Carte Mère Dell OptiPlex</h4>
                                <p class="text-xs text-gray-500">PC Bureau | Qté : 1</p>
                                <p class="text-sm font-medium">149,00 €</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <img
                                src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=200&q=80"
                                alt="Carte mère TV Samsung"
                                class="w-16 h-16 object-cover rounded"
                            />
                            <div class="flex-1">
                                <h4 class="text-sm font-medium">Carte Mère TV Samsung 55"</h4>
                                <p class="text-xs text-gray-500">TV LED/QLED | Qté : 1</p>
                                <p class="text-sm font-medium">119,00 €</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <img
                                src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=200&q=80"
                                alt="PC Portable Lenovo ThinkPad"
                                class="w-16 h-16 object-cover rounded"
                            />
                            <div class="flex-1">
                                <h4 class="text-sm font-medium">Ordinateur Portable Lenovo</h4>
                                <p class="text-xs text-gray-500">Série Pro | Qté : 1</p>
                                <p class="text-sm font-medium">799,00 €</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <div class="flex justify-between mb-3">
                            <span class="text-sm text-gray-600">Sous-total</span>
                            <span class="text-sm font-medium">1 067,00 €</span>
                        </div>
                        <a
                            href="#"
                            class="block w-full py-2 px-4 bg-primary text-white text-center font-medium rounded-button hover:bg-primary/90 transition-colors"
                        >
                            Commander
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Toggle -->
            <button
                id="mobileMenuToggle"
                class="md:hidden w-10 h-10 flex items-center justify-center text-gray-700"
            >
                <i class="ri-menu-line text-2xl"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-100">
        <div class="container mx-auto px-4 py-3 space-y-2">
            <a href="#" class="block py-2 text-gray-900 font-medium">Accueil</a>
            <a href="#categories" class="block py-2 text-gray-900 font-medium">Catégories</a>
            <a href="#illustration-hardware" class="block py-2 text-gray-900 font-medium">Illustration</a>
            <a href="#produits" class="block py-2 text-gray-900 font-medium">Produits</a>
        </div>
    </div>
</header>

<!-- Hero Section -->
<section class="hero-section relative">
    <div class="container mx-auto px-4 py-24 md:py-32 w-full">
        <div class="max-w-lg">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Cartes Mères TV, PC Bureau & Électronique
            </h1>
            <p class="text-lg text-gray-700 mb-8">
                Cartes mères de remplacement pour télévisions (Samsung, LG, Sony) et ordinateurs (Dell, HP, Lenovo, ASUS), ainsi que des appareils électroniques complets.
            </p>
            <div class="flex flex-wrap gap-4">
                <a
                    href="{{ route('chips.index') }}"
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

<!-- Section Illustration : Cartes Mères TV, PC Bureau & Appareils -->
<section id="illustration-hardware" class="py-16 bg-white border-b border-gray-100">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto text-center mb-12">
            <span class="inline-block text-xs font-semibold uppercase tracking-wider text-primary bg-primary/10 px-3 py-1 rounded-full mb-3">
                Galerie d'illustration matérielle
            </span>
            <h2 class="text-3xl font-bold mb-3">
                Cartes Mères de Télévisions, PC Bureau & Appareils
            </h2>
            <p class="text-gray-600">
                Exemples visuels de cartes mères électroniques, cartes de gestion vidéo TV et appareils informatiques ou mobiles.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Grande illustration principale : Carte mère électronique -->
            <div class="lg:col-span-7 rounded-xl overflow-hidden border border-gray-200 bg-gray-900 relative group min-h-[340px]">
                <img
                    src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1400&q=80"
                    alt="Carte mère électronique et circuits imprimés"
                    class="w-full h-full object-cover opacity-90 transition-transform duration-500 group-hover:scale-105"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent flex items-end p-6 md:p-8">
                    <div class="text-white">
                        <p class="text-xs uppercase tracking-wider text-indigo-300 font-semibold mb-1">
                            Samsung • LG • Sony • Dell • HP • Lenovo • ASUS
                        </p>
                        <h3 class="text-xl md:text-2xl font-bold mb-1">
                            Cartes Mères TV & Ordinateurs de Bureau
                        </h3>
                        <p class="text-sm text-gray-200">
                            Circuits principaux de traitement vidéo, alimentation, connectique HDMI/USB et gestion système.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Colonne latérale : Autres cartes mères et appareils électroniques -->
            <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6">
                <div class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center group">
                    <img
                        src="https://images.unsplash.com/photo-1555617981-dac3880eac6e?auto=format&fit=crop&w=600&q=80"
                        alt="Carte mère PC de bureau et connecteurs"
                        class="w-full sm:w-44 h-44 object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-900 mb-1">Cartes Mères PC Bureau</h4>
                        <p class="text-sm text-gray-600">
                            Compatibles Dell, HP, Lenovo et ASUS pour tours et postes fixes.
                        </p>
                    </div>
                </div>

                <div class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center group">
                    <img
                        src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=600&q=80"
                        alt="Ordinateur portable et poste informatique"
                        class="w-full sm:w-44 h-44 object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-900 mb-1">Ordinateurs Portables & Fixes</h4>
                        <p class="text-sm text-gray-600">
                            Machines complètes Dell, HP, Lenovo et ASUS pour bureautique et création.
                        </p>
                    </div>
                </div>

                <div class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center group">
                    <img
                        src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&q=80"
                        alt="Télévision, écran et appareil électronique connecté"
                        class="w-full sm:w-44 h-44 object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-900 mb-1">Télévisions & Appareils Connectés</h4>
                        <p class="text-sm text-gray-600">
                            Cartes mères et appareils pour marques Samsung, LG et Sony.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section (Marques TV & Ordinateurs) -->
<section id="categories" class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Marques TV & Ordinateurs</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="#produits" class="group">
                <div class="relative overflow-hidden rounded-lg aspect-[3/4]">
                    <img
                        src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80"
                        alt="Cartes mères TV Samsung, LG, Sony"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent flex items-end p-6">
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-1">Cartes Mères TV</h3>
                            <p class="text-white/85 text-sm">Samsung • LG • Sony</p>
                        </div>
                    </div>
                </div>
            </a>

            <a href="#produits" class="group">
                <div class="relative overflow-hidden rounded-lg aspect-[3/4]">
                    <img
                        src="https://images.unsplash.com/photo-1555617981-dac3880eac6e?auto=format&fit=crop&w=600&q=80"
                        alt="Cartes mères PC bureau Dell, HP, Lenovo, ASUS"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent flex items-end p-6">
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-1">Cartes Mères PC</h3>
                            <p class="text-white/85 text-sm">Dell • HP • Lenovo • ASUS</p>
                        </div>
                    </div>
                </div>
            </a>

            <a href="#produits" class="group">
                <div class="relative overflow-hidden rounded-lg aspect-[3/4]">
                    <img
                        src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=600&q=80"
                        alt="Ordinateurs de bureau et portables"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent flex items-end p-6">
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-1">Ordinateurs</h3>
                            <p class="text-white/85 text-sm">Dell • HP • Lenovo • ASUS</p>
                        </div>
                    </div>
                </div>
            </a>

            <a href="#produits" class="group">
                <div class="relative overflow-hidden rounded-lg aspect-[3/4]">
                    <img
                        src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80"
                        alt="Télévisions et appareils audio/électroniques"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent flex items-end p-6">
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-1">TV & Électronique</h3>
                            <p class="text-white/85 text-sm">Samsung • LG • Sony</p>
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
                    TV (Samsung, LG, Sony)
                </button>
                <button class="px-4 py-1.5 text-gray-600 rounded-full text-sm font-medium hover:bg-white hover:shadow-sm transition">
                    PC (Dell, HP, Lenovo, ASUS)
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Product 1 -->
            <div class="group">
                <div class="relative overflow-hidden rounded-lg mb-4 bg-gray-100">
                    <span class="absolute top-3 left-3 bg-primary text-white text-xs px-2 py-1 rounded z-10">
                        TV Samsung
                    </span>
                    <img
                        src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80"
                        alt="Carte mère télévision Samsung"
                        class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105"
                    />
                </div>
                <h3 class="font-medium text-gray-900 mb-1">Carte Mère TV Samsung UHD</h3>
                <p class="text-sm text-gray-500 mb-2">Marque : Samsung • HDMI / Smart TV</p>
                <p class="text-gray-900 font-semibold">119,00 €</p>
            </div>

            <!-- Product 2 -->
            <div class="group">
                <div class="relative overflow-hidden rounded-lg mb-4 bg-gray-100">
                    <span class="absolute top-3 left-3 bg-amber-500 text-white text-xs px-2 py-1 rounded z-10">
                        TV LG & Sony
                    </span>
                    <img
                        src="https://images.unsplash.com/photo-1555617981-dac3880eac6e?auto=format&fit=crop&w=600&q=80"
                        alt="Carte mère télévision LG et Sony"
                        class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105"
                    />
                </div>
                <h3 class="font-medium text-gray-900 mb-1">Carte Mère TV LG / Sony</h3>
                <p class="text-sm text-gray-500 mb-2">Marques : LG • Sony • 4K / OLED</p>
                <p class="text-gray-900 font-semibold">129,00 €</p>
            </div>

            <!-- Product 3 -->
            <div class="group">
                <div class="relative overflow-hidden rounded-lg mb-4 bg-gray-100">
                    <img
                        src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=600&q=80"
                        alt="Ordinateur Dell, HP et Lenovo"
                        class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105"
                    />
                </div>
                <h3 class="font-medium text-gray-900 mb-1">PC Bureau & Portable Dell / HP</h3>
                <p class="text-sm text-gray-500 mb-2">Marques : Dell • HP • Lenovo</p>
                <p class="text-gray-900 font-semibold">649,00 €</p>
            </div>

            <!-- Product 4 -->
            <div class="group">
                <div class="relative overflow-hidden rounded-lg mb-4 bg-gray-100">
                    <img
                        src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&q=80"
                        alt="Station et appareil ASUS"
                        class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105"
                    />
                </div>
                <h3 class="font-medium text-gray-900 mb-1">Système & Carte Mère ASUS</h3>
                <p class="text-sm text-gray-500 mb-2">Marque : ASUS • PC & Électronique</p>
                <p class="text-gray-900 font-semibold">239,00 €</p>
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
