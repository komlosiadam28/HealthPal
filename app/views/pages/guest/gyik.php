<link rel="stylesheet" href="public/css/gyik.css">
<div class="py-16 bg-gradient-to-b from-gray-50 to-gray-100 min-h-screen transition-all duration-500">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="text-center animate-fade-in-down">
            <h1 class="text-4xl sm:text-5xl font-bold text-green-800 mb-4 relative inline-block">
                Gyakran Ismételt Kérdések
                <span
                    class="absolute bottom-0 left-0 w-full h-1 bg-green-600 transform scale-x-0 transition-transform duration-700 group-hover:scale-x-100 animate-expand"></span>
            </h1>

            <p class="text-center mb-16 max-w-3xl mx-auto text-lg text-gray-700 animate-fade-in">
                Kattints a kártyákra a kérdésekre adott válaszok megtekintéséhez. Az alábbi gyakori kérdések segítenek
                eligazodni a szolgáltatásainkkal kapcsolatban.
            </p>
        </div>
        <div class="max-w-xl mx-auto mb-12 transform hover:scale-105 transition-all duration-300">
            <div class="relative flex items-center">
                <input type="text" placeholder="Keresés a kérdések között..."
                    class="w-full py-3 px-4 pr-12 rounded-full border-2 border-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent shadow-md bg-white bg-opacity-90 transition-all duration-300"
                    id="faq-search">
                <span class="absolute right-4 text-green-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
            </div>
        </div>
        <div class="flex flex-wrap justify-center gap-3 mb-12 animate-fade-in">
            <button
                class="category-filter active py-2 px-4 rounded-full bg-green-700 text-white font-medium shadow-md hover:shadow-lg transform hover:-translate-y-1 transition-all duration-300"
                data-category="all">Összes</button>
            <button
                class="category-filter py-2 px-4 rounded-full bg-white text-green-700 font-medium shadow-md hover:shadow-lg transform hover:-translate-y-1 transition-all duration-300"
                data-category="data">Adatok</button>
            <button
                class="category-filter py-2 px-4 rounded-full bg-white text-green-700 font-medium shadow-md hover:shadow-lg transform hover:-translate-y-1 transition-all duration-300"
                data-category="features">Funkciók</button>
            <button
                class="category-filter py-2 px-4 rounded-full bg-white text-green-700 font-medium shadow-md hover:shadow-lg transform hover:-translate-y-1 transition-all duration-300"
                data-category="subscription">Előfizetés</button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12" id="faq-container">
            <div class="card-container h-[420px] transform hover:scale-100 transition-all duration-500" data-category="data">
                <div
                    class="card w-full h-full shadow-xl rounded-xl cursor-pointer hover:shadow-green-200 hover:shadow-2xl transition-all duration-500 group">
                    <div class="card-front bg-white rounded-xl overflow-hidden flex flex-col h-full relative">
                        <div class="w-full h-full relative overflow-hidden">
                            <img src="/public/images/achievement.jpeg" alt="Egészségügyi adatok"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-green-900 to-transparent opacity-80 flex items-center justify-center p-4 transition-opacity duration-300 group-hover:opacity-90">
                                <h3
                                    class="text-2xl font-bold text-white text-center drop-shadow-[0_2px_3px_rgba(0,0,0,0.5)] line-clamp-3">
                                    Hogyan kezeli rendszerünk az egészségügyi adataimat?</h3>
                            </div>
                        </div>
                        <div
                            class="absolute bottom-0 left-0 right-0 bg-white p-4 transition-all duration-300 group-hover:bg-green-50">
                            <p
                                class="text-gray-600 text-sm font-medium border-t border-gray-200 pt-2 text-center flex justify-center items-center gap-2">
                                <span>Kattints a válaszért</span>
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </p>
                        </div>
                    </div>
                    <div
                        class="card-back bg-gradient-to-br from-green-700 to-green-900 text-white rounded-xl p-8 h-full overflow-y-auto shadow-inner ">
                        <h3 class="text-2xl font-bold mb-6 text-center border-b border-green-500 pb-3">Adatkezelés</h3>
                        <div class="space-y-4">
                            <p class="text-lg">Minden egészségügyi adatot titkosítva tárolunk a legmagasabb biztonsági
                                szabványoknak megfelelően. Adatai kizárólag az Ön hozzájárulásával kerülhetnek
                                megosztásra az Ön által kiválasztott egészségügyi szakemberekkel.</p>
                            <p class="text-lg">A rendszer GDPR-kompatibilis, és bármikor kérheti adatai teljes törlését
                                vagy exportálását.</p>
                            <ul class="mt-4 space-y-2">
                                <li class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6 mr-2 text-green-300 flex-shrink-0" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span>End-to-end titkosítás</span>
                                </li>
                                <li class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6 mr-2 text-green-300 flex-shrink-0" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span>Bármikor visszavonható hozzáférés</span>
                                </li>
                            </ul>
                        </div>
                        <button
                            class="mt-6 px-4 py-2 bg-green-500 hover:bg-green-600 rounded-full text-white font-medium shadow-md w-full transition-all duration-300 flex items-center justify-center gap-2">
                            <span>Adatvédelmi szabályzat</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-container h-[420px] transform hover:scale-100 transition-all duration-500 animate-fade-in"
                data-category="features" data-delay="100">
                <div
                    class="card w-full h-full shadow-xl rounded-xl cursor-pointer hover:shadow-green-200 hover:shadow-2xl transition-all duration-500 group">
                    <div class="card-front bg-white rounded-xl overflow-hidden flex flex-col h-full relative">
                        <div class="w-full h-full relative overflow-hidden">
                            <img src="/public/images/achievement.jpeg" alt="Életmód követés"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-green-900 to-transparent opacity-80 flex items-center justify-center p-4 transition-opacity duration-300 group-hover:opacity-90">
                                <h3
                                    class="text-2xl font-bold text-white text-center drop-shadow-[0_2px_3px_rgba(0,0,0,0.5)] line-clamp-3">
                                    Milyen gyakran frissülnek az egészségügyi elemzések?</h3>
                            </div>
                        </div>
                        <div
                            class="absolute bottom-0 left-0 right-0 bg-white p-4 transition-all duration-300 group-hover:bg-green-50">
                            <p
                                class="text-gray-600 text-sm font-medium border-t border-gray-200 pt-2 text-center flex justify-center items-center gap-2">
                                <span>Kattints a válaszért</span>
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </p>
                        </div>
                    </div>
                    <div
                        class="card-back bg-gradient-to-br from-green-700 to-green-900 text-white rounded-xl p-8 h-full overflow-y-auto shadow-inner">
                        <h3 class="text-2xl font-bold mb-6 text-center border-b border-green-500 pb-3">Elemzések
                            frissítése</h3>
                        <div class="space-y-4">
                            <p class="text-lg">Az alapvető egészségügyi elemzések valós időben frissülnek, ahogy új
                                adatokat visz be a rendszerbe. A részletesebb, AI-alapú elemzések 24 órán belül
                                készülnek el és frissülnek.</p>
                            <p class="text-lg">Premium előfizetőink számára a komplex egészségügyi jelentések hetente
                                automatikusan generálódnak, részletes trendekkel és személyre szabott javaslatokkal.</p>
                            <div class="mt-4 p-4 bg-green-800 bg-opacity-50 rounded-lg border-2 border-green-500">
                                <h4 class="font-bold mb-2 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    Frissítések gyakorisága
                                </h4>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Alapadatok: Valós idejű</li>
                                    <li>AI elemzések: 24 órán belül</li>
                                    <li>Heti jelentések: Premium előfizetőknek</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-container h-[420px] transform hover:scale-100 transition-all duration-500 animate-fade-in"
                data-category="features" data-delay="200">
                <div
                    class="card w-full h-full shadow-xl rounded-xl cursor-pointer hover:shadow-green-200 hover:shadow-2xl transition-all duration-500 group">
                    <div class="card-front bg-white rounded-xl overflow-hidden flex flex-col h-full relative">
                        <div class="w-full h-full relative overflow-hidden">
                            <img src="/public/images/achievement.jpeg" alt="Menstruációs ciklus követés"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-green-900 to-transparent opacity-80 flex items-center justify-center p-4 transition-opacity duration-300 group-hover:opacity-90">
                                <h3
                                    class="text-2xl font-bold text-white text-center drop-shadow-[0_2px_3px_rgba(0,0,0,0.5)] line-clamp-3">
                                    Hogyan használhatom a cikluskövetőt?</h3>
                            </div>
                        </div>
                        <div
                            class="absolute bottom-0 left-0 right-0 bg-white p-4 transition-all duration-300 group-hover:bg-green-50">
                            <p
                                class="text-gray-600 text-sm font-medium border-t border-gray-200 pt-2 text-center flex justify-center items-center gap-2">
                                <span>Kattints a válaszért</span>
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </p>
                        </div>
                    </div>
                    <div
                        class="card-back bg-gradient-to-br from-green-700 to-green-900 text-white rounded-xl p-8 h-full overflow-y-auto shadow-inner">
                        <h3 class="text-2xl font-bold mb-6 text-center border-b border-green-500 pb-3">Cikluskövető
                            használata</h3>
                        <div class="space-y-4">
                            <p class="text-lg">A cikluskövető funkció elérhető a fő irányítópulton. Egyszerűen
                                rögzítheti a ciklusa kezdetét, tüneteit és hangulatát. A rendszer idővel tanulja az Ön
                                egyedi mintázatait.</p>
                            <p class="text-lg">A prediktív algoritmus segít előre jelezni a következő ciklusát,
                                termékeny időszakát, és személyre szabott tippeket kínál a tünetek kezelésére.</p>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-container h-[420px] transform hover:scale-100 transition-all duration-500 animate-fade-in"
                data-category="data" data-delay="300">
                <div
                    class="card w-full h-full shadow-xl rounded-xl cursor-pointer hover:shadow-green-200 hover:shadow-2xl transition-all duration-500 group">
                    <div class="card-front bg-white rounded-xl overflow-hidden flex flex-col h-full relative">
                        <div class="w-full h-full relative overflow-hidden">
                            <img src="/public/images/achievement.jpeg" alt="Orvosi konzultáció"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-green-900 to-transparent opacity-80 flex items-center justify-center p-4 transition-opacity duration-300 group-hover:opacity-90">
                                <h3
                                    class="text-2xl font-bold text-white text-center drop-shadow-[0_2px_3px_rgba(0,0,0,0.5)] line-clamp-3">
                                    Hogyan oszthatok meg adatokat az orvosommal?</h3>
                            </div>
                        </div>
                        <div
                            class="absolute bottom-0 left-0 right-0 bg-white p-4 transition-all duration-300 group-hover:bg-green-50">
                            <p
                                class="text-gray-600 text-sm font-medium border-t border-gray-200 pt-2 text-center flex justify-center items-center gap-2">
                                <span>Kattints a válaszért</span>
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </p>
                        </div>
                    </div>
                    <div
                        class="card-back bg-gradient-to-br from-green-700 to-green-900 text-white rounded-xl p-8 h-full overflow-y-auto shadow-inner">
                        <h3 class="text-2xl font-bold mb-6 text-center border-b border-green-500 pb-3">Adatmegosztás
                            orvosokkal</h3>
                        <div class="space-y-4">
                            <p class="text-lg">A "Megosztás" gombra kattintva egyedileg beállíthatja, mely adatokat
                                szeretné megosztani. Létrehozhat időkorlátozott hozzáférést vagy állandó kapcsolatot az
                                egészségügyi szakemberrel.</p>
                            <p class="text-lg">Az orvosa egyedi jelentést kap a megosztott adatokról, és jegyzeteket
                                fűzhet hozzá, amelyeket azonnal láthat az alkalmazásban.</p>
                            <div class="mt-4 p-3 bg-green-800 bg-opacity-40 rounded-lg flex items-center border-2 border-green-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-3 text-green-300" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <span>Az adatmegosztás mindig biztonságos, titkosított csatornán keresztül
                                    történik.</span>
                            </div>
                        </div>
                        <button
                            class="mt-6 px-4 py-2 bg-green-500 hover:bg-green-600 rounded-full text-white font-medium shadow-md w-full transition-all duration-300">Útmutató
                            megtekintése</button>
                    </div>
                </div>
            </div>
            <div class="card-container h-[420px] transform hover:scale-100 transition-all duration-500 animate-fade-in"
                data-category="features" data-delay="400">
                <div
                    class="card w-full h-full shadow-xl rounded-xl cursor-pointer hover:shadow-green-200 hover:shadow-2xl transition-all duration-500 group">
                    <div class="card-front bg-white rounded-xl overflow-hidden flex flex-col h-full relative">
                        <div class="w-full h-full relative overflow-hidden">
                            <img src="/public/images/achievement.jpeg" alt="Diéta követés"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-green-900 to-transparent opacity-80 flex items-center justify-center p-4 transition-opacity duration-300 group-hover:opacity-90">
                                <h3
                                    class="text-2xl font-bold text-white text-center drop-shadow-[0_2px_3px_rgba(0,0,0,0.5)] line-clamp-3">
                                    Támogatja a rendszer az egyéni étkezési terveket?</h3>
                            </div>
                        </div>
                        <div
                            class="absolute bottom-0 left-0 right-0 bg-white p-4 transition-all duration-300 group-hover:bg-green-50">
                            <p
                                class="text-gray-600 text-sm font-medium border-t border-gray-200 pt-2 text-center flex justify-center items-center gap-2">
                                <span>Kattints a válaszért</span>
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </p>
                        </div>
                    </div>
                    <div
                        class="card-back bg-gradient-to-br from-green-700 to-green-900 text-white rounded-xl p-8 h-full overflow-y-auto shadow-inner">
                        <h3 class="text-2xl font-bold mb-6 text-center border-b border-green-500 pb-3">Egyéni étkezési
                            tervek</h3>
                        <div class="space-y-4">
                            <p class="text-lg">Igen, a rendszer támogatja az egyéni étkezési preferenciákat és diétákat,
                                beleértve a ketogén, paleo, vegetáriánus, vegán és allergiákra figyelő étrendeket is.
                            </p>
                            <p class="text-lg">Az AI alapú étkezési javaslatrendszer figyelembe veszi az Ön céljait,
                                étkezési előzményeit és egészségügyi adatait a személyre szabott ajánlások készítésekor.
                            </p>
                            <div class="grid grid-cols-2 gap-3 mt-4">
                                <div class="flex flex-col items-center p-3 bg-green-800 bg-opacity-40 rounded-lg border-2 border-green-500">
                                    <span class="text-xl font-bold">25+</span>
                                    <span class="text-sm">Támogatott diéta</span>
                                </div>
                                <div class="flex flex-col items-center p-3 bg-green-800 bg-opacity-40 rounded-lg border-2 border-green-500">
                                    <span class="text-xl font-bold">1000+</span>
                                    <span class="text-sm text-center">Étel az adatbázisban</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-container h-[420px] transform hover:scale-100 transition-all duration-500 animate-fade-in"
                data-category="subscription" data-delay="500">
                <div
                    class="card w-full h-full shadow-xl rounded-xl cursor-pointer hover:shadow-green-200 hover:shadow-2xl transition-all duration-500 group">
                    <div class="card-front bg-white rounded-xl overflow-hidden flex flex-col h-full relative">
                        <div class="w-full h-full relative overflow-hidden">
                            <img src="/public/images/achievement.jpeg" alt="Előfizetés"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-green-900 to-transparent opacity-80 flex items-center justify-center p-4 transition-opacity duration-300 group-hover:opacity-90">
                                <h3
                                    class="text-2xl font-bold text-white text-center drop-shadow-[0_2px_3px_rgba(0,0,0,0.5)] line-clamp-3">
                                    Mik a különbségek az ingyenes és prémium verzió között?</h3>
                            </div>
                        </div>
                        <div
                            class="absolute bottom-0 left-0 right-0 bg-white p-4 transition-all duration-300 group-hover:bg-green-50">
                            <p
                                class="text-gray-600 text-sm font-medium border-t border-gray-200 pt-2 text-center flex justify-center items-center gap-2">
                                <span>Kattints a válaszért</span>
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </p>
                        </div>
                    </div>
                    <div
                        class="card-back bg-gradient-to-br from-green-700 to-green-900 text-white rounded-xl p-8 h-full overflow-y-auto shadow-inner">
                        <h3 class="text-2xl font-bold mb-6 text-center border-b border-green-500 pb-3">Egyéni étkezési
                            tervek</h3>
                        <div class="space-y-4">
                            <p class="text-lg">Amíg  az ingyenes verzióban a jelenlegi kiadásban csak a három naplózási rendszer érhető el, addig a prémium funkciók a jövőben olyan dolgokkal fognak gazdagodni, mint beépített AI  funkciók, vagy shzemélyre szabott tornagyakorlatok ajánlása.
                            </p>
                            <p class="text-lg">Az AI alapú étkezési javaslatrendszer figyelembe veszi az Ön céljait,
                                étkezési előzményeit és egészségügyi adatait a személyre szabott ajánlások készítésekor.
                                Fontos, hogy jelenleg a prémium funkciók egy, a rengeteg továbbfejlesztési ötleteink közül, melyek még kidolgozás alatt állnak.
                            </p>
                            <div class="grid grid-cols-2 gap-3 mt-4">
                                <div class="flex flex-col items-center p-3 bg-green-800 bg-opacity-40 rounded-lg">
                                    <span class="text-xl font-bold">4</span>
                                    <span class="text-sm">Már most meglevő, az egészséget szolgáló rendszer</span>
                                </div>
                                <div class="flex flex-col items-center p-3 bg-green-800 bg-opacity-40 rounded-lg">
                                    <span class="text-xl font-bold">20+</span>
                                    <span class="text-sm">Fejleshztés vagy kidolgozás alatt álló funkció.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <script src="public/js/gyik.js"></script>