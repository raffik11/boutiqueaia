<?php
// // Connexion à la base de données
// $host = 'localhost';
// $db   = 'boutique_aia';
// $user = 'root';
// $pass = '';
// $charset = 'utf8mb4';

// $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
// try {
//      $pdo = new PDO($dsn, $user, $pass);
// } catch (\PDOException $e) {
//      die("Erreur de connexion : " . $e->getMessage());
// }

// // Récupération du produit
// $stmt = $pdo->query("SELECT * FROM produits LIMIT 1");
// $produit = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AIA | Savonnerie Organique de Luxe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script> <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;1,600&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'soft-cream': '#FDFBF7',
                        'soft-sage': '#A3B18A',
                        'soft-terracotta': '#E9C46A',
                        'deep-olive': '#344E41',
                    },
                    fontFamily: {
                        'sans': ['Plus Jakarta Sans', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .reveal { transition: all 0.8s ease-out; opacity: 0; transform: translateY(20px); }
        .reveal.active { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="bg-soft-cream text-deep-olive font-sans selection:bg-soft-sage selection:text-white">

    <nav class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-[90%] max-w-4xl">
        <div class="glass rounded-full px-8 py-4 flex justify-between items-center shadow-lg">
            <a href="#" class="text-2xl font-serif font-bold tracking-tighter text-deep-olive">Savon AIA<span class="text-soft-sage"> Naturel </span>.</a>
            <div class="hidden md:flex space-x-8 text-xs uppercase tracking-[0.2em] font-semibold">
                <a href="#collection" class="hover:text-soft-sage transition">Collection</a>
                <a href="#rituel" class="hover:text-soft-sage transition">Le Rituel</a>
                <a href="#engagement" class="hover:text-soft-sage transition">Engagement</a>
            </div>
            <button class="relative group">
                <i data-lucide="shopping-bag" class="w-5 h-5 group-hover:text-soft-sage transition"></i>
                <span id="cart-count" class="absolute -top-2 -right-2 bg-soft-sage text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold">0</span>
            </button>
        </div>
    </nav>

    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="dreamina-2026-03-06-1443-En vous basant sur les images de référen....jpeg?auto=format&fit=crop&q=80&w=2000" 
                 class="w-full h-full object-cover scale-105" alt="AIA Hero">
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-soft-cream/20 to-soft-cream"></div>
        </div>
        
        <div class="relative z-10 text-center px-6 reveal active">
            <span class="inline-block px-4 py-1 border border-deep-olive/20 rounded-full text-[10px] uppercase tracking-[0.3em] mb-6 bg-white/30 backdrop-blur-sm">Saponification à froid</span>
            <h1 class="text-6xl md:text-8xl font-serif mb-8 leading-[1.1]">La pureté par<br><span class="italic font-light">le végétal.</span></h1>
            <p class="max-w-md mx-auto text-lg opacity-80 mb-10 font-light">Une expérience sensorielle brute, conçue pour magnifier votre grain de peau au quotidien.</p>
            <a href="#collection" class="bg-deep-olive text-white px-10 py-5 rounded-full text-xs uppercase tracking-widest hover:bg-soft-sage transition-all shadow-2xl hover:-translate-y-1 inline-block">Découvrir la gamme</a>
        </div>
    </section>

    <section id="collection" class="py-32 px-6 max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-8">
            <div class="reveal">
                <h2 class="text-4xl md:text-5xl font-serif mb-4">Notre Collection</h2>
                <p class="text-soft-sage uppercase tracking-widest text-xs font-bold font-sans">Sélectionnée pour vos besoins</p>
            </div>
            <div class="flex gap-4 reveal">
                <button onclick="filterProducts('all')" class="text-xs uppercase font-bold border-b-2 border-deep-olive pb-1">Tous</button>
                <button onclick="filterProducts('visage')" class="text-xs uppercase font-bold opacity-40 hover:opacity-100 transition pb-1">Visage</button>
                <button onclick="filterProducts('corps')" class="text-xs uppercase font-bold opacity-40 hover:opacity-100 transition pb-1">Corps</button>
            </div>
        </div>

        <div id="product-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">
            </div>
    </section>
<section class="py-24 bg-white">
    <div class="max-w-5xl mx-auto px-6">
        <div class="text-center mb-16 reveal">
            <h3 class="text-4xl font-serif mb-4 text-deep-olive">Une Formulation Honnête</h3>
            <p class="text-soft-sage font-bold uppercase tracking-widest text-[10px]">Ce que nous mettons dedans (et ce que nous laissons dehors)</p>
        </div>

        <div class="grid md:grid-cols-2 gap-12">
            <div class="p-10 rounded-[2rem] bg-soft-cream border border-soft-sage/20 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mb-6 shadow-inner">
                    <i data-lucide="shield-check" class="text-soft-sage"></i>
                </div>
                <h4 class="text-xl font-serif mb-4 uppercase tracking-tighter">0% Huiles Essentielles</h4>
                <p class="text-sm leading-relaxed opacity-70">
                    Nous avons fait le choix de la **neutralité absolue**. Sans huiles essentielles, le savon AIA est parfaitement adapté aux peaux les plus fragiles, aux nourrissons et aux futures mamans. Pas d'allergènes cachés, juste la puissance brute des extraits botaniques.
                </p>
            </div>

            <div class="p-10 rounded-[2rem] bg-soft-cream border border-soft-sage/20 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mb-6 shadow-inner">
                    <i data-lucide="test-tube-2" class="text-soft-sage"></i>
                </div>
                <h4 class="text-xl font-serif mb-4 uppercase tracking-tighter">La Magie de la Soude</h4>
                <p class="text-sm leading-relaxed opacity-70">
                    Bien que la soude caustique soit nécessaire à la création du savon, elle **disparaît totalement** lors de la réaction chimique. Ce qu'il reste ? Un savon "surgras", naturellement riche en glycérine hydratante, qui nettoie sans jamais agresser votre film hydrolipidique.
                </p>
            </div>
        </div>

        <div class="mt-16 p-8 bg-deep-olive text-white rounded-[2rem] reveal">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="text-center md:text-left">
                    <p class="text-xs uppercase tracking-[0.3em] opacity-60 mb-2">Certifié par la nature</p>
                    <h5 class="text-2xl font-serif">Ingrédients 99% d'origine Biologique</h5>
                </div>
                <div class="flex flex-wrap justify-center gap-6">
                    <span class="px-4 py-2 border border-white/20 rounded-full text-[10px] uppercase">Huile de Coco </span>
                    <span class="px-4 py-2 border border-white/20 rounded-full text-[10px] uppercase">Huile d'Olive </span>
                    <span class="px-4 py-2 border border-white/20 rounded-full text-[10px] uppercase">Curcuma Bio</span>
                    <span class="px-4 py-2 border border-white/20 rounded-full text-[10px] uppercase">Beurre de Karité </span>
                </div>
            </div>
        </div>
    </div>
</section>

    <section id="engagement" class="py-24 bg-white/40">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-20 items-center">
            <div class="relative reveal">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-soft-terracotta/20 rounded-full blur-3xl"></div>
                <img src="dreamina-2026-03-06-1961-Le savon est la pièce maîtresse sur une ....jpeg?auto=format&fit=crop&q=80&w=1000" 
                     class="rounded-[2.5rem] shadow-2xl relative z-10" alt="Ingrédients AIA">
            </div>
            <div class="reveal">
                <h3 class="text-4xl font-serif mb-6 leading-tight">Bio par essence,<br>Vrai par conscience.</h3>
                <p class="text-lg opacity-70 mb-8 font-light leading-relaxed">Chaque savon AIA est un équilibre parfait entre des actifs botaniques puissants et une méthode ancestrale qui respecte la structure moléculaire des huiles.</p>
                <div class="grid grid-cols-2 gap-8 text-sm uppercase tracking-widest font-bold">
                    <div class="flex items-center gap-3"><i data-lucide="leaf" class="w-4 h-4 text-soft-sage"></i> 100% Vegan</div>
                    <div class="flex items-center gap-3"><i data-lucide="droplets" class="w-4 h-4 text-soft-sage"></i> Sans Huile de Palme</div>
                    <div class="flex items-center gap-3"><i data-lucide="package" class="w-4 h-4 text-soft-sage"></i> Biodégradable</div>
                    <div class="flex items-center gap-3"><i data-lucide="heart" class="w-4 h-4 text-soft-sage"></i> Cruelty Free</div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-20 px-6 text-center border-t border-deep-olive/5">
        <p class="font-serif text-2xl mb-8">AIA</p>
        <div class="flex justify-center gap-8 mb-12 opacity-50 text-xs uppercase tracking-widest">
            <a href="#">Instagram</a>
            <a href="#">Journal</a>
            <a href="#">Mentions</a>
        </div>
        <p class="text-[10px] opacity-30 uppercase tracking-[0.5em]">&copy; 2026 AIA Savonnerie Artisanale</p>
    </footer>

    <script>
        // Initialisation des icônes
        lucide.createIcons();

        // Base de données dynamique (Simulant votre SQL)
        const products = [
            { id: 1, name: "Curcuma Éclat", category: "visage", price: 12.00, img: "dreamina-2026-03-06-4102-Le savon est présenté dans une compositi....jpeg?auto=format&fit=crop&q=80&w=800", desc: "Anti-oxydant & Illuminateur" },
            { id: 2, name: "Coco Douceur", category: "corps", price: 9.50, img: "dreamina-2026-03-06-5150-Le savon est posé sur une surface en ard....jpeg?auto=format&fit=crop&q=80&w=800", desc: "Hydratation profonde & Apaisement" },
            { id: 3, name: "Olive Ancestrale", category: "corps", price: 9.50, img: "dreamina-2026-03-06-2010-En vous basant sur les images de référen....jpeg?auto=format&fit=crop&q=80&w=800", desc: "Soin protecteur quotidien" },
        ];

        let cartCount = 0;

        function displayProducts(filter = 'all') {
            const grid = document.getElementById('product-grid');
            grid.innerHTML = '';
            
            const filtered = filter === 'all' ? products : products.filter(p => p.category === filter);

            filtered.forEach(p => {
                grid.innerHTML += `
                    <div class="group reveal active">
                        <div class="relative overflow-hidden rounded-[2rem] aspect-[4/5] mb-6 bg-gray-100">
                            <img src="${p.img}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="${p.name}">
                            <button onclick="addToCart()" class="absolute bottom-6 left-1/2 -translate-x-1/2 bg-white text-deep-olive px-6 py-3 rounded-full text-[10px] uppercase font-bold tracking-widest opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 shadow-xl hover:bg-deep-olive hover:text-white">
                                Ajouter au panier
                            </button>
                        </div>
                        <div class="text-center">
                            <h4 class="text-xl font-serif mb-1">${p.name}</h4>
                            <p class="text-xs opacity-50 mb-3 uppercase tracking-tighter">${p.desc}</p>
                            <span class="text-sm font-bold text-soft-sage">${p.price.toFixed(2)} €</span>
                        </div>
                    </div>
                `;
            });
        }

        function addToCart() {
            cartCount++;
            document.getElementById('cart-count').innerText = cartCount;
            // Effet visuel simple
            const cartIcon = document.querySelector('nav i');
            cartIcon.classList.add('scale-125', 'text-soft-sage');
            setTimeout(() => cartIcon.classList.remove('scale-125', 'text-soft-sage'), 300);
        }

        function filterProducts(cat) {
            displayProducts(cat);
            // Gérer le style des boutons de filtre ici si besoin
        }

        // Animation au scroll
        const observerOptions = { threshold: 0.1 };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('active');
            });
        }, observerOptions);

        window.onload = () => {
            displayProducts();
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        };
    </script>
</body>
</html>