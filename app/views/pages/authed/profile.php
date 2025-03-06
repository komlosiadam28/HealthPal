<link rel="stylesheet" href="/public/css/profile.css">
<div class="bg-dashboard text-white">
<div class="flex h-screen">
    <aside class="w-16 flex flex-col items-center py-8 space-y-8 mt-8">
      <button class="sidebar-icon flex items-center justify-center">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
          </path>
        </svg>
      </button>

      <button class="sidebar-icon flex items-center justify-center">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
          </path>
        </svg>
      </button>

      <button class="sidebar-icon flex items-center justify-center">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
      </button>

      <button class="sidebar-icon flex items-center justify-center">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
          </path>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z">
          </path>
        </svg>
      </button>
    </aside>

    <main class="flex-1 p-8">
      <header class="flex justify-between items-center mb-6">
        <div>
          <p class="text-gray-300 text-xl">Szép napot, Viktor!</p>
          <h1 class="text-xl font-medium">Örülünk, hogy viszont látunk!</h1>
        </div>
        <div class="relative mr-4">
          <input type="text" placeholder="Keresés"
            class="bg-gray-800 bg-opacity-50 rounded-full px-4 py-1 text-sm w-48">
          <svg class="w-4 h-4 absolute right-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
          </svg>
        </div>

        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white">
            <img src="./orban.jpg" alt="Profile Picture">
          </div>
          <span>Orbán Viktor</span>
          <svg class="w-5 h-5 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </div>
      </header>

      <div class="flex">
        <div class="flex-1 ">
          <div class="grid grid-cols-3 gap-4">
            <div class="bg-white bg-opacity-200 rounded-lg p-4">
              <p class="text-sm text-gray-800">A vércukorszinted megfelelő.</p>
              <div class="flex items-center mt-2">
                <p class="text-3xl font-bold text-gray-800">7.5</p>
                <p class="ml-1 text-sm text-gray-800">mmol/L</p>
              </div>
              <div class="flex justify-end mt-2">
                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                </div>
              </div>
            </div>

            <div class="bg-white bg-opacity-200 rounded-lg p-4">
              <div class="flex justify-between">
                <p class="text-sm text-gray-800">Úgy tűnik, magas a vérnyomásod!</p>
                <div class="ml-2">
                  <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                      clip-rule="evenodd"></path>
                  </svg>
                </div>
              </div>
              <p class="text-sm text-gray-800 font-bold">Kattints ide a tippekért!</p>
            </div>

            <div class="bg-white bg-opacity-5 rounded-lg p-4">
              <div class="flex justify-between items-center">
                <p class="text-2xl font-bold">155/97</p>
                <svg class="w-10 h-10" viewBox="0 0 24 24">
                  <path d="M4 12l3-3m0 0l3 3m-3-3v12m10-12l-3 3m0 0l-3-3m3 3V4" stroke="currentColor" fill="none"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
              <p class="text-xs text-gray-400 mt-2">01:20</p>
            </div>

            <div class="bg-white bg-opacity-5 rounded-lg p-4">
              <p class="text-l font-medium mb-2 text-center mb-3">KALÓRIA KALKULÁTOR</p>
              <div class="flex justify-center mb-2">
                <div class="relative w-32 h-32">
                  <svg class="progress-ring" width="120" height="120" viewBox="0 0 120 120">
                    <circle class="progress-ring-circle-bg" cx="60" cy="60" r="54"></circle>
                    <circle class="progress-ring-circle" cx="60" cy="60" r="54"></circle>
                  </svg>
                  <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center">
                    <span class="text-2xl font-bold">70%</span>
                  </div>
                </div>
              </div>
              <div class="space-y-2">
                <div>
                  <div class="flex items-center justify-between">
                    <span class="text-xs">30g zsír</span>
                  </div>
                  <div class="progress-bar">
                    <div class="progress-value" style="width: 70%"></div>
                  </div>
                </div>

                <div>
                  <div class="flex items-center justify-between">
                    <span class="text-xs">60g szénhidrát</span>
                  </div>
                  <div class="progress-bar">
                    <div class="progress-value" style="width: 60%"></div>
                  </div>
                </div>

                <div>
                  <div class="flex items-center justify-between">
                    <span class="text-xs">50g fehérje</span>
                  </div>
                  <div class="progress-bar">
                    <div class="progress-value" style="width: 50%"></div>
                  </div>
                </div>
              </div>
            </div>

            <div class="bg-white bg-opacity-200 rounded-lg p-4 col-span-2">
              <div class="flex justify-between items-center mb-2">
                <p class="text-xs text-gray-800">VÉRCUKORSZINT</p>
                <p class="text-xs text-gray-800">mmol/L</p>
              </div>

              <div class="chart-container">
                <canvas id="glucoseChart"></canvas>
              </div>
            </div>

            <div class="bg-white bg-opacity-100 rounded-lg p-4 col-span-2">
              <div class="flex justify-between items-center mb-2">
                <p class="text-xs text-gray-800">VÉRNYOMÁS</p>
                <div>
                  <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                      clip-rule="evenodd"></path>
                  </svg>
                </div>
              </div>

              <div class="chart-container">
                <canvas id="bloodPressureChart"></canvas>
              </div>
            </div>

            <div class="bg-white bg-opacity-0 rounded-lg p-4">
            </div>
          </div>
        </div>
        <div class="w-64 ml-8">
          <div class="space-y-1">
            <div class="mb-8 text-center">
              <h3 class="font-medium text-gray-300">Magasság</h3>
              <p class="text-xl mb-2 border-b border-gray-400 pb-2">169 cm</p>

              <h3 class="font-medium text-gray-300">Testsúly</h3>
              <p class="text-xl mb-2 border-b border-gray-400 pb-2">120.2 kg</p>

              <h3 class="font-medium text-gray-300">BMI</h3>
              <p class="text-xl mb-2 border-b border-gray-400 pb-2">42.03</p>
            </div>

            <div>
              <h3 class="mb-2 font-bold">Ciklus naptár <span class="font-medium ml-8">2024 február</span></h3>

              <div class="calendar-grid">
                <div class="calendar-day">H</div>
                <div class="calendar-day">K</div>
                <div class="calendar-day">Sz</div>
                <div class="calendar-day">Cs</div>
                <div class="calendar-day">P</div>
                <div class="calendar-day">Sz</div>
                <div class="calendar-day">V</div>

                <div class="calendar-number">1</div>
                <div class="calendar-number">2</div>
                <div class="calendar-number">3</div>
                <div class="calendar-number">4</div>
                <div class="calendar-number">5</div>
                <div class="calendar-number">6</div>
                <div class="calendar-number">7</div>

                <div class="calendar-number">8</div>
                <div class="calendar-number">9</div>
                <div class="calendar-number">10</div>
                <div class="calendar-number">11</div>
                <div class="calendar-number">12</div>
                <div class="calendar-number">13</div>
                <div class="calendar-number">14</div>

                <div class="calendar-number">15</div>
                <div class="calendar-number">16</div>
                <div class="calendar-number">17</div>
                <div class="calendar-number">18</div>
                <div class="calendar-number">19</div>
                <div class="calendar-number bg-danger">20</div>
                <div class="calendar-number bg-danger">21</div>

                <div class="calendar-number bg-purple">22</div>
                <div class="calendar-number">23</div>
                <div class="calendar-number">24</div>
                <div class="calendar-number">25</div>
                <div class="calendar-number">26</div>
                <div class="calendar-number">27</div>
                <div class="calendar-number">28</div>

                <div class="calendar-number">29</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
  <script src="public/js/profile.js"></script>