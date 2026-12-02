import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                // Primary palette – Modern Nature
                'primary-green': '#07551C',   // dark green
                'secondary-yellow': '#FFD21C', // bright yellow
                'accent-turquoise': '#13C9CE', // turquoise accent
                // Backgrounds
                'cream-bg': '#F5F8E9',
                'pure-white': '#FFFFFF',
                // Supporting neutrals
                'dark-text': '#202820',
                'light-gray': '#F5F7F3',
            },
            fontFamily: {
                sans: ['Poppins', 'Nunito', 'ui-sans-serif', 'system-ui'],
            },
        },
    },
    plugins: [forms],
};
