<link rel="stylesheet" href="/public/css/login.css">
<div class="bg-gradient-to-br from-gray-50 to-gray-100">

    <header class="sr-only">
        <h1>HealthPal - Bejelentkezés</h1>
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
                        Jó, hogy újra <br>itt vagy! <span class="font-bold">Tégy ma is az egészségedért!</span>
                    </h2>

                    <div class="relative z-10">
                        <div class="w-48 h-48 md:w-64 md:h-64 rounded-full overflow-hidden ring-4 ring-[#0A2C25] ring-offset-4 ring-offset-[#051A15] shadow-2xl">
                            <img class="w-full h-full object-cover object-top" src="public/images/fulop-hero.webp" alt="Fülöp, a mentor">
                        </div>
                    </div>

                    <div class="mt-8 bg-white/5 backdrop-blur-lg p-5 rounded-2xl border border-white/10 shadow-xl relative z-10">
                        <p class="text-center text-lg">Segítek neked nyomon követni az egészségi állapotodat</p>
                    </div>
                </div>
                
                <div class="p-6 md:p-10 md:w-3/5 bg-white backdrop-blur-sm text-gray-800">
                    <h1 class="text-2xl md:text-3xl font-bold mb-6 text-center md:text-left flex items-center gap-2">
                        <span class="inline-block w-2 h-8 bg-[#0A2C25]"></span>
                        Bejelentkezés
                    </h1>
                    <p class="text-gray-600 mb-8">Üdvözlünk újra! Jelentkezz be a fiókodba.</p>
                    
                    <form class="space-y-6" action="/bejelentkez" method="POST">
                        <div>
                            <div class="relative">
                                <input id="email" name="email" type="email" required 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-50 text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition backdrop-blur-sm" 
                                    placeholder="E-mail cím:">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="relative">
                                <input id="password" name="password" type="password" required 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-50 text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#0A2C25] focus:border-transparent transition backdrop-blur-sm" 
                                    placeholder="Jelszó:">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-start space-x-3 cursor-pointer group">
                                <div class="relative flex items-center justify-center">
                                    <input id="remember-me" name="remember-me" type="checkbox" class="sr-only peer">
                                    <div class="w-5 h-5 border-2 border-gray-600 rounded transition group-hover:border-[#0A2C25] peer-checked:bg-[#0A2C25] peer-checked:border-[#0A2C25] peer-focus:ring-2 peer-focus:ring-[#0A2C25]/30"></div>
                                    <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </div>
                                <span class="text-gray-600 group-hover:text-green-800 transition">Emlékezz rám</span>
                            </div>
                            
                            <a href="#" class="text-sm font-medium text-[#0A2C25] hover:text-[#0e382f]">
                                Elfelejtetted a jelszavad?
                            </a>
                        </div>
                        
                        <div class="flex justify-center mt-8">
                            <button type="submit" class="bg-gradient-to-r from-[#0A2C25] to-[#0e382f] hover:from-[#0e382f] hover:to-[#133e34] text-white font-medium py-3 px-8 rounded-xl transition-all shadow-xl hover:shadow-[#0A2C25]/30 hover:shadow-2xl w-full md:w-auto group relative overflow-hidden">
                                <span class="relative z-10 flex items-center justify-center gap-2">
                                    <span>Bejelentkezés</span>
                                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-[#0e382f] to-[#133e34] transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></div>
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            Még nincs fiókod? 
                            <a href="/regisztracio" class="font-medium text-[#0A2C25] hover:text-[#0e382f]">
                                Regisztrálj most
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
<script src="/public/js/login.js"></script>