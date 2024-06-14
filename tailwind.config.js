import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'primary': {
                    50: '#E5F6FF',
                    100: '#CFEEFF',
                    200: '#A9DDFF',
                    300: '#76C3FF',
                    400: '#4097FF',
                    500: '#166AFF',
                    600: '#0053FF',
                    700: '#0055FF',
                    800: '#004CE2',
                    900: '#0135AE',
                    950: '#012073',
                },
                'secondary': {
                    50: '#F7F6EF',
                    100: '#ECE7D5',
                    200: '#DBCFAD',
                    300: '#C6B17E',
                    400: '#B4975A',
                    500: '#A5854D',
                    600: '#8E6C40',
                    700: '#725236',
                    800: '#614532',
                    900: '#543D2F',
                    950: '#301F18',
                },
            },
        },
    },

    plugins: [forms, typography],
};
