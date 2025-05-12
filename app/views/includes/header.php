<link rel="stylesheet" href="public/css/nav.css">

<header class="relative w-full">
  <div class="nav-container ps-4 pe-4 md:ps-14 md:pe-14 w-full h-20 bg-[#0A2C25] p-4 md:p-8 text-white font-bold flex justify-between items-center">
    <div class="flex flex-col text-center"> 
      <span id="time" class="font-bold responsive-h3"></span> 
      <span id="ampm" class="font-medium text-xs md:text-sm text-gray-300"></span> 
    </div>
    <span class="responsive-h2 font-medium">Health<span class="font-bold">Pal</span></span>
    <div class="hidden md:flex space-x-4 font-medium nav-desktop-links"> 
      <a href="/gyik" class="nav-link responsive-nav">GYIK</a> 
      <a href="/partnerek" class="nav-link responsive-nav">Partnereink</a> 
    </div>
    <button class="md:hidden tablet-hamburger lg:hidden text-white hover:text-[#50c878] transition-colors duration-300" onclick="toggleMenu()">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button> 
  </div>

  <div id="mobile-menu" class="hidden md:hidden bg-gradient-to-b from-[#0A2C25] to-[#256833] backdrop-blur-md border-t border-[#50c878]/20 p-4 text-white flex flex-col items-center space-y-2 shadow-lg"> 
    <a href="/bejelentkezes" class="w-full py-3 px-4 rounded-lg hover:bg-[#50c878]/20 transition-all duration-300 flex items-center justify-center space-x-2 responsive-nav">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
      </svg>
      <span>Bejelentkezés</span>
    </a> 
    <a href="/regisztracio" class="w-full py-3 px-4 rounded-lg hover:bg-[#50c878]/20 transition-all duration-300 flex items-center justify-center space-x-2 responsive-nav">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
      </svg>
      <span>Regisztráció</span>
    </a> 
    <div class="w-full h-px bg-[#50c878]/20 my-1"></div>
    <a href="/" class="w-full py-3 px-4 rounded-lg hover:bg-[#50c878]/20 transition-all duration-300 flex items-center justify-center space-x-2 responsive-nav">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
      </svg>
      <span>Főoldal</span>
    </a> 
    <a href="/funkciok" class="w-full py-3 px-4 rounded-lg hover:bg-[#50c878]/20 transition-all duration-300 flex items-center justify-center space-x-2 responsive-nav">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
      </svg>
      <span>Funkciók</span>
    </a> 
    <a href="/rolunk" class="w-full py-3 px-4 rounded-lg hover:bg-[#50c878]/20 transition-all duration-300 flex items-center justify-center space-x-2 responsive-nav">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span>Rólunk</span>
    </a> 
    <a href="/kapcsolat" class="w-full py-3 px-4 rounded-lg hover:bg-[#50c878]/20 transition-all duration-300 flex items-center justify-center space-x-2 responsive-nav">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
      </svg>
      <span>Kapcsolat</span>
    </a> 
    <a href="/gyik" class="w-full py-3 px-4 rounded-lg hover:bg-[#50c878]/20 transition-all duration-300 flex items-center justify-center space-x-2 responsive-nav">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span>GYIK</span>
    </a> 
    <a href="/partnereink" class="w-full py-3 px-4 rounded-lg hover:bg-[#50c878]/20 transition-all duration-300 flex items-center justify-center space-x-2 responsive-nav">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
      </svg>
      <span>Partnereink</span>
    </a> 
  </div>

  <div id="sub-navbar" class="tablet-navbar absolute left-1/2 transform -translate-x-1/2 w-full lg:w-2/3 md:w-5/6 xl:w-3/5 2xl:w-3/5 bg-[#1A5448] shadow-lg rounded-full p-4 md:px-6 xl:px-12 flex flex-wrap justify-between -mt-4 hidden md:flex">
    <div class="flex flex-wrap justify-center space-x-6 md:space-x-8 xl:space-x-10"> 
      <a href="/" class="text-white hover:text-[#50c878] responsive-nav">Főoldal</a> 
      <a href="/funkciok" class="text-white hover:text-[#50c878] responsive-nav">Funkciók</a> 
      <a href="/rolunk" class="text-white hover:text-[#50c878] responsive-nav">Rólunk</a> 
      <a href="/kapcsolat" class="text-white hover:text-[#50c878] responsive-nav">Kapcsolat</a> 
    </div>
    <div class="flex flex-wrap justify-center font-medium space-x-6 md:space-x-8 xl:space-x-10"> 
      <a href="/bejelentkezes" class="text-white hover:text-[#50c878] responsive-nav">Bejelentkezés</a> 
      <a href="/regisztracio" class="text-white hover:text-[#50c878] responsive-nav">Regisztráció</a> 
    </div> 
  </div>

  <script type="module" src="public/js/indexPage.js"></script>
</header>