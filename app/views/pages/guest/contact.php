<div class="py-16 px-4 md:px-10 lg:px-20 bg-gradient-to-b from-white to-[#e6f3ef]">
    <div class="absolute top-0 right-0 -z-10 opacity-20 transform translate-x-1/4 -translate-y-1/4">
        
    </div>
    
    <div class="absolute top-20 left-20 bubble-animation delay-75">
        <div class="h-24 w-24 rounded-full bg-[#50c878]/20"></div>
    </div>
    <div class="absolute bottom-10 right-10 bubble-animation delay-150">
        <div class="h-16 w-16 rounded-full bg-[#1A5448]/20"></div>
    </div>

    <div class="container mx-auto">
        <div class="text-center mb-16 relative">
            <h1 class="text-4xl md:text-5xl font-bold mb-3 text-[#0A2C25]">
                <span class="text-[#1A5448]">Health</span>Pal
            </h1>
            <p class="text-lg text-gray-600 max-w-xl mx-auto">Ha az egészséged a legfontosabb.</p>
            <div class="mt-6 w-32 h-1 bg-gradient-to-r from-[#0A2C25] to-[#50c878] mx-auto rounded-full"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-16 relative">
            <div class="w-full bg-white rounded-2xl shadow-lg p-8 md:p-10 hover-scale transition duration-300">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 rounded-full bg-[#e6f3ef] flex items-center justify-center text-[#1A5448] mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold text-[#0A2C25]"><span class="text-[#1A5448]">Kapcsolat</span></h2>
                </div>
                
                <p class="mb-8 text-gray-700">Kérdésed van a szolgáltatásainkkal kapcsolatban? Írj nekünk és szakértőink hamarosan válaszolnak!</p>

                <form class="space-y-6" id="contactForm" novalidate>
                    <div class="group">
                        <label for="name" class="block mb-2 font-medium text-gray-800 group-hover:text-[#50c878] transition duration-300">Név<span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name"
                            class="w-full p-4 border-0 bg-gray-50 rounded-lg focus:outline-none focus:ring focus:ring-[#50c878]/30 shadow-sm transition-all duration-300 group-hover:bg-gray-100"
                            placeholder="Teljes neved" required>
                        <p class="text-red-500 text-sm mt-1 hidden" id="nameError">Kérjük, add meg a neved!</p>
                    </div>

                    <div class="group">
                        <label for="email" class="block mb-2 font-medium text-gray-800 group-hover:text-[#50c878] transition duration-300">E-mail cím<span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email"
                            class="w-full p-4 border-0 bg-gray-50 rounded-lg focus:outline-none focus:ring focus:ring-[#50c878]/30 shadow-sm transition-all duration-300 group-hover:bg-gray-100"
                            placeholder="email@példa.hu" required>
                        <p class="text-red-500 text-sm mt-1 hidden" id="emailError">Kérjük, add meg az érvényes e-mail címed!</p>
                    </div>

                    <div class="group">
                        <label for="subject" class="block mb-2 font-medium text-gray-800 group-hover:text-[#50c878] transition duration-300">Tárgy<span class="text-red-500">*</span></label>
                        <input type="text" id="subject" name="subject"
                            class="w-full p-4 border-0 bg-gray-50 rounded-lg focus:outline-none focus:ring focus:ring-[#50c878]/30 shadow-sm transition-all duration-300 group-hover:bg-gray-100"
                            placeholder="Miben segíthetünk?" required>
                        <p class="text-red-500 text-sm mt-1 hidden" id="subjectError">Kérjük, add meg az üzenet tárgyát!</p>
                    </div>
                   
                    <div class="group">
                        <label for="message" class="block mb-2 font-medium text-gray-800 group-hover:text-[#50c878] transition duration-300">Üzenet<span class="text-red-500">*</span></label>
                        <textarea id="message" name="message" rows="5"
                            class="w-full p-4 border-0 bg-gray-50 rounded-lg focus:outline-none focus:ring focus:ring-[#50c878]/30 shadow-sm transition-all duration-300 group-hover:bg-gray-100"
                            placeholder="Írd le kérdésed részletesen..." required></textarea>
                        <p class="text-red-500 text-sm mt-1 hidden" id="messageError">Kérjük, írd le az üzeneted!</p>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="bg-[#1A5448] text-white font-medium py-4 px-8 rounded-full transition duration-300 flex items-center justify-center w-full shadow-lg hover:shadow-xl transform hover:-translate-y-1 hover:bg-[#3da15f] pulse-animation">
                            <span>Üzenet küldése</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
            <div class="w-full flex flex-col gap-6">
                <div class="bg-white rounded-2xl shadow-lg p-8 md:p-10 hover-scale transition duration-300">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 rounded-full bg-[#e6f3ef] flex items-center justify-center text-[#1A5448] mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-[#1A5448]">Elérhetőségeink</h2>
                    </div>

                    <div class="space-y-8">
                        <div class="flex items-center space-x-5 hover:bg-gray-50 p-4 rounded-lg transition duration-300 transform hover:-translate-x-1">
                            <div class="bg-[#e6f3ef] p-4 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#1A5448]" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-medium text-lg">Telefonszám</h3>
                                <p class="text-gray-600 text-lg">+36 1 234 5678</p>
                                <p class="text-sm text-gray-500 mt-1">Hétköznapokon 9:00-17:00 között</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-5 hover:bg-gray-50 p-4 rounded-lg transition duration-300 transform hover:-translate-x-1">
                            <div class="bg-[#e6f3ef] p-4 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#1A5448]" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-medium text-lg">E-mail</h3>
                                <p class="text-gray-600 text-lg">info@healthpal.hu</p>
                                <p class="text-sm text-gray-500 mt-1">24 órán belül válaszolunk</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-5 hover:bg-gray-50 p-4 rounded-lg transition duration-300 transform hover:-translate-x-1">
                            <div class="bg-[#e6f3ef] p-4 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#1A5448]" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-medium text-lg">Irodánk</h3>
                                <p class="text-gray-600 text-lg">1052 Budapest, Egészség utca 123.</p>
                                <p class="text-sm text-gray-500 mt-1">Előzetes egyeztetés alapján személyes találkozó</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-8 hover-scale transition duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-xl font-bold mb-4 text-[#1A5448]">Gyakori kérdések</h3>
                            <p class="text-gray-700 mb-6">Nézd át gyakori kérdéseinket, lehet, hogy azonnal választ kapsz a kérdésedre!</p>
                        </div>
                        <div class="bg-[#e6f3ef] p-3 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#1A5448]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <a href="#"
                        class="mt-2 inline-flex items-center px-6 py-3 border border-[#1A5448] text-[#1A5448] rounded-full hover:bg-[#1A5448] hover:text-white transition-all duration-300 font-medium group">
                        <span>GYIK megtekintése</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="mt-16 neo-gradient rounded-3xl overflow-hidden shadow-2xl relative">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-16 -mb-16"></div>
            
            <div class="flex flex-col md:flex-row items-center justify-between relative z-10 p-10 bg-[#0A2C25]">
                <div class="w-full md:w-2/3 mb-8 md:mb-0">
                    <h2 class="text-2xl md:text-3xl font-bold mb-4 text-white">Ügyfélszolgálatunk mindig rendelkezésedre áll</h2>
                    <p class="mb-4 text-gray-100 md:pr-10">A HealthPal Ügyfélszolgálat szakértői készséggel segítenek minden kérdésben, legyen szó alkalmazáshasználatról, előfizetésről vagy bármilyen egészségügyi kérdésről.</p>
                    <p class="text-gray-100">Célunk, hogy mindig a legjobb élményt nyújtsuk felhasználóinknak!</p>
                </div>
                <div class="w-full md:w-1/3 text-center md:text-right">
                    <div class="flex items-center mb-4 md:justify-end">
                        <img src="public/images/gombfulop.webp" alt="Fülöp" class="w-12 h-12 object-contain mr-3" />
                        <p class="text-sm text-white italic">"Bármilyen kérdésben szívesen segítünk!"</p>
                    </div>
                    <a href="/kapcsolat"
                        class="inline-flex items-center bg-white text-[#1A5448] hover:bg-opacity-90 font-medium py-4 px-8 rounded-full transition duration-300 shadow-lg transform hover:-translate-y-1">
                        <span>Kapcsolatfelvétel</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="public/js/contact.js"></script>