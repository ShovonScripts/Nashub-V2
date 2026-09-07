import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                orange: {
                    50: '#fef3ef',
                    100: '#fde3d8',
                    200: '#fac7b0',
                    300: '#f6a588',
                    400: '#f27c5a',
                    500: '#d44a26',
                    600: '#b93618',
                    700: '#9d2b14',
                    800: '#7f220f',
                    900: '#5c1a0d',
                    950: '#3d1108',
                },
                brand: {
                    50: '#fef3ef',
                    100: '#fde3d8',
                    200: '#fac7b0',
                    300: '#f6a588',
                    400: '#f27c5a',
                    500: '#d44a26',
                    600: '#b93618',
                    700: '#9d2b14',
                    800: '#7f220f',
                    900: '#5c1a0d',
                },
                surface: {
                    light: '#ffffff',
                    DEFAULT: '#f5f5f4',
                    dark: '#050505',
                },
            },
        },
    },

    plugins: [forms],
};
