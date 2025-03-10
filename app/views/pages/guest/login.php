<link rel="stylesheet" href="/public/css/login.css">
<div class="font-sans min-h-screen bg-gray-50 mt-10">
    <div class="relative min-h-screen pt-32 pb-16 flex items-center justify-center overflow-hidden">
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="w-11/12 md:w-4/5 lg:w-3/4 xl:w-2/3 2xl:w-3/5 mx-auto rounded-3xl overflow-hidden flex flex-col md:flex-row shadow-2xl">
            <div class="w-full md:w-3/5 bg-white p-8 md:p-12 flex flex-col justify-center">
                <div class="max-w-md mx-auto w-full">
                    <h1 class="text-3xl md:text-4xl font-bold text-[#0A2C25] mb-2">Bejelentkezés</h1>
                    <p class="text-gray-600 mb-8">Üdvözlünk újra! Jelentkezz be a fiókodba.</p>
                    
                    <form class="space-y-6" action="/bejelentkez" method="POST">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email cím</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                    </svg>
                                </div>
                                <input id="email" name="email" type="email" required class="focus:ring-[#50c878] focus:border-[#50c878] block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm" placeholder="pelda@email.com">
                            </div>
                        </div>
                        
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Jelszó</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input id="password" name="password" type="password" required class="focus:ring-[#50c878] focus:border-[#50c878] block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm" placeholder="••••••••">
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-[#50c878] focus:ring-[#50c878] border-gray-300 rounded">
                                <label for="remember-me" class="ml-2 block text-sm text-gray-700">
                                    Emlékezz rám
                                </label>
                            </div>
                            
                            <a href="#" class="text-sm font-medium text-[#1A5448] hover:text-[#50c878]">
                                Elfelejtetted a jelszavad?
                            </a>
                        </div>
                        
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-[#1A5448] hover:bg-[#256833] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#50c878] transition-colors duration-200">
                            Bejelentkezés
                        </button>
                    </form>
                    
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            Még nincs fiókod? 
                            <a href="/regisztracio" class="font-medium text-[#1A5448] hover:text-[#50c878]">
                                Regisztrálj most
                            </a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-2/5 bg-gradient-to-br from-[#256833] to-[#1A5448] p-8 md:p-12 flex flex-col justify-center items-center text-white">
                <div class="text-center">
                    <div class="flex justify-center mb-6">
                        <img src="public/images/fulop-hero.webp" alt="Fülöp, a kabala állat" class="w-40 h-40 object-contain float-animation">
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold mb-4">Jó, hogy vissza tértél!</h2>
                    <p class="mb-6 opacity-90">Segítek neked nyomon követni az egészségi állapotodat és elérni a céljaidat.</p>
                    <div class="w-24 h-1 bg-white rounded-full mx-auto opacity-50"></div>
                </div>
            </div>
        </div>
    </div>
    <script src="/public/js/login.js"></script>