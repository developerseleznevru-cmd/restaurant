import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                royal: {
                    50: '#f3f0fa',
                    100: '#e6e0f4',
                    200: '#cfc3ea',
                    300: '#ac98d9',
                    400: '#866cc3',
                    500: '#5d47a8',
                    600: '#4a3689',
                    700: '#3a2a6e',
                    800: '#2c1f57',
                    900: '#211741',
                    950: '#17102b',
                },
                gold: {
                    50: '#fbf6e9',
                    100: '#f6ebcd',
                    200: '#eed89d',
                    300: '#f4d88f',
                    400: '#e9c161',
                    500: '#dca940',
                    600: '#c08d2b',
                    700: '#9c7121',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
