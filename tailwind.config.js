import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                lodge: {
                    yellow: '#F5E498',
                    'yellow-hover': '#EED26D',
                    'yellow-light': '#FDF9E7',
                    'yellow-dark': '#CDB040',
                    dark: '#0D1420',
                    surface: '#131D2D',
                    card: '#192538',
                    border: 'rgba(255, 255, 255, 0.12)',
                },
                navy: {
                    950: '#0B111D',
                    900: '#101826',
                    850: '#142032',
                    800: '#19283F',
                    700: '#223654',
                    600: '#324C73',
                },
                teal: {
                    400: '#2DD4BF',
                    500: '#14B8A6',
                    600: '#0D9488',
                },
            },
            fontFamily: {
                sans: ['Inter', 'Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
                '6xl': '3rem',
            },
            boxShadow: {
                'lodge-pill': '0 10px 25px -5px rgba(245, 228, 152, 0.35)',
                'lodge-card': '0 25px 50px -12px rgba(0, 0, 0, 0.5)',
                'lodge-glass': '0 8px 32px 0 rgba(0, 0, 0, 0.37)',
            }
        },
    },
    plugins: [],
};
