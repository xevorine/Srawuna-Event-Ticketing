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
                    50: '#FDF2F4',
                    100: '#FCE5E8',
                    200: '#F7C6CF',
                    300: '#F19CA9',
                    400: '#E86B7F',
                    500: '#DE3A57',
                    600: '#D9485F', // Original base
                    700: '#B8324A', // Original dark
                    800: '#9C273C',
                    900: '#852436',
                    950: '#4A0E1A',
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
            animation: {
                blob: "blob 7s infinite",
            },
            keyframes: {
                blob: {
                    "0%": {
                        transform: "translate(0px, 0px) scale(1)",
                    },
                    "33%": {
                        transform: "translate(30px, -50px) scale(1.1)",
                    },
                    "66%": {
                        transform: "translate(-20px, 20px) scale(0.9)",
                    },
                    "100%": {
                        transform: "translate(0px, 0px) scale(1)",
                    },
                },
            },
        },
    },

    plugins: [forms],
};
