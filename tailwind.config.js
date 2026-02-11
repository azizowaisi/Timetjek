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
                timetjek: {
                    primary: '#1a75b5',
                    'primary-dark': '#1a75b5',
                    'primary-light': '#1a75b5',
                    dark: '#0f172a',
                    muted: '#64748b',
                },
            },
        },
    },

    plugins: [forms],
};
