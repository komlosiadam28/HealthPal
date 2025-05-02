<link rel="stylesheet" href="public/css/profile.css">

<div class="min-h-screen bg-emerald-100 relative overflow-hidden">

  <div id="bubbles"></div>

  <div class="fixed inset-y-0 left-0 z-20 flex flex-col w-16 shadow-lg bg-gradient-to-b from-emerald-950 to-emerald-800">
    <div class="flex flex-col items-center justify-between h-full py-6">
      <div class="flex flex-col space-y-6">
        <a href="/" class="menu-item active flex items-center justify-center w-10 h-10 rounded-lg bg-white bg-opacity-20">
          <i class="fas fa-home text-white text-xl"></i>
        </a>
        <a href="/vernyomasnaplo" class="menu-item flex items-center justify-center w-10 h-10 rounded-lg hover:bg-white hover:bg-opacity-10 transition duration-200">
          <i class="fas fa-chart-line text-white text-xl"></i>
        </a>
        <a href="/vercukor" class="menu-item flex items-center justify-center w-10 h-10 rounded-lg hover:bg-white hover:bg-opacity-10 transition duration-200">
          <i class="fas fa-file-alt text-white text-xl"></i>
        </a>
        <a href="#" class="menu-item flex items-center justify-center w-10 h-10 rounded-lg hover:bg-white hover:bg-opacity-10 transition duration-200">
          <i class="fas fa-clock text-white text-xl"></i>
        </a>
        <a href="#" class="menu-item flex items-center justify-center w-10 h-10 rounded-lg hover:bg-white hover:bg-opacity-10 transition duration-200">
          <i class="fas fa-camera text-white text-xl"></i>
        </a>
      </div>
      <a href="/kijelentkezes" class="menu-item flex items-center justify-center w-10 h-10 rounded-lg hover:bg-white hover:bg-opacity-10 transition duration-200">
        <i class="fas fa-cog text-white text-xl"></i>
      </a>
    </div>
  </div>

  <div class="ml-16">
    <header class="bg-gradient-to-r from-emerald-900 to-emerald-700 shadow-md sticky top-0 z-10">
      <div class="flex items-center justify-between px-6 py-4">
        <div>
          <p class="text-emerald-100 text-sm">Szép napot, <?php echo $_SESSION['user_name']; ?>!</p>
          <h1 class="text-xl font-semibold text-white">Örülünk, hogy viszont látunk!</h1>
        </div>

        <div class="flex items-center">
          <div class="relative mr-4">
            <input type="text" placeholder="Keresés"
              class="bg-white bg-opacity-20 text-white rounded-full py-2 px-4 pl-10 focus:outline-none focus:ring-2 focus:ring-white focus:bg-opacity-30 text-sm w-40 md:w-64 placeholder-emerald-100">
            <i class="fas fa-search absolute left-3 top-2.5 text-emerald-100"></i>
          </div>

          <div class="flex items-center">
            <div class="flex flex-col items-end mr-3 hidden sm:block">
              <span class="font-medium text-white"><?php echo $_SESSION['user_name']; ?></span>
            </div>
            <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-emerald-800 profileImage">
              <img src="/public/images/gombfulop.webp" alt="Felhasználó profilképe" class="rounded-full">
            </div>
          </div>
        </div>
      </div>
    </header>

    <main class="p-4 md:p-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="card bg-white rounded-lg shadow-md p-4 flex items-center backdrop-blur">
          <div class="p-3 rounded-full bg-emerald-100 mr-4">
            <i class="fas fa-check-circle text-emerald-700 text-lg"></i>
          </div>
          <div>
            <h3 class="text-gray-600 text-sm font-medium">A vércukorszinted megfelelő!</h3>
          </div>
        </div>

        <div class="card bg-white rounded-lg shadow-md p-4">
          <div class="flex justify-between items-center mb-2">
            <h3 class="text-gray-600 text-sm font-medium">Vércukorszint</h3>
            <span class="text-emerald-800 font-bold text-2xl">7,5</span>
          </div>
          <p class="text-gray-500 text-xs mb-1">mmol/L</p>
          <div class="w-full bg-emerald-100 h-2 rounded-full overflow-hidden">
            <div class="bg-emerald-700 h-full rounded-full" style="width: 60%"></div>
          </div>
        </div>

        <div class="card bg-white rounded-lg shadow-md p-4">
          <h3 class="text-gray-600 text-sm font-medium mb-2">Úgy tűnik, magas a vérnyomásod.</h3>
          <div class="flex items-center">
            <p class="text-sm"><span class="font-medium">Kattints</span> ide a tippekért!</p>
            <i class="fas fa-exclamation-circle text-red-500 ml-2"></i>
          </div>
        </div>

        <div class="card bg-white rounded-lg shadow-md p-4">
          <div class="flex justify-between items-center mb-2">
            <h3 class="text-gray-600 text-sm font-medium">Vérnyomás</h3>
            <span class="text-emerald-800 font-bold text-2xl">155/97</span>
          </div>
          <p class="text-xs text-gray-500 mb-1">01.20</p>
          <div class="w-full bg-emerald-100 h-2 rounded-full overflow-hidden">
            <div class="bg-emerald-700 h-full rounded-full" style="width: 85%"></div>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="card bg-gradient-to-br from-emerald-900 to-emerald-800 rounded-lg shadow-md p-4 lg:col-span-3">
          <h3 class="text-white text-sm font-medium mb-4">KALÓRIA KALKULÁCIÓ</h3>
          <div class="flex justify-center items-center h-32 mb-6">
            <div class="relative">
              <svg class="progress-ring" width="120" height="120">
                <circle class="progress-ring__circle" stroke="#059669" stroke-width="8" fill="transparent" r="50"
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
              <span class="text-emerald-200 text-xs ">1521 kalória elégetve</span>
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

        <div class="card bg-white rounded-lg shadow-md p-4 lg:col-span-5">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-gray-600 text-sm font-medium">VÉRCUKORSZINT</h3>
            <div class="text-xs text-gray-400">mmol/L</div>
          </div>
          <div class="h-48">
            <canvas id="glucoseChart"></canvas>
          </div>
        </div>

        <div class="card bg-white rounded-lg shadow-md p-4 lg:col-span-4">
          <div class="flex flex-col items-center">
            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-emerald-900 to-emerald-700 flex items-center justify-center text-white mb-3 shadow-md">
              <img src="public/images/gombfulop.webp" alt="Felhasználó profilképe" class="rounded-full">
            </div>
            <h2 class="text-lg font-semibold mb-4"><?php echo $_SESSION['user_name']; ?></h2>
            <div class="grid grid-cols-3 gap-2 w-full mb-6">
              <div class="text-center p-2 bg-emerald-50 rounded-lg border border-emerald-200">
                <p class="text-xs text-emerald-800">Magasság</p>
                <p class="font-medium magassag"></p>
              </div>
              <div class="text-center p-2 bg-emerald-50 rounded-lg border border-emerald-200">
                <p class="text-xs text-emerald-800">Testsúly</p>
                <p class="font-medium suly"></p>
              </div>
              <div class="text-center p-2 bg-emerald-50 rounded-lg border border-emerald-200">
                <p class="text-xs text-emerald-800">BMI</p>
                <p class="font-medium">42.03</p>
              </div>
            </div>
          </div>
        </div>

        <div class="card bg-white rounded-lg shadow-md p-4 lg:col-span-8">
          <div class="flex justify-between items-center mb-2">
            <h3 class="text-gray-600 text-sm font-medium">VÉRNYOMÁS</h3>
            <i class="fas fa-exclamation-circle text-red-500"></i>
          </div>
          
          <!-- Vérnyomás chart legendája -->
          <div class="chart-legend">
            <div class="legend-item">
              <div class="legend-color" style="background-color: #047857;"></div>
              <span>Szisztolés</span>
            </div>
            <div class="legend-item">
              <div class="legend-color" style="background-color: #34d399;"></div>
              <span>Diasztolés</span>
            </div>
          </div>
          
          <div class="h-48">
            <canvas id="bloodPressureChart"></canvas>
          </div>
        </div>

        <div class="card bg-white rounded-lg shadow-md p-4 lg:col-span-4">
          <h3 class="text-center mb-4 text-sm font-medium">Ciklus naptár</h3>
          <div class="grid grid-cols-7 gap-1">
            <div class="text-center text-xs text-gray-500">H</div>
            <div class="text-center text-xs text-gray-500">K</div>
            <div class="text-center text-xs text-gray-500">Sz</div>
            <div class="text-center text-xs text-gray-500">Cs</div>
            <div class="text-center text-xs text-gray-500">P</div>
            <div class="text-center text-xs text-gray-500">Sz</div>
            <div class="text-center text-xs text-gray-500">V</div>

            <div class="calendar-day calendar-day-disabled h-8 w-8 flex items-center justify-center text-xs text-gray-300">29</div>
            <div class="calendar-day calendar-day-disabled h-8 w-8 flex items-center justify-center text-xs text-gray-300">30</div>
            <div class="calendar-day calendar-day-disabled h-8 w-8 flex items-center justify-center text-xs text-gray-300">31</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">1</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">2</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">3</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">4</div>

            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">5</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">6</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">7</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">8</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">9</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">10</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">11</div>

            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">12</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full bg-emerald-100">13</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full bg-emerald-100">14</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full bg-emerald-700 text-white">15</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full bg-emerald-500 text-white">16</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">17</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">18</div>

            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">19</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">20</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">21</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">22</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">23</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">24</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">25</div>

            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">26</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">27</div>
            <div class="calendar-day h-8 w-8 flex items-center justify-center text-xs rounded-full hover:bg-emerald-100 transition duration-200">28</div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="public/js/profile.js"></script>
<script src="/public/js/prof_main.js"></script>
<script src="/public/js/bmi.js"></script>
<script src="/public/js/progressRing.js"></script>
<script src="/public/js/bloodSugar.js"></script> 
<script src="/public/js/ui.js"></script>
<script src="/public/js/bloodPressure.js"></script>
<script src="/public/js/calorieCalculator.js"></script>