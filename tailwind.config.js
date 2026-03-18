import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',

    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                maven: ['Maven Pro', ...defaultTheme.fontFamily.sans],
                lato: ['Lato', ...defaultTheme.fontFamily.sans],
                ubuntu: ['"Ubuntu"', 'sans-serif'], // Add Ubuntu
            },
            colors:{
                primary: {
                    100: '#E5F1FF',  // Very light blue, background shade
                    200: '#B3D4FF',  // Lighter blue
                    300: '#80B8FF',  // Light blue, closer to text shades
                    400: '#4D9CFF',  // Moderate light blue
                    500: '#0038AE',  // Main primary blue (as requested)
                    600: '#003099',  // Slightly darker than primary
                    700: '#002680',  // Darker blue, heading towards navy
                    800: '#001966',  // Deep navy blue
                    900: '#00104D',  // Very dark blue, almost black
                  },
                secondary:{
                    100: '#f7f7f7',
                    500: '#d1d5db',
                }
            }
        },
    },
    plugins: [],
};
