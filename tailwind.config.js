import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './app/Livewire/**/*.wire.php',
    ],
    theme: {
        extend: {
            colors: {
                'healing-teal': {
                    50: '#f0f9f9',
                    100: '#d9f2f2',
                    200: '#b8e5e5',
                    300: '#8cd2d2',
                    400: '#5ab8b8',
                    500: '#3f9c9c',
                    600: '#347e7e',
                    700: '#2d6767',
                    800: '#295454',
                    900: '#254747',
                    950: '#112a2a',
                },
                'healing-mint': {
                    50: '#f1fcf7',
                    100: '#def9ed',
                    200: '#bef2da',
                    300: '#8ee6bf',
                    400: '#56d19a',
                    500: '#30b77e',
                    600: '#229566',
                    700: '#1e7754',
                    800: '#1c5e44',
                    900: '#194e3a',
                    950: '#0a2b21',
                },
            },
            fontFamily: {
                sans: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                '2xl': '1.25rem',
            },
            boxShadow: {
                'soft': '0 4px 20px -2px rgba(0, 0, 0, 0.05), 0 2px 10px -2px rgba(0, 0, 0, 0.02)',
            }
        },
    },
    plugins: [],
};
