<link rel="stylesheet" href="public/css/ciklusnaplo.css">
<div class="bg-white min-h-screen  text-gray-800">
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <div class="flex items-center mb-8">
            <button id="backButton"
                class="flex items-center text-emerald-600 hover:text-emerald-800 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Vissza a főoldalra
            </button>
        </div>
        <div class="absolute top-20 left-20 bubble-animation delay-75">
            <div class="h-24 w-24 rounded-full bg-[#50c878]/20"></div>
        </div>
        <div class="absolute bottom-10 right-10 bubble-animation delay-150">
            <div class="h-16 w-16 rounded-full bg-[#1A5448]/20"></div>
        </div>
        <div class="absolute top-40 right-40 bubble-animation delay-300">
            <div class="h-12 w-12 rounded-full bg-[#0A2C25]/20"></div>
        </div>

        <div class="flex flex-col md:flex-row gap-8">

            <div class="w-full md:w-8/12 space-y-8">
                <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
                    <h1 class="text-3xl font-bold text-emerald-700 mb-6 flex items-center">
                        <img src="/erika.jpg" alt="Erika, a te támogató vizilovad." srcset=""
                            class="h-8 w-8 mr-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Ciklusnaplózó
                    </h1>


                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-600" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                Ciklus áttekintő
                            </h2>
                            <div class="flex items-center space-x-2 bg-gray-50 rounded-lg px-3 py-1">
                                <button id="prevMonth" class="p-2 rounded-full hover:bg-gray-200 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <span id="currentMonth" class="py-2 font-medium text-gray-700">2025 Március</span>
                                <button id="nextMonth" class="p-2 rounded-full hover:bg-gray-200 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="relative bg-gray-50 p-6 rounded-xl">
                            <div class="flex flex-wrap gap-4 mb-4">
                                <div class="flex items-center px-3 py-2 bg-white rounded-lg shadow-sm">
                                    <div class="w-3 h-3 rounded-full bg-rose-500 mr-2"></div>
                                    <span class="text-sm font-medium text-gray-700">Menstruáció</span>
                                </div>
                                <div class="flex items-center px-3 py-2 bg-white rounded-lg shadow-sm">
                                    <div class="w-3 h-3 rounded-full bg-purple-500 mr-2"></div>
                                    <span class="text-sm font-medium text-gray-700">Ovuláció</span>
                                </div>
                                <div class="flex items-center px-3 py-2 bg-white rounded-lg shadow-sm">
                                    <div class="w-3 h-3 rounded-full bg-amber-400 mr-2"></div>
                                    <span class="text-sm font-medium text-gray-700">Termékeny időszak</span>
                                </div>
                                <div class="flex items-center px-3 py-2 bg-white rounded-lg shadow-sm">
                                    <div class="w-3 h-3 rounded-full bg-blue-400 mr-2"></div>
                                    <span class="text-sm font-medium text-gray-700">Tünetek</span>
                                </div>
                            </div>

                            <div class="cycle-visual flex flex-wrap gap-2 py-4">
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Előrejelzés és statisztikák</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-emerald-50 p-4 rounded-lg">
                                <div class="flex justify-between items-center mb-2">
                                    <h3 class="font-medium text-emerald-800">Következő menstruáció</h3>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <p class="text-2xl font-bold text-emerald-700 mt-1">Március 17</p>
                                <p class="text-sm text-emerald-600">14 nap múlva</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <div class="flex justify-between items-center mb-2">
                                    <h3 class="font-medium text-purple-800">Átlagos ciklushossz</h3>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                </div>
                                <p class="text-2xl font-bold text-purple-700 mt-1">28 nap</p>
                                <p class="text-sm text-purple-600">Az elmúlt 6 hónap alapján</p>
                            </div>
                            <div class="bg-amber-50 p-4 rounded-lg">
                                <div class="flex justify-between items-center mb-2">
                                    <h3 class="font-medium text-amber-800">Következő termékeny időszak</h3>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <p class="text-2xl font-bold text-amber-700 mt-1">Márc. 7-12</p>
                                <p class="text-sm text-amber-600">4 nap múlva kezdődik</p>
                            </div>
                        </div>
                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <div>
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Tünetek gyakorisága</h2>
                            <div class="h-64">
                                <canvas id="symptomsChart"></canvas>
                            </div>
                        </div>


                        <div>
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Ciklushossz elemzés</h2>
                            <div class="h-64">
                                <canvas id="cycleChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="bg-white rounded-xl custom-shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-gray-800">Hangulat és energiaszint</h2>
                        <div class="text-sm text-gray-500">Utolsó 30 nap</div>
                    </div>

                    <div class="h-64">
                        <canvas id="moodChart"></canvas>
                    </div>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="font-medium text-blue-800 mb-2">Hangulatingadozások mintázata</h3>
                            <p class="text-sm text-gray-700">A menstruáció előtti héten gyakoribb a hangulatváltozás,
                                jellemzően 2-3 nappal a kezdet előtt éred el a mélypontot.</p>
                        </div>
                        <div class="bg-indigo-50 p-4 rounded-lg">
                            <h3 class="font-medium text-indigo-800 mb-2">Alvásminőség és hangulat</h3>
                            <p class="text-sm text-gray-700">A ciklus középső szakaszában általában jobb az
                                alvásminőséged, ami pozitív hatással van a hangulatodra is.</p>
                        </div>
                    </div>
                </div>
            </div>


            <div class="w-full md:w-4/12">
                <div class="sticky top-8">
                    <div class="bg-white rounded-xl custom-shadow p-6 mb-8">
                        <h2 class="text-xl font-semibold text-gray-800 mb-6">Adatok rögzítése</h2>
                        <form id="cycleForm" class="space-y-6">




                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="periodStart" class="block text-sm font-medium text-gray-700 mb-1">Vérzés
                                        kezdete</label>
                                    <input type="date" id="periodStart"
                                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none input-focus">
                                </div>
                                <div>
                                    <label for="periodEnd" class="block text-sm font-medium text-gray-700 mb-1">Vérzés
                                        vége</label>
                                    <input type="date" id="periodEnd"
                                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none input-focus">
                                </div>
                            </div>


                            <div>
                                <h3 class="text-l font-semibold text-gray-800 mb-6">Milyen napod volt?</h3>
                                <div>
                                    <label for="entryDate"
                                        class="block text-sm font-medium text-gray-700 mb-1">Dátum</label>
                                    <input type="date" id="entryDate"
                                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none input-focus"
                                        value="2025-03-03">
                                </div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ciklus állapot</label>
                                <div class="grid grid-cols-2 gap-3 mt-1">
                                    <div>
                                        <input type="checkbox" id="isPeriod" class="hidden peer">
                                        <label for="isPeriod"
                                            class="flex items-center justify-center p-3 rounded-lg border border-gray-300 cursor-pointer transition-all peer-checked:bg-rose-100 peer-checked:border-rose-400 peer-checked:text-rose-700 hover:bg-gray-50">
                                            Menstruáció
                                        </label>
                                    </div>
                                    <div>
                                        <select id="flowIntensity"
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none input-focus">
                                            <option value="">Vérzés erőssége</option>
                                            <option value="light">Enyhe</option>
                                            <option value="medium">Közepes</option>
                                            <option value="heavy">Erős</option>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Fájdalom erőssége</label>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-emerald-500">1</span>
                                    <input type="range" min="1" max="10" value="1" id="painLevel"
                                        class="w-2/3 accent-emerald-500">
                                    <span class="text-red-500">10</span>
                                </div>
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Hüvelyi folyás</label>
                                <select id="discharge"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none input-focus">
                                    <option value="">Válassz...</option>
                                    <option value="dry">Nincs vagy száraz</option>
                                    <option value="sticky">Ragadós, fehéres</option>
                                    <option value="creamy">Krémes, fehér</option>
                                    <option value="watery">Vizes, áttetsző</option>
                                    <option value="eggwhite">Tojásfehérje-szerű, nyúlós</option>
                                </select>
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tünetek</label>
                                <div class="grid grid-cols-2 gap-3 mt-1">
                                    <div>
                                        <input type="checkbox" id="cramps" class="hidden peer">
                                        <label for="cramps"
                                            class="flex items-center justify-center p-2 text-sm rounded-lg border border-gray-300 cursor-pointer transition-all peer-checked:bg-blue-100 peer-checked:border-blue-400 peer-checked:text-blue-700 hover:bg-gray-50">
                                            Görcsök
                                        </label>
                                    </div>
                                    <div>
                                        <input type="checkbox" id="headache" class="hidden peer">
                                        <label for="headache"
                                            class="flex items-center justify-center p-2 text-sm rounded-lg border border-gray-300 cursor-pointer transition-all peer-checked:bg-blue-100 peer-checked:border-blue-400 peer-checked:text-blue-700 hover:bg-gray-50">
                                            Fejfájás
                                        </label>
                                    </div>
                                    <div>
                                        <input type="checkbox" id="bloating" class="hidden peer">
                                        <label for="bloating"
                                            class="flex items-center justify-center p-2 text-sm rounded-lg border border-gray-300 cursor-pointer transition-all peer-checked:bg-blue-100 peer-checked:border-blue-400 peer-checked:text-blue-700 hover:bg-gray-50">
                                            Puffadás
                                        </label>
                                    </div>
                                    <div>
                                        <input type="checkbox" id="breastTenderness" class="hidden peer">
                                        <label for="breastTenderness"
                                            class="flex items-center justify-center p-2 text-sm rounded-lg border border-gray-300 cursor-pointer transition-all peer-checked:bg-blue-100 peer-checked:border-blue-400 peer-checked:text-blue-700 hover:bg-gray-50">
                                            Mellérzékenység
                                        </label>
                                    </div>
                                    <div>
                                        <input type="checkbox" id="acne" class="hidden peer">
                                        <label for="acne"
                                            class="flex items-center justify-center p-2 text-sm rounded-lg border border-gray-300 cursor-pointer transition-all peer-checked:bg-blue-100 peer-checked:border-blue-400 peer-checked:text-blue-700 hover:bg-gray-50">
                                            Pattanások
                                        </label>
                                    </div>
                                    <div>
                                        <input type="checkbox" id="fatigue" class="hidden peer">
                                        <label for="fatigue"
                                            class="flex items-center justify-center p-2 text-sm rounded-lg border border-gray-300 cursor-pointer transition-all peer-checked:bg-blue-100 peer-checked:border-blue-400 peer-checked:text-blue-700 hover:bg-gray-50">
                                            Fáradtság
                                        </label>
                                    </div>
                                </div>
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Hangulat</label>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-red-500">😔</span>
                                    <input type="range" min="1" max="5" value="3" id="mood"
                                        class="w-2/3 accent-emerald-500">
                                    <span class="text-emerald-500">😊</span>
                                </div>
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Energiaszint</label>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-red-500">🔋</span>
                                    <input type="range" min="1" max="5" value="3" id="energy"
                                        class="w-2/3 accent-emerald-500">
                                    <span class="text-emerald-500">⚡</span>
                                </div>
                            </div>


                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alvásminőség</label>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-red-500">😴</span>
                                    <input type="range" min="1" max="5" value="3" id="sleep"
                                        class="w-2/3 accent-emerald-500">
                                    <span class="text-emerald-500">💤</span>
                                </div>
                            </div>


                            <div>
                                <label for="notes"
                                    class="block text-sm font-medium text-gray-700 mb-1">Jegyzetek</label>
                                <textarea id="notes" rows="3"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none input-focus"
                                    placeholder="Egyéb megfigyelések..."></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                Adatok mentése
                            </button>
                        </form>
                    </div>


                    <div class="bg-white rounded-xl custom-shadow p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Személyre szabott elemzések</h2>

                        <div class="space-y-4">
                            <div class="p-3 bg-purple-50 rounded-lg">
                                <div class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5 text-purple-600 mt-0.5 mr-2 flex-shrink-0" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div>
                                        <h3 class="font-medium text-purple-800">Ciklustrend</h3>
                                        <p class="text-sm text-gray-700 mt-1">Az elmúlt 3 ciklusod rövidebb a
                                            korábbiakhoz képest (25-27 nap). Ez természetes változás lehet.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 bg-blue-50 rounded-lg">
                                <div class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <div>
                                        <h3 class="font-medium text-blue-800">Egészségi javaslat</h3>
                                        <p class="text-sm text-gray-700 mt-1">A menstruáció előtti fejfájások
                                            összefügghetnek a vízháztartással. Próbálj több vizet fogyasztani 5-7 nappal
                                            a menstruáció előtt.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 bg-emerald-50 rounded-lg">
                                <div class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5 text-emerald-600 mt-0.5 mr-2 flex-shrink-0" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    <div>
                                        <h3 class="font-medium text-emerald-800">Életmód mintázat</h3>
                                        <p class="text-sm text-gray-700 mt-1">Az adataid alapján az edzéseid termékeny
                                            időszakban hatékonyabbak. Érdemes lehet ehhez igazítani az intenzívebb
                                            edzéseidet.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="module" src="/public/js/ciklusnaplo.js"></script>

   
    <script type="module" src="/public/js/ciklusnaplo_tablazatok.js"></script>
    

  
      
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    </div>

