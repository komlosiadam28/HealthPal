<body class="bg-dashboard text-white">
  <div class="flex flex-col h-screen">
    <header class="p-4 flex justify-between items-center">
      <div>
        <p class="text-gray-300 text-sm">Szép napot, Viktor!</p>
        <h1 class="text-xl font-medium">Örülünk, hogy viszont látunk!</h1>
      </div>
      
      <div class="relative">
        <input type="text" placeholder="Keresés" class="bg-black bg-opacity-30 rounded-full px-4 py-1 pl-2 pr-8 text-sm">
        <svg class="w-4 h-4 absolute right-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
      </div>
      
      <div class="flex items-center space-x-3">
        <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white">
          <img src="./orban.jpg" alt="Orbán Viktor" class="w-full h-full object-cover">
        </div>
        <span>Orbán Viktor</span>
      </div>
    </header>
    
    <div class="flex flex-1">
      <aside class="w-16 bg-black bg-opacity-30 flex flex-col items-center py-4 space-y-6">
        <button class="w-8 h-8 flex items-center justify-center">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
          </svg>
        </button>
        
        <button class="w-8 h-8 flex items-center justify-center text-green-400">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
          </svg>
        </button>
        
        <button class="w-8 h-8 flex items-center justify-center">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
          </svg>
        </button>
        
        <button class="w-8 h-8 flex items-center justify-center">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </button>
        
        <button class="w-8 h-8 flex items-center justify-center">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
          </svg>
        </button>
      </aside>
      <main class="flex-1 p-4">
        <div class="grid grid-cols-3 gap-4">
          <div class="bg-white bg-opacity-10 rounded-lg p-4 flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-300">A vércukorszinted megfelelt</p>
              <p class="text-2xl font-bold">7.5 <span class="text-sm font-normal">mmol/L</span></p>
            </div>
            <div class="text-green-400">
              <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
              </svg>
            </div>
          </div>
          
          <div class="bg-white bg-opacity-10 rounded-lg p-4">
            <p class="text-xs text-gray-300">Úgy tűnik, magas a vérnyomásod! Kattints ide a tippekért!</p>
            <div class="mt-6 flex items-center justify-center">
              <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
              </svg>
            </div>
          </div>
          
          <div class="bg-white bg-opacity-10 rounded-lg p-4">
            <div class="flex justify-between items-center">
              <p class="text-xl font-bold">155/97</p>
              <svg class="w-8 h-8" viewBox="0 0 24 24">
                <path d="M3,9h18v7h-18z" fill="none" stroke="white" stroke-width="1"></path>
                <path d="M7,16v-7M12,16v-7M17,16v-7" stroke="white" stroke-width="1"></path>
                <path d="M7,9 L7,5 L12,5 L17,9 M17,9 L17,5" stroke="white" stroke-width="1" fill="none"></path>
                <path d="M4,12 L8,7 L12,15 L16,9 L20,12" stroke="#4ade80" stroke-width="2" fill="none"></path>
              </svg>
            </div>
            <p class="text-xs text-gray-400 mt-2">01:20</p>
          </div>
          <div class="bg-white bg-opacity-10 rounded-lg p-4 col-span-1">
            <p class="text-xs text-gray-300 mb-2">NAPI KALÓRIAMÉRLEG</p>
            
            <div class="flex justify-center mb-4">
              <svg class="circle-progress" viewBox="0 0 120 120">
                <circle class="circle-bg" cx="60" cy="60" r="54"></circle>
                <circle class="circle-progress-value" cx="60" cy="60" r="54" stroke-dashoffset="101.7876"></circle>
                <text x="50%" y="50%" fill="white" font-size="24" font-weight="bold" text-anchor="middle" dy=".3em" transform="rotate(90 60,60)">70%</text>
              </svg>
            </div>
            
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-xs">30g zsír</span>
                <div class="w-32 h-2 bg-gray-700 rounded-full">
                  <div class="h-2 bg-green-400 rounded-full" style="width: 70%"></div>
                </div>
              </div>
              
              <div class="flex items-center justify-between">
                <span class="text-xs">60g szénhidrát</span>
                <div class="w-32 h-2 bg-gray-700 rounded-full">
                  <div class="h-2 bg-green-400 rounded-full" style="width: 40%"></div>
                </div>
              </div>
              
              <div class="flex items-center justify-between">
                <span class="text-xs">50g fehérje</span>
                <div class="w-32 h-2 bg-gray-700 rounded-full">
                  <div class="h-2 bg-green-400 rounded-full" style="width: 55%"></div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="bg-white bg-opacity-10 rounded-lg p-4 col-span-2">
            <p class="text-xs text-gray-300 mb-2">HETI MÉRÉSEK</p>
            
            <div class="relative h-32">
              <canvas id="hetiChart"></canvas>
            </div>
            
            <div class="absolute bottom-4 right-8">
              <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
              </svg>
            </div>
          </div>

          <div class="bg-white bg-opacity-10 rounded-lg p-4 col-span-2">
            <p class="text-xs text-gray-300 mb-2">VÉRNYOMÁS</p>
            <div class="shadow-lg rounded-lg overflow-hidden">
                <canvas class="p-10" id="chartBar"></canvas>
              </div>
            
            <div class="absolute bottom-4 right-8">
              <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
              </svg>
            </div>
          </div>
          
          <div class="bg-white bg-opacity-10 rounded-lg p-4">
            <div class="flex justify-between items-center mb-2">
              <p class="text-gray-300">Magasság</p>
              <p>169 cm</p>
            </div>
            
            <div class="flex justify-between items-center mb-2">
              <p class="text-gray-300">Testsúly</p>
              <p>120.2 kg</p>
            </div>
            
            <div class="flex justify-between items-center mb-4">
              <p class="text-gray-300">BMI</p>
              <p>42.03</p>
            </div>
            
            <div>
              <h3 class="mb-2 text-center">Ciklus naptár</h3>
              <p class="text-xs text-right mb-1">2024 február</p>
              
              <div class="grid grid-cols-7 gap-1">
                <div class="text-center calendar-day">H</div>
                <div class="text-center calendar-day">K</div>
                <div class="text-center calendar-day">Sz</div>
                <div class="text-center calendar-day">Cs</div>
                <div class="text-center calendar-day">P</div>
                <div class="text-center calendar-day">Sz</div>
                <div class="text-center calendar-day">V</div>
                
                <div class="text-center calendar-day bg-gray-700 rounded-sm">1</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">2</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">3</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">4</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">5</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">6</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">7</div>
                
                <div class="text-center calendar-day bg-gray-700 rounded-sm">8</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">9</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">10</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">11</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">12</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">13</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">14</div>
                
                <div class="text-center calendar-day bg-gray-700 rounded-sm">15</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">16</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">17</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">18</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">19</div>
                <div class="text-center calendar-day bg-red-700 rounded-sm">20</div>
                <div class="text-center calendar-day bg-red-800 rounded-sm">21</div>
                
                <div class="text-center calendar-day bg-purple-700 rounded-sm">22</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">23</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">24</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">25</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">26</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">27</div>
                <div class="text-center calendar-day bg-gray-700 rounded-sm">28</div>
                
                <div class="text-center calendar-day bg-gray-700 rounded-sm">29</div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>
  <script>
    const labelsBarChart = [
      "Hétfő",
      "Kedd",
      "Szerda",
      "Csütörtök",
      "Péntek",
      "Szombat",
      "Vasárnap",
    ];
    const dataBarChart = {
      labels: labelsBarChart,
      datasets: [
        {
          label: "Vérnyomásom az elmúlt napokban",
          backgroundColor: "hsl(342, 70%, 92%)",
          borderColor: "hsl(241, 70%, 58%)",
          data: [30, 10, 5, 2, 20, 30, 45],
        },
      ],
    };
  
    const configBarChart = {
      type: "bar",
      data: dataBarChart,
      options: {},
    };
  
    var chartBar = new Chart(
      document.getElementById("chartBar"),
      configBarChart
    );
  </script>