<header class="relative w-full">
    <div class="nav-container ps-4 pe-4 md:ps-14 md:pe-14 w-full h-20 bg-[#0A2C25] p-4 md:p-8 text-white font-bold flex justify-between items-center">
      <div class="flex flex-col text-center"> 
        <span id="time" class="font-bold responsive-h3"></span> 
        <span id="ampm" class="font-medium text-xs md:text-sm text-gray-300"></span> 
      </div>
      <span class="responsive-h2 font-medium">Health<span class="font-bold">Pal</span></span>
      <div class="hidden md:flex space-x-4 font-medium nav-desktop-links"> 
        <a href="#" class="nav-link responsive-nav">GYIK</a> 
        <a href="#" class="nav-link responsive-nav">Partnereink</a> 
      </div>
      <button class="md:hidden tablet-hamburger lg:hidden text-white" onclick="toggleMenu()"> ☰ </button> 
    </div>
    <div id="mobile-menu" class="hidden md:hidden bg-[#256833] p-4 text-white flex flex-col items-center space-y-4"> 
      <a href="/bejelentkezes" class="nav-link responsive-nav">Bejelentkezés</a> 
      <a href="/regisztracio" class="nav-link responsive-nav">Regisztráció</a> 
      <a href="/" class="nav-link responsive-nav">Főoldal</a> 
      <a href="/funkciok" class="nav-link responsive-nav">Funkciók</a> 
      <a href="/rolunk" class="nav-link responsive-nav">Rólunk</a> 
      <a href="/kapcsolat" class="nav-link responsive-nav">Kapcsolat</a> 
      <a href="/gyik" class="nav-link responsive-nav">GYIK</a> 
      <a href="/partnereink" class="nav-link responsive-nav">Partnereink</a> 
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
  <script type="module" src="public/js/script.js"></script>
  </header>