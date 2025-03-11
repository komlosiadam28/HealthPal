<link rel="stylesheet" href="public/css/profile.css">
<div class="min-h-screen bg-gray-50">
  <div class="fixed inset-y-0 left-0 z-20 flex flex-col w-16 bg-white shadow-lg">
    <div class="flex flex-col items-center justify-between h-full py-6">
      <div class="flex flex-col space-y-6">
        <a href="#" class="menu-item active flex items-center justify-center w-10 h-10 rounded-lg">
          <i class="fas fa-home text-emerald-700 text-xl"></i>
        </a>
        <a href="#" class="menu-item flex items-center justify-center w-10 h-10 rounded-lg">
          <i class="fas fa-chart-line text-gray-500 text-xl"></i>
        </a>
        <a href="#" class="menu-item flex items-center justify-center w-10 h-10 rounded-lg">
          <i class="fas fa-file-alt text-gray-500 text-xl"></i>
        </a>
        <a href="#" class="menu-item flex items-center justify-center w-10 h-10 rounded-lg">
          <i class="fas fa-clock text-gray-500 text-xl"></i>
        </a>
        <a href="#" class="menu-item flex items-center justify-center w-10 h-10 rounded-lg">
          <i class="fas fa-camera text-gray-500 text-xl"></i>
        </a>
      </div>
      <a href="#" class="menu-item flex items-center justify-center w-10 h-10 rounded-lg">
        <i class="fas fa-cog text-gray-500 text-xl"></i>
      </a>
    </div>
  </div>
  <div class="ml-16">
    <header class="bg-white shadow-sm sticky top-0 z-10">
      <div class="flex items-center justify-between px-6 py-4">
        <div>
          <p class="text-emerald-700 text-sm">Szép napot, Viktor!</p>
          <h1 class="text-xl font-semibold">Örülünk, hogy viszont látunk!</h1>
        </div>

        <div class="flex items-center">
          <div class="relative mr-4">
            <input type="text" placeholder="Keresés"
              class="bg-gray-100 rounded-full py-2 px-4 pl-10 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-sm w-40 md:w-64">
            <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
          </div>

          <div class="flex items-center">
            <div class="flex flex-col items-end mr-3 hidden sm:block">
              <span class="font-medium">Orbán Viktor</span>
            </div>
            <div class="w-10 h-10 rounded-full bg-emerald-700 flex items-center justify-center text-white profileImage">
              <img src="/api/placeholder/40/40" alt="Felhasználó profilképe" class="rounded-full">
            </div>
          </div>
        </div>
      </div>
    </header>
    <main class="p-4 md:p-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="card bg-white rounded-lg shadow p-4 flex items-center">
          <div class="p-3 rounded-full bg-emerald-100 mr-4">
            <i class="fas fa-check-circle text-emerald-600 text-lg"></i>
          </div>
          <div>
            <h3 class="text-gray-500 text-sm font-medium">A vércukorszinted megfelelő!</h3>
          </div>
        </div>

        <div class="card bg-white rounded-lg shadow p-4">
          <div class="flex justify-between items-center mb-2">
            <h3 class="text-gray-500 text-sm font-medium">Vércukorszint</h3>
            <span class="text-emerald-700 font-bold text-2xl">7,5</span>
          </div>
          <p class="text-gray-500 text-xs mb-1">mmol/L</p>
          <div class="w-full bg-emerald-100 h-2 rounded-full overflow-hidden">
            <div class="bg-emerald-600 h-full rounded-full" style="width: 60%"></div>
          </div>
        </div>

        <div class="card bg-white rounded-lg shadow p-4">
          <h3 class="text-gray-500 text-sm font-medium mb-2">Úgy tűnik, magas a vérnyomásod.</h3>
          <div class="flex items-center">
            <p class="text-sm"><span class="font-medium">Kattints</span> ide a tippekért!</p>
            <i class="fas fa-exclamation-circle text-red-500 ml-2"></i>
          </div>
        </div>

        <div class="card bg-white rounded-lg shadow p-4">
          <div class="flex justify-between items-center mb-2">
            <h3 class="text-gray-500 text-sm font-medium">Vérnyomás</h3>
            <span class="text-emerald-700 font-bold text-2xl">155/97</span>
          </div>
          <p class="text-xs text-gray-500 mb-1">01.20</p>
          <div class="w-full bg-emerald-100 h-2 rounded-full overflow-hidden">
            <div class="bg-emerald-600 h-full rounded-full" style="width: 85%"></div>
          </div>
        </div>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="card bg-emerald-800 rounded-lg shadow p-4 lg:col-span-3">
          <h3 class="text-white text-sm font-medium mb-4">KALÓRIA KALKULÁCIÓ</h3>
          <div class="flex justify-center items-center h-32 mb-6">
            <div class="relative">
              <svg class="progress-ring" width="120" height="120">
                <circle class="progress-ring__circle" stroke="#0f766e" stroke-width="8" fill="transparent" r="50"
                  cx="60" cy="60" />
                <circle class="progress-ring__circle" stroke="#fff" stroke-opacity="0.3" stroke-width="8"
                  fill="transparent" r="50" cx="60" cy="60" stroke-dashoffset="94.2" />
              </svg>
              <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-white text-3xl font-bold">70%</span>

              </div>
            </div>
          </div>
          <div class="space-y-3">
            <div class="items-center text-center">
              <span class="text-emerald-300 text-xs ">1521 kalória elégetve</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-white text-xs">30g zsír</span>
              <div class="w-24 h-1 bg-white bg-opacity-20 rounded-full">
                <div class="h-1 bg-white rounded-full" style="width: 70%"></div>
              </div>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-white text-xs">60g szénhidrát</span>
              <div class="w-24 h-1 bg-white bg-opacity-20 rounded-full">
                <div class="h-1 bg-white rounded-full" style="width: 60%"></div>
              </div>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-white text-xs">50g fehérje</span>
              <div class="w-24 h-1 bg-white bg-opacity-20 rounded-full">
                <div class="h-1 bg-white rounded-full" style="width: 45%"></div>
              </div>
            </div>
          </div>
        </div>
        <div class="card bg-white rounded-lg shadow p-4 lg:col-span-5">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-gray-500 text-sm font-medium">VÉRCUKORSZINT</h3>
            <div class="text-xs text-gray-400">mmol/L</div>
          </div>
          <div class="h-48">
            <canvas id="glucoseChart"></canvas>
          </div>
        </div>
        <div class="card bg-white rounded-lg shadow p-4 lg:col-span-4">
          <div class="flex flex-col items-center">
            <div class="w-16 h-16 rounded-full bg-emerald-700 flex items-center justify-center text-white mb-3">
              <img src="/api/placeholder/64/64" alt="Felhasználó profilképe" class="rounded-full">
            </div>
            <h2 class="text-lg font-semibold mb-4">Orbán Viktor</h2>
            <div class="grid grid-cols-3 gap-2 w-full mb-6">
              <div class="text-center p-2 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Magasság</p>
                <p class="font-medium">169 cm</p>
              </div>
              <div class="text-center p-2 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Testsúly</p>
                <p class="font-medium">120.2 kg</p>
              </div>
              <div class="text-center p-2 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">BMI</p>
                <p class="font-medium">42.03</p>
              </div>
            </div>
          </div>
        </div>
        <div class="card bg-white rounded-lg shadow p-4 lg:col-span-8">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-gray-500 text-sm font-medium">VÉRNYOMÁS</h3>
            <i class="fas fa-exclamation-circle text-red-500"></i>
          </div>
          <div class="h-48">
            <canvas id="bloodPressureChart"></canvas>
          </div>
        </div>
        <div class="card bg-white rounded-lg shadow p-4 lg:col-span-4">
          <h3 class="text-center mb-4 text-sm font-medium">Ciklus naptár</h3>
          <div class="grid grid-cols-7 gap-1">
            <div class="text-center text-xs text-gray-500">H</div>
            <div class="text-center text-xs text-gray-500">K</div>
            <div class="text-center text-xs text-gray-500">Sz</div>
            <div class="text-center text-xs text-gray-500">Cs</div>
            <div class="text-center text-xs text-gray-500">P</div>
            <div class="text-center text-xs text-gray-500">Sz</div>
            <div class="text-center text-xs text-gray-500">V</div>

            <div
              class="calendar-day calendar-day-disabled h-8 w-8 flex items-center justify-center text-xs text-gray-300">
              29</div>
            <div
              class="calendar-day calendar-day-disabled h-8 w-8 flex items-center justify-center text-xs text-gray-300">
              30</div>
            <div
              class="calendar-day calendar-day-disabled h-8 w-8 flex items-center justify-center text-xs text-gray-300">
              31</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">1</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">2</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">3</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">4</div>

            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">5</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">6</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">7</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">8</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">9</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">10</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">11</div>

            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">12</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full bg-emerald-100">13
            </div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full bg-emerald-100">14
            </div>
            <div
              class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full calendar-day-selected">
              15</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full calendar-day-today">
              16</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">17</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">18</div>

            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">19</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">20</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">21</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">22</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">23</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">24</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">25</div>

            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">26</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">27</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full">28</div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>
<script src="public/js/profile.js"></script>