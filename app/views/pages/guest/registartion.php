<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Regisztrálj a HealthPal platformra, ahol nyomon követheted egészségedet és fitnesz céljaidat.">
    <meta name="keywords" content="regisztráció, egészség, fitnesz, HealthPal, egészségügyi mentor, egészséges életmód">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>HealthPal - Regisztráció</title>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="current-time" id="current-time">
                <span id="time">00:00</span>
                <span id="am-pm">AM</span>
            </div>
            <a href="/" class="navbar-center">Health<span class="vastag">Pal</span></a>
            <div class="navbar-right">
                <a href="#faqs" class="nav-link">FAQs</a>
                <a href="#partners" class="nav-link">Partnereink</a>
                <div class="dropdown">
                    <button class="dropdown-toggle" id="dropdownButton">☰</button>
                    <div class="dropdown-menu">
                        <a href="#faqs" class="nav-link">FAQs</a>
                        <a href="#partners" class="nav-link">Partnereink</a>
                        <div class="sub-menu">
                            <a href="#section1" class="sub-nav-item">Főoldal</a>
                            <a href="#section2" class="sub-nav-item">Funkciók</a>
                            <a href="#section3" class="sub-nav-item">Rólunk</a>
                            <a href="#section4" class="sub-nav-item">Kapcsolat</a>
                            <a href="#section6" class="sub-nav-item">Bejelentkezés</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="sub-navbar">
        <div class="left-buttons">
            <a href="#section1" class="sub-nav-item">Főoldal</a>
            <a href="#section2" class="sub-nav-item">Funkciók</a>
            <a href="#section3" class="sub-nav-item">Rólunk</a>
            <a href="#section4" class="sub-nav-item">Kapcsolat</a>
        </div>
        <div class="right-buttons">
            <a href="#section6" class="sub-nav-item">Bejelentkezés</a>
        </div>
    </div>
    
    <header hidden>
        <h1>HealthPal - Regisztráció</h1>
    </header>
    
    <main>
        <section class="reg_container">
            <div class="left_section">
                <h2 class="fulopke" id="mentorGreeting">Szervusz! <br>Fülöp vagyok, <span class="vastag">én fogok segíteni neked!</span></h2>
                <img class="fulop-kepe" src="public/images/fulop.png" alt="">
                <div class="mutatkozz">
                    <p>Kérlek regisztrálj fel az oldalra!</p>
                </div>
            </div>
            <div class="right_section">
                <h1 class="reg-focim">Regisztráció</h1>
                <div class="progress-container">
                    <div class="progress-bar" id="progressBar" style="width: 0%;"></div>
                </div>

                <form class="reg-form" id="registrationForm">
                    
                    <div class="question" id="question1">
                        <label hidden for="username">Teljes Név:</label>
                        <input type="text" id="username" name="username" required placeholder="Teljes Név:">
                        
                        <label  hidden for="email">E-mail cím:</label>
                        <input type="email" id="email" name="email" required placeholder="E-mail cím:">
                        <div class="dual_input_row">
                        <label hidden for="birthday">Mikor születtél?</label>
                        <input type="text" id="birthday" name="birthday"  class="dir_input" required placeholder="Mikor születtél?">
                        
                        <label hidden for="gender">Nem:</label>
                        <select name="gender" id="gender" class="dir_input" required >
                            <option value="">Nem</option>
                            <option value="female">Nő</option>
                            <option value="male">Férfi</option>
                            <option value="other">Egyéb</option>
                        </select>
                    </div>
                        <div class="dual_input_row">
                            <label hidden for="password">Jelszó:</label>
                            <input type="password" class="dir_input" id="password" name="password" required placeholder="Jelszó:">
                            <label hidden for="password_confirmation">Jelszó megerősítése:</label>
                            <input type="password" class="dir_input" id="passwordConfirmation" name="password" required placeholder="Jelszó megerősítése:">
                        </div>
                        
                        <div class="button-container">
                            <button type="button" class="next-button" data-next="question2">Következő</button>
                        </div>
                    </div>

                   
                    <div class="question" id="question2" style="display: none;">
                        
                        <div class="dual_input_row">
                        <label hidden for="height">Magasság (cm)</label>
                        <input type="number" id="height" name="height" class="dir_input" placeholder="Magasság (cm)">
                        
                        <label hidden for="weight">Testsúly (kg)</label>
                        <input type="number" id="weight" name="weight" class="dir_input" placeholder="Testsúly (kg)">
                        </div>
                        <label hidden for="exerciseFrequency">Napi aktivitási szint</label>
                        <select name="exerciseFrequency" id="exerciseFrequency" required>
                            <option value="">Napi aktivitási szint</option>
                            <option value="never">Kevés (pl. ülő munkát végzek)</option>
                            <option value="occasionally">Normál (pl. tanár vagyok)</option>
                            <option value="regularly">Magas (pl napi szinten sportolok)</option>
                        </select>
                        
                        <label hidden for="goal">Mit szeretnél elérni?</label>
                        <select name="goal" id="goal" required>
                            <option value="">Mit szeretnél elérni?</option>
                            <option value="lose">Fogyni szeretnék</option>
                            <option value="monitoring">Csak az egészségem szeretném nyomon követni</option>
                            <option value="gain_weight">Tömeget szeretnék növelni</option>
                        </select>
                        
                        <label hidden for="allergy">Van allergiád?</label>
                        <select name="allergy" id="allergy" required>
                            <option value="">Van allergiád?</option>
                            <option value="yes">Majd az adatbázisból be kell tölteni dolgokat</option>
                            <option value="no">Nincs</option>
                        </select>
                        
                        <div class="button-container">
                            <button type="submit" class="next-button" data-next="question3">Következő</button>
                        </div>
                    </div>

                   
                    <div class="question" id="question3" style="display: none;">
                        
                        <label hidden for="med_allergies">Van-e gyógyszer allergiád?</label>
                        <select id="medAllergies" name="medAllergies" required>
                            <option value="">Van-e gyógyszer allergiád?</option>
                            <option value="yes">Igen</option>
                            <option value="no">Nem</option>
                            <option value="not_sure">Nem tudom</option>
                        </select>
                        
                        <label hidden for="medications">Jelenleg szedsz-e gyógyszert?</label>
                        <select id="medications" name="medications" required>
                            <option value="">Jelenleg szedsz-e gyógyszert?</option>
                            <option value="yes">Igen</option>
                            <option value="no">Nem</option>
                            <option value="occasionally">Néha</option>
                        </select>
                        
                        <label hidden for="healthConditions">Van-e egészségügyi problémád?</label>
                        <select id="healthConditions" name="healthConditions" required>
                            <option value="">Van-e egészségügyi problémád?</option>
                            <option value="yes">Igen</option>
                            <option value="no">Nem</option>
                            <option value="previously">Korábban volt</option>
                        </select>
                        
                        <label hidden for="chronic_disease">Van krónikus betegséged?</label>
                        <select id="chronicDisease" name="chronicDisease" required>
                            <option value="">Van krónikus betegséged?</option>
                            <option value="yes">Igen</option> 
                            <option value="no">Nem</option>
                            <option value="under_treatment">Kezelés alatt állok</option>
                        </select>
                        
                        <div class="button-container">
                            <button type="submit" class="next-button" data-next="summary">Összegzés</button>
                        </div>
                    </div>

                  
                    <div class="question" id="summary" style="display: none;">
						<h2>Összegzés</h2>
						<div id="summaryContent">
							
						</div>
						<div class="button-container">
					<button type="submit" class="next-button" data-next="terms">Felhasználási feltételek</button>
						</div>
					</div>
                   
                    <div class="question check_cont" id="terms" style="display: none;">
                        <h3 class="cb_cim">Kérjük, olvasd el a felhasználási feltételeket.</h3>
                        <div class="checkbox-group">
                            <label class="checkbox-container">
                                <input type="checkbox" name="terms" id="terms_checkbox" required>
                                <span class="custom-checkbox"></span>
                                Elfogadom a felhasználási feltételeket.
                            </label>
                            <label class="checkbox-container">
                                <input type="checkbox" id="data_protection_checkbox" name="data_protection" required>
                                <span class="custom-checkbox"></span>
                                Elfogadom az adatkezelési tájékoztatót.
                            </label>
                            <label class="checkbox-container">
                                <input type="checkbox" name="newsletter">
                                <span class="custom-checkbox"></span>
                                Hozzájárulok a hírlevél küldéséhez.
                            </label>
                        </div>
                        <div class="button-container">
                            <button type="submit" class="primary-button">Regisztrálj</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script type="module" src="public/js/script.js"></script>
    
    
    <script>
    document.getElementById('dropdownButton').addEventListener('click', function() {
        const dropdownMenu = this.nextElementSibling; 
        dropdownMenu.classList.toggle('show'); 
    });

    </script>
    <script>
  
        flatpickr("#birthday", {
            dateFormat: "Y-m-d",
            allowInput: true
        });
  
     
        function updateProgressBar() {
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            const progressPercentage = ((currentQuestionIndex + 1) / totalQuestions) * 100;

            progressBar.style.width = `${progressPercentage}%`;
            progressText.textContent = `${Math.round(progressPercentage)}% kész`;
        }

        function updateCurrentTime() {
    const currentTimeElement = document.getElementById('current-time');
    const now = new Date();
    const hours = now.getHours();
    const minutes = now.getMinutes();

   
    const displayHours = (hours % 12 || 12).toString().padStart(2, '0'); 
    const displayMinutes = minutes.toString().padStart(2, '0'); 
    const amPm = hours >= 12 ? 'PM' : 'AM';

    currentTimeElement.innerHTML = `<span id="time">${displayHours}:${displayMinutes}</span><span id="am-pm">${amPm}</span>`;
}


    


    setInterval(updateCurrentTime, 1000);
   
    updateCurrentTime();


    </script>
</body>
</html>