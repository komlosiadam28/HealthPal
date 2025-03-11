
<div class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <header class="mb-10">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center">
                        <img src="/teszt (3)/teszt (2)/gombfulop.png" class=" h-10 mr-2" alt="HealthPal logo">
                        HealthPal
                    </h1>
                    <p class="text-gray-600">Vércukorszint Követő Irányítópult</p>
                </div>
                <div class="flex items-center">
                    <div class="mr-4 bg-green-100 px-4 py-2 rounded-lg">
                        <p class="text-sm text-green-800">Utolsó ellenőrzés: <span id="lastChecked">N/A</span></p>
                    </div>
                    <button class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-lg transition duration-300 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Adatok Exportálása
                    </button>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">Heti Vércukorszint</h2>
                    <div class="flex space-x-2">
                        <button class="text-green-600 hover:text-green-800 bg-green-100 hover:bg-green-200 px-3 py-1 rounded-md text-sm transition duration-300">
                            Hét
                        </button>
                        <button class="text-gray-600 hover:text-green-800 hover:bg-green-100 px-3 py-1 rounded-md text-sm transition duration-300">
                            Hónap
                        </button>
                        <button class="text-gray-600 hover:text-green-800 hover:bg-green-100 px-3 py-1 rounded-md text-sm transition duration-300">
                            Év
                        </button>
                    </div>
                </div>
                <div class="relative h-64 md:h-80">
                    <canvas id="bsChart"></canvas>
                </div>
                <div class="mt-6 grid grid-cols-3 gap-4">
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Átlagos Vércukorszint</p>
                        <p class="text-xl font-semibold text-gray-800" id="avgBloodSugar">-</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Becsült A1C</p>
                        <p class="text-xl font-semibold text-gray-800" id="estimatedA1C">-</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Állapot</p>
                        <p class="text-xl font-semibold text-green-600" id="bsStatus">Normál</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Új Mérés Rögzítése</h2>
                <form id="bsForm" class="space-y-5">
                    <div>
                        <label for="bloodSugar" class="block text-sm font-medium text-gray-700 mb-1">Vércukorszint (mmol/L)</label>
                        <input type="number" id="bloodSugar" name="bloodSugar" step="0.1" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="6.7" required>
                    </div>
                    
                    <div>
                        <label for="readingTime" class="block text-sm font-medium text-gray-700 mb-1">Mérés Ideje</label>
                        <select id="readingTime" name="readingTime" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="fasting">Éhgyomri</option>
                            <option value="beforeBreakfast">Reggeli Előtt</option>
                            <option value="afterBreakfast">Reggeli Után (2ó)</option>
                            <option value="beforeLunch">Ebéd Előtt</option>
                            <option value="afterLunch">Ebéd Után (2ó)</option>
                            <option value="beforeDinner">Vacsora Előtt</option>
                            <option value="afterDinner">Vacsora Után (2ó)</option>
                            <option value="bedtime">Lefekvés Előtt</option>
                            <option value="night">Éjszaka</option>
                            <option value="other">Egyéb</option>
                        </select>
                    </div>

                    <div>
                        <label for="mealInfo" class="block text-sm font-medium text-gray-700 mb-1">Étkezési Információ</label>
                        <textarea id="mealInfo" name="mealInfo" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent custom-scrollbar" placeholder="Mit ettél? Szénhidrát becslés, ha ismert"></textarea>
                    </div>

                    <div>
                        <label for="insulinDose" class="block text-sm font-medium text-gray-700 mb-1">Inzulin Dózis (egység)</label>
                        <input type="number" id="insulinDose" name="insulinDose" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="0">
                    </div>

                    <div>
                        <label for="insulinType" class="block text-sm font-medium text-gray-700 mb-1">Inzulin Típus</label>
                        <select id="insulinType" name="insulinType" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="none">Nincs</option>
                            <option value="rapid">Gyors Hatású</option>
                            <option value="short">Rövid Hatású</option>
                            <option value="intermediate">Közepes Hatású</option>
                            <option value="long">Hosszú Hatású</option>
                            <option value="mixed">Kevert</option>
                        </select>
                    </div>

                    <div>
                        <label for="activity" class="block text-sm font-medium text-gray-700 mb-1">Fizikai Aktivitás</label>
                        <select id="activity" name="activity" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="none">Nincs</option>
                            <option value="light">Enyhe</option>
                            <option value="moderate">Közepes</option>
                            <option value="intense">Intenzív</option>
                        </select>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">További Megjegyzések</label>
                        <textarea id="notes" name="notes" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent custom-scrollbar" placeholder="Stressz, betegség, gyógyszerváltozás, stb."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-2 rounded-lg transition duration-300">
                        Mérés Mentése
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-8 bg-white p-6 rounded-xl shadow-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-800">Legutóbbi Mérések</h2>
                <button class="text-green-600 hover:text-green-800 text-sm font-medium">Összes Megtekintése</button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dátum & Idő</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Érték (mmol/L)</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Állapot</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Időszak</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Inzulin</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktivitás</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Műveletek</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="readingsTableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="public/js/vercukor.js">
