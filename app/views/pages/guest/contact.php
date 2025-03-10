
    <div class="custom-container mx-auto px-4 py-8 md:py-16">
        <div class="mb-12 text-center">
            <h1 class="text-3xl md:text-4xl font-bold mb-2">HealthPal</h1>
            <p class="text-lg text-gray-600">Ha az egészséged a legfontosabb.</p>
        </div>
        <div class="flex flex-col md:flex-row gap-12">
            <div class="w-full md:w-1/2">
                <h2 class="text-2xl md:text-3xl font-bold mb-6"><span class="custom-green">Kapcsolat</span></h2>
                <p class="mb-8 text-gray-700">Kérdésed van a szolgáltatásainkkal kapcsolatban? Írj nekünk és szakértőink hamarosan válaszolnak!</p>
                
                <form class="space-y-6">
                    <div>
                        <label for="name" class="block mb-2 font-medium">Név</label>
                        <input type="text" id="name" class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Teljes neved">
                    </div>
                    
                    <div>
                        <label for="email" class="block mb-2 font-medium">E-mail cím</label>
                        <input type="email" id="email" class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="email@példa.hu">
                    </div>
                    
                    <div>
                        <label for="subject" class="block mb-2 font-medium">Tárgy</label>
                        <input type="text" id="subject" class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Miben segíthetünk?">
                    </div>
                    
                    <div>
                        <label for="message" class="block mb-2 font-medium">Üzenet</label>
                        <textarea id="message" rows="5" class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Írd le kérdésed részletesen..."></textarea>
                    </div>
                    
                    <button type="submit" class="custom-bg-green hover:bg-green-700 text-white font-medium py-3 px-6 rounded-md transition duration-300">Üzenet küldése</button>
                </form>
            </div>

            <div class="w-full md:w-1/2 bg-white p-8 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold mb-6 custom-green">Elérhetőségeink</h2>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 custom-green" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-lg">Telefonszám</h3>
                            <p class="text-gray-600">+36 1 234 5678</p>
                            <p class="text-sm text-gray-500 mt-1">Hétköznapokon 9:00-17:00 között</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 custom-green" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-lg">E-mail</h3>
                            <p class="text-gray-600">info@healthpal.hu</p>
                            <p class="text-sm text-gray-500 mt-1">24 órán belül válaszolunk</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 custom-green" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-lg">Irodánk</h3>
                            <p class="text-gray-600">1052 Budapest, Egészség utca 123.</p>
                            <p class="text-sm text-gray-500 mt-1">Előzetes egyeztetés alapján személyes találkozó</p>
                        </div>
                    </div>
                </div>
                <div class="mt-12 bg-green-50 p-6 rounded-lg border border-green-100">
                    <h3 class="text-xl font-bold mb-4 custom-green">Gyakori kérdések</h3>
                    <p class="text-gray-700 mb-4">Nézd át gyakori kérdéseinket, lehet, hogy azonnal választ kapsz a kérdésedre!</p>
                    <a href="#" class="custom-bg-green hover:bg-green-700 text-white font-medium py-2 px-4 rounded inline-block transition duration-300">GYIK megtekintése</a>
                </div>
            </div>
        </div>
        <div class="mt-16 bg-green-800 text-white p-8 rounded-lg">
            <div class="flex flex-col md:flex-row items-center">
                <div class="w-full md:w-2/3 mb-6 md:mb-0">
                    <h2 class="text-2xl font-bold mb-4">Ügyfélszolgálatunk mindig rendelkezésedre áll</h2>
                    <p class="mb-4">A HealthPal Ügyfélszolgálat szakértői készséggel segítenek minden kérdésben, legyen szó alkalmazáshasználatról, előfizetésről vagy bármilyen egészségügyi kérdésről.</p>
                    <p>Célunk, hogy mindig a legjobb élményt nyújtsuk felhasználóinknak!</p>
                </div>
                <div class="w-full md:w-1/3 text-center md:text-right">
                    <a href="#" class="bg-white text-green-800 hover:bg-green-500 hover:text-white font-medium py-3 px-6 rounded-md inline-block transition duration-300">Kapcsolatfelvétel</a>
                </div>
            </div>
        </div>
    </div>
    <script src="public/js/contact.js"></script>