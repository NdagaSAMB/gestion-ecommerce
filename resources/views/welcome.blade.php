<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique Élégante - Votre Style Unique</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-800">

    <header class="bg-white shadow-md p-4 flex justify-between items-center fixed w-full top-0 z-10">
        <div class="text-2xl font-bold text-indigo-700">Votre Boutique</div>
        <nav>
            <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition duration-300">
                Se connecter
            </a>
            <a href="{{ route('register') }}" class="ml-4 px-4 py-2 border border-indigo-600 text-indigo-600 rounded-md hover:bg-indigo-50 transition duration-300">
                S'inscrire
            </a>
        </nav>
    </header>

    <section class="relative h-screen bg-cover bg-center" style="background-image: url('https://source.unsplash.com/1600x900/?fashion,model'); padding-top: 64px;">
        <div class="absolute inset-0 bg-black opacity-50"></div>
        <div class="relative z-0 flex items-center justify-center h-full text-white text-center p-4">
            <div>
                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-4">Découvrez l'Élégance Redéfinie</h1>
                <p class="text-xl md:text-2xl mb-8">Votre destination unique pour les dernières tendances en vêtements, chaussures et accessoires.</p>
                <a href="#products" class="px-8 py-3 bg-indigo-600 text-white text-lg rounded-full hover:bg-indigo-700 transition duration-300 shadow-lg transform hover:scale-105">
                    Commencer vos achats
                </a>
            </div>
        </div>
    </section>

    <section id="products" class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center mb-12 text-indigo-800">Nos Collections</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gray-50 rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition duration-300">
                    <img src="https://source.unsplash.com/800x600/?clothes,fashion" alt="Vêtements" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-semibold mb-2 text-indigo-700">Vêtements</h3>
                        <p class="text-gray-600 mb-4">Des tenues élégantes pour toutes les occasions, du décontracté au chic.</p>
                        <a href="#" class="inline-block bg-indigo-500 text-white px-5 py-2 rounded-md hover:bg-indigo-600 transition duration-300">Voir la collection</a>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition duration-300">
                    <img src="https://source.unsplash.com/800x600/?shoes,fashion" alt="Chaussures" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-semibold mb-2 text-indigo-700">Chaussures</h3>
                        <p class="text-gray-600 mb-4">Trouvez la paire parfaite pour compléter votre style.</p>
                        <a href="#" class="inline-block bg-indigo-500 text-white px-5 py-2 rounded-md hover:bg-indigo-600 transition duration-300">Voir la collection</a>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition duration-300">
                    <img src="https://source.unsplash.com/800x600/?accessories,fashion" alt="Accessoires" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-semibold mb-2 text-indigo-700">Accessoires</h3>
                        <p class="text-gray-600 mb-4">La touche finale pour sublimer chaque tenue.</p>
                        <a href="#" class="inline-block bg-indigo-500 text-white px-5 py-2 rounded-md hover:bg-indigo-600 transition duration-300">Voir la collection</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-indigo-700 text-white py-16 text-center">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold mb-4">Prêt à Affirmer Votre Style ?</h2>
            <p class="text-xl mb-8">Rejoignez notre communauté et accédez à des offres exclusives.</p>
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-indigo-700 text-lg font-bold rounded-full hover:bg-gray-200 transition duration-300 shadow-lg transform hover:scale-105">
                S'inscrire Maintenant
            </a>
        </div>
    </section>

    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; 2024 Votre Boutique. Tous droits réservés.</p>
            <div class="mt-4">
                <a href="#" class="text-gray-400 hover:text-white mx-2">Confidentialité</a>
                <span class="text-gray-500">|</span>
                <a href="#" class="text-gray-400 hover:text-white mx-2">Conditions</a>
            </div>
        </div>
    </footer>

</body>
</html>
