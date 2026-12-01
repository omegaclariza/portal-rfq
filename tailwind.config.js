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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                navy: {
                    DEFAULT: '#0B2545',
                    50: '#F0F5FA',
                    100: '#E1EBF5',
                    200: '#B8CEE4',
                    300: '#8EB1D3',
                    400: '#4F81B5',
                    500: '#1D4E89',
                    600: '#133E6D',
                    700: '#0F3057',
                    800: '#0B2545',
                    900: '#07182D',
                },
                accent: {
                    DEFAULT: '#F28C28',
                    50: '#FEF6EE',
                    100: '#FDECDA',
                    200: '#FBD4AE',
                    300: '#F8BC82',
                    400: '#F5A455',
                    500: '#F28C28',
                    600: '#DB720E',
                    700: '#AB590B',
                    800: '#7B4008',
                    900: '#4D2805',
                },
            },
        },
    },

    plugins: [forms],
};
