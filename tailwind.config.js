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
                primary: '#007bff',  // Custom Blue color for accents, buttons, etc.
                secondary: '#6c757d', // Custom Gray color for borders, text, etc.
                background: '#ffffff', // White background color
                darkBlue: '#1E3A8A', // A darker blue for certain elements (optional)
                lightGray: '#f8f9fa', // Light gray background or sections
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};

