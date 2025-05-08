<link rel="stylesheet" href="public/css/vernyomas.css">

<div class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="mb-4">
            <a href="/" class="inline-flex items-center text-green-600 hover:text-green-800 font-medium transition duration-300">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Vissza a főoldalra
            </a>
        </div>
        
        <header class="mb-10">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center">
                        <img src="public/images/gombfulop.webp" class=" h-10 mr-2" alt="HealthPal logo">
                        HealthPal
                    </h1>
                    <p class="text-gray-600">Vérnyomásmérő</p>
                </div>
                <div class="flex items-center">
                    <div class="mr-4 bg-green-100 px-4 py-2 rounded-lg">
                        <p class="text-sm text-green-800">Utoljára ellenőrizve: <span id="lastChecked">N/A</span></p>
                    </div>
                    <button id="exportButton" class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-lg transition duration-300 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Adatok exportálása
                    </button>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
           
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md">
                <h2 class="font-bold">Heti Vérnyomás</h2>
                <div class="relative h-64 md:h-80">
                    <canvas id="bpChart"></canvas>
                </div>
                <div class="mt-6 grid grid-cols-3 gap-4">
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Átlagos szisztolés</p>
                        <p class="text-xl font-semibold text-gray-800" id="avgSystolic">-</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Átlagos diasztolésc</p>
                        <p class="text-xl font-semibold text-gray-800" id="avgDiastolic">-</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Vérnyomás Státusz</p>
                        <p class="text-xl font-semibold text-green-600" id="bpStatus">Normál</p>
                    </div>
                </div>
            </div>

        
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Új mérés felvétele</h2>
                <form id="bpForm" action="/vernyomasnaplo/vernyomasRogzites" method="POST" class="space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="systolic" class="block text-sm font-medium text-gray-700 mb-1">Szisztolés (mmHg)</label>
                            <input type="number" id="systolic" name="systolic" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="120" required>
                        </div>
                        <div>
                            <label for="diastolic" class="block text-sm font-medium text-gray-700 mb-1">Diasztolés (mmHg)</label>
                            <input type="number" id="diastolic" name="diastolic" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="80" required>
                        </div>
                    </div>

                    <div>
                        <label for="pulse" class="block text-sm font-medium text-gray-700 mb-1">Pluzus (bpm)</label>
                        <input type="number" id="pulse" name="pulse" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="72">
                    </div>

                    <div>
                        <label for="symptoms" class="block text-sm font-medium text-gray-700 mb-1">Tünetek</label>
                        <textarea id="symptoms" name="symptoms" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent custom-scrollbar" placeholder="Fejfájás, szédülés stb."></textarea>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Opcionális Jegyzetek</label>
                        <textarea id="notes" name="notes" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent custom-scrollbar" placeholder="Edzés, gyógyszeres kezelés stb. után."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-2 rounded-lg transition duration-300">
                        Mentés
                    </button>
                </form>
            </div>
        </div>

   
        <div class="mt-8 bg-white p-6 rounded-xl shadow-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-800">Rögzített Vérnyomások</h2>
                <button class="text-green-600 hover:text-green-800 text-sm font-medium">Összes megtekintése</button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dátum és idő</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Szisztolés</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diasztolés</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pulzus</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Státusz</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kezelés</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="readingsTableBody">
                       
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="public/js/vernyomasnaplo.js"></script>
    <script>
        // Adatok exportálása funkció
        document.getElementById('exportButton').addEventListener('click', function() {
            alert('hamarosan');
        });
    </script>
</div>