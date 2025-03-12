<link rel="stylesheet" href="public/css/registration.css">
<div class="bg-gradient-to-br from-gray-50 to-gray-100">

    <header class="sr-only">
        <h1>HealthPal - Regisztráció</h1>
    </header>

    <main class="container mx-auto px-4 py-8 md:py-16">
        <section class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-xl overflow-hidden max-w-6xl mx-auto border border-gray-200/30">
            <div class="flex flex-col md:flex-row">

                <div class="bg-gradient-to-b from-[#0A2C25] to-[#051A15] text-white p-8 md:w-2/5 flex flex-col items-center justify-center relative">
                    <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
                        <div class="absolute -top-10 -left-10 w-40 h-40 rounded-full bg-teal-500/10 blur-xl"></div>
                        <div class="absolute top-1/2 -right-20 w-60 h-60 rounded-full bg-teal-500/10 blur-xl"></div>
                        <div class="absolute -bottom-10 -left-10 w-40 h-40 rounded-full bg-teal-500/10 blur-xl"></div>
                    </div>
                    <h2 id="mentorGreeting" class="text-2xl md:text-3xl font-light mb-6 text-center relative z-10">
                        Szervusz! <br>Fülöp vagyok, <span class="font-bold">én fogok segíteni neked!</span>
                    </h2>

                    <div class="relative z-10">
                        <div class="w-48 h-48 md:w-64 md:h-64 rounded-full overflow-hidden ring-4 ring-[#0A2C25] ring-offset-4 ring-offset-[#051A15] shadow-2xl">
                            <img class="w-full h-full object-cover object-top" src="public/images/fulop-hero.webp" alt="Fülöp, a mentor">
                        </div>
                    </div>

                    <div class="mt-8 bg-white/5 backdrop-blur-lg p-5 rounded-2xl border border-white/10 shadow-xl relative z-10">
                        <p class="text-center text-lg">Kérlek regisztrálj fel az oldalra!</p>
                    </div>
                </div>
                <div class="p-6 md:p-10 md:w-3/5 bg-white backdrop-blur-sm text-gray-800">
                    <h1 class="text-2xl md:text-3xl font-bold mb-6 text-center md:text-left flex items-center gap-2">
                        <span class="inline-block w-2 h-8 bg-[#0A2C25]"></span>
                        Regisztráció
                    </h1>
                    <div class="w-full bg-gray-200 rounded-full h-1.5 mb-10 overflow-hidden">
                        <div class="bg-[#0A2C25] h-1.5 rounded-full transition-all duration-500" id="progressBar" style="width: 0%;"></div>
                    </div>
                    <form class="space-y-6" id="registrationForm" action="/regisztralas" method="POST">
                        <div class="question space-y-4" id="question1">
                            <div class="question space-y-4" id="question1">
                                <input type="text" id="username" name="username" required placeholder="Teljes Név:"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-50 text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition backdrop-blur-sm">

                                <input type="email" id="email" name="email" required placeholder="E-mail cím:"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-50 text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition backdrop-blur-sm">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <input type="text" id="birthday" name="birthday" required value="Mikor születtél?"
                                        class="px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition backdrop-blur-sm">

                                    <div class="relative">
                                        <select name="gender" id="gender" required
                                            class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition appearance-none backdrop-blur-sm">
                                            <option value="" selected disabled>Nem</option>
                                            <option value="female">Nő</option>
                                            <option value="male">Férfi</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <input type="password" id="password" name="password" required placeholder="Jelszó:"
                                        class="px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition backdrop-blur-sm">

                                    <input type="password" id="passwordConfirmation" name="passwordConfirmation" required placeholder="Jelszó megerősítése:"
                                        class="px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition backdrop-blur-sm">
                                </div>

                                <div class="flex justify-end mt-6">
                                    <button type="button" class="bg-[#0A2C25] hover:bg-[#0e382f] text-white font-medium py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-[#0A2C25]/20 hover:shadow-xl next-button flex items-center gap-2 group" data-next="question2">
                                        <span>Következő</span>
                                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="question space-y-4" id="question2" style="display: none;">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <input type="number" id="height" name="height" placeholder="Magasság (cm)"
                                        class="px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition backdrop-blur-sm">

                                    <input type="number" id="weight" name="weight" placeholder="Testsúly (kg)"
                                        class="px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition backdrop-blur-sm">
                                </div>

                                <div class="relative">
                                    <select name="exerciseFrequency" id="exerciseFrequency" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition appearance-none backdrop-blur-sm">
                                        <option value="" selected disabled>Napi aktivitási szint</option>
                                        <option value="never">Kevés (pl. ülő munkát végzek)</option>
                                        <option value="occasionally">Normál (pl. tanár vagyok)</option>
                                        <option value="regularly">Magas (pl. napi szinten sportolok)</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="relative">
                                    <select name="goal" id="goal" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition appearance-none backdrop-blur-sm">
                                        <option value="" selected disabled>Mit szeretnél elérni?</option>
                                        <option value="lose">Fogyni szeretnék</option>
                                        <option value="monitoring">Csak az egészségem szeretném nyomon követni</option>
                                        <option value="gain_weight">Tömeget szeretnék növelni</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="relative">
                                    <select name="allergy" id="allergy" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition appearance-none backdrop-blur-sm">
                                        <option value="" selected disabled>Van allergiád?</option>
                                        <option value="yes">Van</option>
                                        <option value="no">Nincs</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex justify-end mt-6">
                                    <button type="button" class="bg-[#0A2C25] hover:bg-[#0e382f] text-white font-medium py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-[#0A2C25]/20 hover:shadow-xl next-button flex items-center gap-2 group" data-next="question3">
                                        <span>Következő</span>
                                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="question space-y-4" id="question3" style="display: none;">
                                <div class="relative">
                                    <select id="medAllergies" name="medAllergies" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition appearance-none backdrop-blur-sm">
                                        <option value="" selected disabled>Van-e gyógyszer allergiád?</option>
                                        <option value="yes">Igen</option>
                                        <option value="no">Nem</option>
                                        <option value="not_sure">Nem tudom</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="relative">
                                    <select id="medications" name="medications" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition appearance-none backdrop-blur-sm">
                                        <option value="" selected disabled>Jelenleg szedsz-e gyógyszert?</option>
                                        <option value="yes">Igen</option>
                                        <option value="no">Nem</option>
                                        <option value="occasionally">Néha</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="relative">
                                    <select id="healthConditions" name="healthConditions" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition appearance-none backdrop-blur-sm">
                                        <option value="" selected disabled>Van-e egészségügyi problémád?</option>
                                        <option value="yes">Igen</option>
                                        <option value="no">Nem</option>
                                        <option value="previously">Korábban volt</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="relative">
                                    <select id="chronicDisease" name="chronicDisease" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition appearance-none backdrop-blur-sm">
                                        <option value="" selected disabled>Van krónikus betegséged?</option>
                                        <option value="yes">Igen</option>
                                        <option value="no">Nem</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex justify-end mt-6">
                                    <button type="button" class="bg-[#0A2C25] hover:bg-[#0e382f] text-white font-medium py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-[#0A2C25]/20 hover:shadow-xl next-button flex items-center gap-2 group" data-next="summary">
                                        <span>Összegzés</span>
                                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="question space-y-4" id="summary" style="display: none;">
                                <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                    <span class="inline-block w-1.5 h-6 bg-[#0A2C25]"></span>
                                    Összegzés
                                </h2>
                                <div id="summaryContent" class="bg-gray-100 p-6 rounded-xl border border-gray-200 text-gray-800 max-h-64 overflow-y-auto scrollbar-thin scrollbar-thumb-[#0A2C25] scrollbar-track-gray-200">
                                    <!-- Az összegzés tartalma itt jelenik meg -->
                                </div>

                                <div class="flex justify-end mt-6">
                                    <button type="button" class="bg-[#0A2C25] hover:bg-[#0e382f] text-white font-medium py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-[#0A2C25]/20 hover:shadow-xl next-button flex items-center gap-2 group" data-next="terms">
                                        <span>Felhasználási feltételek</span>
                                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="question space-y-4" id="terms" style="display: none;">
                                <h3 class="text-lg font-medium text-gray-700 mb-4 flex items-center gap-2">
                                    <span class="inline-block w-1.5 h-6 bg-[#0A2C25]"></span>
                                    Kérjük, olvasd el a felhasználási feltételeket.
                                </h3>
                                <div class="space-y-4">
                                    <label class="flex items-start space-x-3 cursor-pointer group">
                                        <div class="relative flex items-center justify-center">
                                            <input type="checkbox" name="terms" id="terms_checkbox" required class="sr-only peer">
                                            <div class="w-5 h-5 border-2 border-gray-600 rounded transition group-hover:border-[#0A2C25] peer-checked:bg-[#0A2C25] peer-checked:border-[#0A2C25] peer-focus:ring-2 peer-focus:ring-[#0A2C25]/30"></div>
                                            <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </div>
                                        <span class="text-gray-600 group-hover:text-green-800 transition">Elfogadom a felhasználási feltételeket.</span>
                                    </label>

                                    <label class="flex items-start space-x-3 cursor-pointer group">
                                        <div class="relative flex items-center justify-center">
                                            <input type="checkbox" id="data_protection_checkbox" name="data_protection" required class="sr-only peer">
                                            <div class="w-5 h-5 border-2 border-gray-600 rounded transition group-hover:border-[#0A2C25] peer-checked:bg-[#0A2C25] peer-checked:border-[#0A2C25] peer-focus:ring-2 peer-focus:ring-[#0A2C25]/30"></div>
                                            <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </div>
                                        <span class="text-gray-600 group-hover:text-green-800 transition">Elfogadom az adatkezelési tájékoztatót.</span>
                                    </label>

                                    <label class="flex items-start space-x-3 cursor-pointer group">
                                        <div class="relative flex items-center justify-center">
                                            <input type="checkbox" id="newsletter_checkbox" name="newsletter" class="sr-only peer">
                                            <div class="w-5 h-5 border-2 border-gray-600 rounded transition group-hover:border-[#0A2C25] peer-checked:bg-[#0A2C25] peer-checked:border-[#0A2C25] peer-focus:ring-2 peer-focus:ring-[#0A2C25]/30"></div>
                                            <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </div>
                                        <span class="text-gray-600 group-hover:text-green-800 transition">Hozzájárulok a hírlevél küldéséhez.</span>
                                    </label>
                                </div>

                                <div class="flex justify-center mt-8">
                                    <button type="submit" class="bg-gradient-to-r from-[#0A2C25] to-[#0e382f] hover:from-[#0e382f] hover:to-[#133e34] text-white font-medium py-3 px-8 rounded-xl transition-all shadow-xl hover:shadow-[#0A2C25]/30 hover:shadow-2xl w-full md:w-auto group relative overflow-hidden">
                                        <span class="relative z-10 flex items-center justify-center gap-2">
                                            <span>Regisztrálj</span>
                                            <svg class="w-5 h-5 transform group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </span>
                                        <div class="absolute inset-0 bg-gradient-to-r from-[#0e382f] to-[#133e34] transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></div>
                                    </button>
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
</div>
<script src="public/js/script.js"></script>

<style>
    /* Custom scrollbar styles */
    .scrollbar-thin::-webkit-scrollbar {
        width: 6px;
    }

    .scrollbar-thin::-webkit-scrollbar-track {
        background: rgba(229, 231, 235, 0.8);
        border-radius: 10px;
    }

    .scrollbar-thin::-webkit-scrollbar-thumb {
        background: #0A2C25;
        border-radius: 10px;
    }

    .scrollbar-thin::-webkit-scrollbar-thumb:hover {
        background: #0e382f;
    }

    /* For Firefox */
    .scrollbar-thin {
        scrollbar-width: thin;
        scrollbar-color: #0A2C25 rgba(229, 231, 235, 0.8);
    }
</style>