
const Utils = {
    formatLabel: function(key) {
        const labels = {
            username: 'Teljes név',
            email: 'Email cím',
            birthday: 'Születési dátum',
            gender: 'Nem',
            height: 'Magasság',
            weight: 'Testsúly',
            exerciseFrequency: 'Aktivitási szint',
            goal: 'Cél',
            allergy: 'Allergia',
            medAllergies: 'Gyógyszerallergia',
            medications: 'Gyógyszerszedés',
            healthConditions: 'Egészségügyi problémák',
            chronicDisease: 'Krónikus betegség'
        };
        return labels[key] || key;
    },

    formatValue: function(key, value) {
        const valueMappers = {
            gender: {
                male: 'Férfi',
                female: 'Nő',
                other: 'Egyéb'
            },
            exerciseFrequency: {
                never: 'Kevés (ülő munka)',
                occasionally: 'Normál (pl. tanár)',
                regularly: 'Magas (napi sportolás)'
            },
            goal: {
                lose: 'Fogyni szeretnék',
                monitoring: 'Egészség nyomon követése',
                gain_weight: 'Tömeget szeretnék növelni'
            }
        };
        const commonResponses = {
            yes: 'Igen',
            no: 'Nem',
            not_sure: 'Nem tudom',
            occasionally: 'Alkalmanként',
            previously: 'Korábban volt',
            under_treatment: 'Kezelés alatt'
        };
        if (key === 'height') return `${value} cm`;
        if (key === 'weight') return `${value} kg`;

        return valueMappers[key]?.[value] || commonResponses[value] || value;
    }
};