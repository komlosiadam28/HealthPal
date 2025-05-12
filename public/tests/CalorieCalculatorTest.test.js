global.fetch = jest.fn();

const fs = require('fs');
const path = require('path');
const kaloriaKalkulatorCode = fs.readFileSync(path.resolve(__dirname, './kaloria-kalkulator.js'), 'utf8');

const modifiedCode = kaloriaKalkulatorCode.replace(/export {[\s\S]*?};/, 
  `module.exports = {
    initCalorieCalculator,
    initProgressRing,
    updateBMI,
    calculateBMI,
    getStartOfDay,
    getEndOfDay,
    calculateBMR,
    calculateDailyCalories,
    updateCalorieProgressRing,
    updateCaloriePanel,
    updateMacronutrients,
    getUserCalorieData,
    getUserData,
    getWeightData,
    handleActivityLevelChange,
    initActivityLevelSelector
  };`);

fs.writeFileSync(path.resolve(__dirname, './kaloria-kalkulator-for-test.js'), modifiedCode);

const kaloriaKalkulator = require('./kaloria-kalkulator-for-test.js');

describe('Kalória kalkulátor tesztek', () => {
  beforeEach(() => {
    fetch.mockReset();
    document.body.innerHTML = `
      <div>
        <div id="userBMI"></div>
        <div id="userHeight"></div>
        <div id="userWeight"></div>
        <div class="card bg-gradient-to-br">
          <h3>Kalória</h3>
          <div class="text-emerald-200 text-xs"></div>
          <svg class="progress-ring">
            <circle class="progress-ring__circle" r="40" cx="50" cy="50" stroke-width="6"></circle>
          </svg>
          <div>
            <span>60%</span>
          </div>
          <div class="flex justify-between items-center">
            <span></span>
          </div>
          <div class="flex justify-between items-center">
            <span></span>
          </div>
          <div class="flex justify-between items-center">
            <span></span>
          </div>
        </div>
      </div>
    `;
    global.userHeight = 0;
    global.userWeight = 0;
    global.userAge = 30;
    global.userGender = 'male';
    global.userActivityLevel = 'moderate';
  });

  afterAll(() => {
    try {
      fs.unlinkSync(path.resolve(__dirname, './kaloria-kalkulator-for-test.js'));
    } catch (error) {
      console.error('Hiba a temp fájl törlésekor:', error);
    }
  });

  describe('Dátum kezelő függvények', () => {
    test('getStartOfDay helyesen állítja be a nap kezdetét', () => {
      
      const date = new Date(2025, 4, 12, 14, 30, 0);
      
      
      const result = kaloriaKalkulator.getStartOfDay(date);
      
      
      expect(result.getHours()).toBe(0);
      expect(result.getMinutes()).toBe(0);
      expect(result.getSeconds()).toBe(0);
      expect(result.getMilliseconds()).toBe(0);
      expect(result.getDate()).toBe(12);
      expect(result.getMonth()).toBe(4);
      expect(result.getFullYear()).toBe(2025);
    });

    test('getEndOfDay helyesen állítja be a nap végét', () => {
      
      const date = new Date(2025, 4, 12, 8, 0, 0);
      
      
      const result = kaloriaKalkulator.getEndOfDay(date);
      
      
      expect(result.getHours()).toBe(23);
      expect(result.getMinutes()).toBe(59);
      expect(result.getSeconds()).toBe(59);
      expect(result.getMilliseconds()).toBe(999);
      expect(result.getDate()).toBe(12);
      expect(result.getMonth()).toBe(4);
      expect(result.getFullYear()).toBe(2025);
    });
  });

  describe('BMI számítások', () => {
    test('calculateBMI helyesen számítja ki a BMI értéket', () => {
      expect(kaloriaKalkulator.calculateBMI(70, 175)).toBe('22.86');
      expect(kaloriaKalkulator.calculateBMI(90, 180)).toBe('27.78');
      expect(kaloriaKalkulator.calculateBMI(60, 160)).toBe('23.44');
    });

    test('calculateBMI 0-át ad vissza hiányzó adatok esetén', () => {
      expect(kaloriaKalkulator.calculateBMI(0, 175)).toBe(0);
      expect(kaloriaKalkulator.calculateBMI(70, 0)).toBe(0);
      expect(kaloriaKalkulator.calculateBMI(0, 0)).toBe(0);
    });

    test('updateBMI frissíti a DOM-ot a helyes BMI értékkel', () => {
      
      global.userHeight = 175;
      global.userWeight = 70;
      const bmiElement = document.getElementById('userBMI');
      
      
      kaloriaKalkulator.updateBMI();
      
      
      expect(bmiElement.textContent).toBe('22.86');
    });
  });

  describe('BMR és kalóriaszámítások', () => {
    test('calculateBMR férfiakra helyesen számol', () => {
      
      const result = kaloriaKalkulator.calculateBMR(70, 175, 30, 'male');
      expect(Math.round(result)).toBe(1702);
    });

    test('calculateBMR nőkre helyesen számol', () => {
      
      const result = kaloriaKalkulator.calculateBMR(60, 165, 25, 'female');
      expect(Math.round(result)).toBe(1417);
    });

    test('calculateBMR 0-át ad vissza hiányzó adatok esetén', () => {
      expect(kaloriaKalkulator.calculateBMR(0, 175, 30, 'male')).toBe(0);
      expect(kaloriaKalkulator.calculateBMR(70, 0, 30, 'male')).toBe(0);
      expect(kaloriaKalkulator.calculateBMR(70, 175, 0, 'male')).toBe(0);
      expect(kaloriaKalkulator.calculateBMR(70, 175, 30, '')).toBe(0);
    });

    test('calculateDailyCalories helyesen számítja az aktivitási szintet', () => {
      
      const bmr = 1700;
      expect(Math.round(kaloriaKalkulator.calculateDailyCalories(bmr, 'sedentary'))).toBe(2040);
      expect(Math.round(kaloriaKalkulator.calculateDailyCalories(bmr, 'light'))).toBe(2338);

      expect(Math.round(kaloriaKalkulator.calculateDailyCalories(bmr, 'moderate'))).toBe(2635);
      expect(Math.round(kaloriaKalkulator.calculateDailyCalories(bmr, 'active'))).toBe(2933);
      expect(Math.round(kaloriaKalkulator.calculateDailyCalories(bmr, 'extreme'))).toBe(3230);
    });

    test('calculateDailyCalories alapértelmezett szintet használ ismeretlen aktivitási szintnél', () => {
      
      const bmr = 1700;
      
      
      const result = kaloriaKalkulator.calculateDailyCalories(bmr, 'unknown');
      expect(Math.round(result)).toBe(2635);
    });
  });

  describe('Felhasználói felület frissítések', () => {
    test('updateCalorieProgressRing helyesen beállítja a körgyűrűt', () => {
      
      kaloriaKalkulator.updateCalorieProgressRing(75);
      
      
      const circle = document.querySelector('.progress-ring__circle');
      const percentDisplay = document.querySelector('.progress-ring + div span');
      
      expect(circle.style.strokeDasharray).toBeTruthy();
      expect(circle.style.strokeDashoffset).toBeTruthy();
      expect(percentDisplay.textContent).toBe('75%');
    });

    test('updateMacronutrients helyesen számítja a makrotápanyagokat', () => {
      
      const dailyCalories = 2400;
      
      
      kaloriaKalkulator.updateMacronutrients(dailyCalories);
      
      
      const macroElements = document.querySelectorAll('.card .flex.justify-between.items-center span:first-child');
      expect(macroElements[0].textContent).toBe('80g zsír');
      expect(macroElements[1].textContent).toBe('270g szénhidrát');
      expect(macroElements[2].textContent).toBe('150g fehérje');
    });

    test('updateCaloriePanel frissíti a kalória információkat', () => {
      
      global.userHeight = 175;
      global.userWeight = 70;
      global.userAge = 30;
      global.userGender = 'male';
      global.userActivityLevel = 'moderate';
      
      
      kaloriaKalkulator.updateCaloriePanel();
      
      
      const calorieText = document.querySelector('.card .text-emerald-200.text-xs');
      const percentDisplay = document.querySelector('.progress-ring + div span');
      const macroElements = document.querySelectorAll('.card .flex.justify-between.items-center span:first-child');
      expect(calorieText.textContent).toBe('2638 kalóriaszükséglet');
      expect(percentDisplay.textContent).toBe('60%');
      expect(macroElements[0].textContent).toBe('88g zsír');
      expect(macroElements[1].textContent).toBe('297g szénhidrát');
      expect(macroElements[2].textContent).toBe('165g fehérje');
    });
  });

  describe('API hívások', () => {
    test('getUserCalorieData sikeres API hívás esetén frissíti a felhasználói adatokat', async () => {
      
      const mockResponse = {
        data: {
          user_age: '25',
          user_gender: 'Férfi'
        }
      };
      fetch.mockResolvedValueOnce({
        ok: true,
        json: jest.fn().mockResolvedValueOnce(mockResponse)
      });
      
      
      await kaloriaKalkulator.getUserCalorieData();
      
      
      expect(fetch).toHaveBeenCalledWith('/profil/getProfilAdatok');
      expect(global.userAge).toBe(25);
      expect(global.userGender).toBe('male');
    });

    test('getUserCalorieData női nemet helyesen kezeli', async () => {
      
      const mockResponse = {
        data: {
          user_age: '35',
          user_gender: 'Nő'
        }
      };
      fetch.mockResolvedValueOnce({
        ok: true,
        json: jest.fn().mockResolvedValueOnce(mockResponse)
      });
      
      
      await kaloriaKalkulator.getUserCalorieData();
      
      
      expect(global.userAge).toBe(35);
      expect(global.userGender).toBe('female');
    });

    test('getUserCalorieData hiba esetén alapértelmezett értékeket használ', async () => {
      
      fetch.mockRejectedValueOnce(new Error('Network error'));
      global.userAge = 40;
      global.userGender = 'female';
      
      
      await kaloriaKalkulator.getUserCalorieData();
      
      
      expect(global.userAge).toBe(30);
      expect(global.userGender).toBe('male');
    });

    test('getUserData sikeres API hívás esetén frissíti a magasság adatokat', async () => {
      
      const mockResponse = {
        data: {
          user_height: '182'
        }
      };
      fetch.mockResolvedValueOnce({
        ok: true,
        json: jest.fn().mockResolvedValueOnce(mockResponse)
      });
      
      
      await kaloriaKalkulator.getUserData();
      
      
      expect(fetch).toHaveBeenCalledWith('/profil/getProfilAdatok');
      expect(global.userHeight).toBe(182);
      expect(document.getElementById('userHeight').textContent).toBe('182 cm');
    });

    test('getUserData hiba esetén alapértelmezett magasságot használ', async () => {
      
      fetch.mockRejectedValueOnce(new Error('Network error'));
      
      
      await kaloriaKalkulator.getUserData();
      
      
      expect(global.userHeight).toBe(175);
      expect(document.getElementById('userHeight').textContent).toBe('175 cm');
    });

    test('getWeightData mai súlymérések átlagát számolja', async () => {
      
      const now = new Date();
      const mockResponse = {
        data: [
          { user_weight_weight: '75.5', created_at: now.toISOString() },
          { user_weight_weight: '76.5', created_at: now.toISOString() }
        ]
      };
      fetch.mockResolvedValueOnce({
        ok: true,
        json: jest.fn().mockResolvedValueOnce(mockResponse)
      });
      
      
      await kaloriaKalkulator.getWeightData();
      
      
      expect(fetch).toHaveBeenCalledWith('/suly');
      expect(global.userWeight).toBe(76);
      expect(document.getElementById('userWeight').textContent).toBe('76.0 kg');
    });

    test('getWeightData legutolsó súlymérést használja, ha nincs mai mérés', async () => {
      
      const yesterday = new Date();
      yesterday.setDate(yesterday.getDate() - 1);
      
      const mockResponse = {
        data: [
          { user_weight_weight: '78.2', created_at: yesterday.toISOString() }
        ]
      };
      fetch.mockResolvedValueOnce({
        ok: true,
        json: jest.fn().mockResolvedValueOnce(mockResponse)
      });
      
      
      await kaloriaKalkulator.getWeightData();
      
      
      expect(global.userWeight).toBe(78.2);
      expect(document.getElementById('userWeight').textContent).toBe('78.2 kg');
    });

    test('getWeightData üres válasz esetén alapértelmezett súlyt használ', async () => {
      
      const mockResponse = {
        data: []
      };
      fetch.mockResolvedValueOnce({
        ok: true,
        json: jest.fn().mockResolvedValueOnce(mockResponse)
      });
      
      
      await kaloriaKalkulator.getWeightData();
      
      
      expect(global.userWeight).toBe(70);
      expect(document.getElementById('userWeight').textContent).toBe('70 kg');
    });
  });

  describe('Eseménykezelők és inicializálás', () => {
    test('handleActivityLevelChange frissíti a felhasználói aktivitási szintet', () => {
      
      const event = {
        target: { value: 'active' }
      };
      
      
      kaloriaKalkulator.handleActivityLevelChange(event);
      
      
      expect(global.userActivityLevel).toBe('active');
    });

    test('initActivityLevelSelector létrehozza az aktivitási szint választót', () => {
      
      kaloriaKalkulator.initActivityLevelSelector();
      
      
      const selector = document.getElementById('activity-level-selector');
      expect(selector).not.toBeNull();
      expect(selector.tagName).toBe('SELECT');
      expect(selector.options.length).toBe(5);
      const selectedOption = Array.from(selector.options).find(option => option.selected);
      expect(selectedOption.value).toBe('moderate');
    });

    test('initProgressRing helyesen inicializálja a folyamatjelző gyűrűt', () => {
      
      kaloriaKalkulator.initProgressRing();
      
      
      const circle = document.querySelector('.progress-ring__circle');
      expect(circle.style.strokeDasharray).toBeTruthy();
      expect(circle.style.strokeDashoffset).toBeTruthy();
    });

    test('initCalorieCalculator meghívja az összes szükséges inicializáló függvényt', () => {
      
      kaloriaKalkulator.initActivityLevelSelector = jest.fn();
      kaloriaKalkulator.getUserData = jest.fn();
      kaloriaKalkulator.getWeightData = jest.fn();
      kaloriaKalkulator.getUserCalorieData = jest.fn();
      
      
      kaloriaKalkulator.initCalorieCalculator();
      
      
      expect(kaloriaKalkulator.initActivityLevelSelector).toHaveBeenCalled();
      expect(kaloriaKalkulator.getUserData).toHaveBeenCalled();
      expect(kaloriaKalkulator.getWeightData).toHaveBeenCalled();
      expect(kaloriaKalkulator.getUserCalorieData).toHaveBeenCalled();
    });
  });
});