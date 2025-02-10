export const formData = [

  {
    id: "username",
    label: "Név",
    validate: value => {
      const nameRegex = /^[A-ZÁÉÍÓÖŐÚÜŰ][a-záéíóöőúüű]+(?: [A-ZÁÉÍÓÖŐÚÜŰ][a-záéíóöőúüű]+)*$/u;
      return nameRegex.test(value.trim()) && value.length <= 100;
    },
    errorMessage: "A név minden szónál nagy kezdőbetűvel kell kezdődjön, és legfeljebb 100 karakter lehet. (pl. Kiss Antal Péter)",
  },
  
  {
    id: "email",
    label: "E-mail",
    validate: value => /^[^\s@]+@[^\s@]+\.[^\s@]+$/
.test(value) && value.length >= 5 && value.length <= 255,
    errorMessage: "Az e-mail címnek érvényes formátumúnak kell lennie (pl. valaki@email.hu).",
  },
  {
    id: "birthday",
    label: "Születési dátum",
    validate: value => {
      const birthDate = new Date(value);
      const today = new Date();
      const age = today.getFullYear() - birthDate.getFullYear();
      return !isNaN(birthDate) && age >= 3 && age <= 128;
    },
    errorMessage: "Érvénytelen dátum vagy nem vagy még 3 éves.",
  },
  {
    id: "password",
    label: "Jelszó",
    validate: value => value.length >= 12 && value.length <= 255,
    errorMessage: "A jelszónak legalább 12 karakter hosszúnak kell lennie.",
  },
  {
    id: "passwordConfirmation",
    label: "Jelszó megerősítése",
    validate: (value, formData) => value === formData.password,
    errorMessage: "A jelszó megerősítése nem egyezik a jelszóval.",
  },
  {
    id: "height",
    label: "Magasság",
    validate: value => value >= 50 && value <=280,
  },
  {
    errorMessage: "A magasságot 50 és 280 cm között kell megadni.",
  },
  {
    id: "weight",
    label: "Testsúly",
    validate: value => value >= 3 && value <=300,
    errorMessage: "A testsúly 3 és 300 kg között lehet.",

  },
  {
    id: "exerciseFrequency",
    label: "Sport gyakoriság",
    validate: value => value !== '',
    errorMessage: "A sport gyakoriság megadása kötelező.",
  },
  {
    id: "goal",
    label: "Cél",
    validate: value => value !== '',
    errorMessage: "A cél megadása kötelező.",
  },
  {
    id: "allergy",
    label: "Allergia",
    validate: value => value !== '',
    errorMessage: "Kérjük, válasszon egy lehetőséget.",
  },
  {
    id: "medAllergies",
    label: "Gyógyszer allergia",
    validate: value => value !== '',
    errorMessage: "Kérjük, válasszon egy lehetőséget.",
  },
  {
    id: "medications",
    label: "Gyógyszer szedés",
    validate: value => value !== '',
    errorMessage: "Kérjük, válasszon egy lehetőséget.",
  },
  {
    id: "healthCondition",
    label: "Egészségügyi probléma",
    validate: value => value !== '',
    errorMessage: "Kérjük, válasszon egy lehetőséget.",
  },
  {
    id: "chronicDisease",
    label: "Krónikus betegség",
    validate: value => value !== '',
    errorMessage: "Kérjük, válasszon egy lehetőséget.",
  },
  {
    id: "gender",
    label: "Nem",
    validate: value => value !== '',
    errorMessage: "Kérjük, válasszon egy lehetőséget.",
  },
];
export default formData;