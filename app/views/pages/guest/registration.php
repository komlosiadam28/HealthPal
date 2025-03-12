<link rel="stylesheet" href="public/css/registration.css">
<div class="bg-gradient-to-br from-gray-50 to-gray-100">

    <header class="sr-only">
        <h1>HealthPal - Regisztráció</h1>
    </header>

<main class="container mx-auto px-4 py-8 md:py-16">
    <section class="bg-white rounded-2xl shadow-xl overflow-hidden max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row">
            <div class="bg-gradient-to-b from-green-500 to-emerald-600 text-white p-8 md:w-2/5 flex flex-col items-center justify-center relative">
                <h2 id="mentorGreeting" class="text-2xl md:text-3xl font-light mb-6 text-center">
                    Szervusz! <br>Fülöp vagyok, <span class="font-bold">én fogok segíteni neked!</span>
                </h2>
                
                <img class="w-48 h-48 md:w-64 md:h-64 object-cover rounded-full shadow-lg" src="public/images/fulop-hero.webp" alt="Fülöp, a mentor">
                
                <div class="mt-8 bg-white/20 backdrop-blur-sm p-4 rounded-xl">
                    <p class="text-center text-lg">Kérlek regisztrálj fel az oldalra!</p>
                </div>
                <div class="absolute top-6 left-6 w-16 h-16 rounded-full bg-white/10"></div>
                <div class="absolute bottom-10 right-10 w-20 h-20 rounded-full bg-white/10"></div>
            </div>
            <div class="p-6 md:p-10 md:w-3/5">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 text-center md:text-left">Regisztráció</h1>
                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-10">
                    <div class="bg-green-600 h-2.5 rounded-full transition-all duration-500" id="progressBar" style="width: 0%;"></div>
                </div>
                <form class="space-y-6" id="registrationForm" action="/regisztralas" method="POST">
                    <div class="question space-y-4" id="question1">
                        <input type="text" id="username" name="username" required placeholder="Teljes Név:" 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                        
                        <input type="email" id="email" name="email" required placeholder="E-mail cím:" 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" id="birthday" name="birthday" required value="Mikor születtél?"
                                class="px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                            
                            <select name="gender" id="gender" required
                                class="px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition appearance-none bg-white">
                                <option value="" selected disabled>Nem</option>
                                <option value="female">Nő</option>
                                <option value="male">Férfi</option>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="password" id="password" name="password" required placeholder="Jelszó:"
                                class="px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                            
                            <input type="password" id="passwordConfirmation" name="passwordConfirmation" required placeholder="Jelszó megerősítése:"
                                class="px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                        </div>
                        
                        <div class="flex justify-end mt-6">
                            <button type="button" class="bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg transition-all shadow-md hover:shadow-lg next-button" data-next="question2">Következő</button>
                        </div>
                    </div>
                    <div class="question space-y-4" id="question2" style="display: none;">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="number" id="height" name="height" placeholder="Magasság (cm)"
                                class="px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                            
                            <input type="number" id="weight" name="weight" placeholder="Testsúly (kg)"
                                class="px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                        </div>
                        
                        <select name="exerciseFrequency" id="exerciseFrequency" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition appearance-none bg-white">
                            <option value="" selected disabled>Napi aktivitási szint</option>
                            <option value="never">Kevés (pl. ülő munkát végzek)</option>
                            <option value="occasionally">Normál (pl. tanár vagyok)</option>
                            <option value="regularly">Magas (pl. napi szinten sportolok)</option>
                        </select>
                        
                        <select name="goal" id="goal" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition appearance-none bg-white">
                            <option value="" selected disabled>Mit szeretnél elérni?</option>
                            <option value="lose">Fogyni szeretnék</option>
                            <option value="monitoring">Csak az egészségem szeretném nyomon követni</option>
                            <option value="gain_weight">Tömeget szeretnék növelni</option>
                        </select>
                        
                        <select name="allergy" id="allergy" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition appearance-none bg-white">
                            <option value="" selected disabled>Van allergiád?</option>
                            <option value="yes">Van</option>
                            <option value="no">Nincs</option>
                        </select>
                        
                        <div class="flex justify-end mt-6">
                            <button type="button" class="bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg transition-all shadow-md hover:shadow-lg next-button" data-next="question3">Következő</button>
                        </div>
                    </div>
                    <div class="question space-y-4" id="question3" style="display: none;">
                        <select id="medAllergies" name="medAllergies" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition appearance-none bg-white">
                            <option value="" selected disabled>Van-e gyógyszer allergiád?</option>
                            <option value="yes">Igen</option>
                            <option value="no">Nem</option>
                            <option value="not_sure">Nem tudom</option>
                        </select>
                        
                        <select id="medications" name="medications" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition appearance-none bg-white">
                            <option value="" selected disabled>Jelenleg szedsz-e gyógyszert?</option>
                            <option value="yes">Igen</option>
                            <option value="no">Nem</option>
                            <option value="occasionally">Néha</option>
                        </select>
                        
                        <select id="healthConditions" name="healthConditions" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition appearance-none bg-white">
                            <option value="" selected disabled>Van-e egészségügyi problémád?</option>
                            <option value="yes">Igen</option>
                            <option value="no">Nem</option>
                            <option value="previously">Korábban volt</option>
                        </select>
                        
                        <select id="chronicDisease" name="chronicDisease" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition appearance-none bg-white">
                            <option value="" selected disabled>Van krónikus betegséged?</option>
                            <option value="yes">Igen</option>
                            <option value="no">Nem</option>
                        </select>
                        
                        <div class="flex justify-end mt-6">
                            <button type="button" class="bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg transition-all shadow-md hover:shadow-lg next-button" data-next="summary">Összegzés</button>
                        </div>
                    </div>
                    <div class="question space-y-4" id="summary" style="display: none;">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Összegzés</h2>
                        <div id="summaryContent" class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                        </div>
                        
                        <div class="flex justify-end mt-6">
                            <button type="button" class="bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg transition-all shadow-md hover:shadow-lg next-button" data-next="terms">Felhasználási feltételek</button>
                        </div>
                    </div>
                    <div class="question space-y-4" id="terms" style="display: none;">
                        <h3 class="text-lg font-medium text-gray-800 mb-4">Kérjük, olvasd el a felhasználási feltételeket.</h3>
                        
                        <div class="space-y-3">
                            <label class="flex items-start space-x-3 cursor-pointer group">
                                <div class="relative flex items-center justify-center">
                                    <input type="checkbox" name="terms" id="terms_checkbox" required class="sr-only peer">
                                    <div class="w-5 h-5 border-2 border-gray-300 rounded transition peer-checked:bg-green-500 peer-checked:border-green-500 peer-focus:ring-2 peer-focus:ring-green-200"></div>
                                    <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </div>
                                <span class="text-gray-700 group-hover:text-gray-900 transition">Elfogadom a felhasználási feltételeket.</span>
                            </label>
                            
                            <label class="flex items-start space-x-3 cursor-pointer group">
                                <div class="relative flex items-center justify-center">
                                    <input type="checkbox" id="data_protection_checkbox" name="data_protection" required class="sr-only peer">
                                    <div class="w-5 h-5 border-2 border-gray-300 rounded transition peer-checked:bg-green-500 peer-checked:border-green-500 peer-focus:ring-2 peer-focus:ring-green-200"></div>
                                    <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </div>
                                <span class="text-gray-700 group-hover:text-gray-900 transition">Elfogadom az adatkezelési tájékoztatót.</span>
                            </label>
                            
                            <label class="flex items-start space-x-3 cursor-pointer group">
                                <div class="relative flex items-center justify-center">
                                    <input type="checkbox" id="newsletter_checkbox" name="newsletter" class="sr-only peer">
                                    <div class="w-5 h-5 border-2 border-gray-300 rounded transition peer-checked:bg-green-500 peer-checked:border-green-500 peer-focus:ring-2 peer-focus:ring-green-200"></div>
                                    <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </div>
                                <span class="text-gray-700 group-hover:text-gray-900 transition">Hozzájárulok a hírlevél küldéséhez.</span>
                            </label>
                        </div>
                        
                        <div class="flex justify-center mt-8">
                            <button type="submit" class="bg-gradient-to-r from-green-600 to-emerald-500 hover:from-green-700 hover:to-emerald-600 text-white font-medium py-3 px-8 rounded-lg transition-all shadow-md hover:shadow-lg w-full md:w-auto">Regisztrálj</button>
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