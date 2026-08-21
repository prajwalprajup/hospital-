import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            colors: {
                primary: {
                    50: '#f0f5fa',
                    100: '#dbe7f3',
                    200: '#bcd2e8',
                    300: '#8fb5d9',
                    400: '#5c92c7',
                    500: '#3574b3',
                    600: '#1f5c99',
                    700: '#16497d',
                    800: '#0f3a66',
                    900: '#003366',
                    DEFAULT: '#003366',
                },
                'background-light': '#f5f7f8',
                'background-dark': '#0f1923',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Inter', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
