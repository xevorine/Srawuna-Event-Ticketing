import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    600: '#D9485F',
                    700: '#B8324A',
                },
                teal: {
                    600: '#0F766E',
                },
                ink: {
                    700: '#404040',
                    950: '#171717',
                },
                canvas: '#F7F7F5',
                surface: '#FFFFFF',
                border: '#DADAD7',
                warning: '#B45309',
                danger: '#B42318',
            },
        },
    },

    plugins: [forms],
};
