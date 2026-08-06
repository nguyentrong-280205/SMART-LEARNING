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
                ink: '#1C2333',
                paper: '#F1F0E8',
                teal: {
                    50: '#EAF3F0', 100: '#CFE6DE', 200: '#9FCDBD',
                    600: '#1F6F5C', 700: '#175A4A', 900: '#0F3B31',
                },
                amber: { 100: '#FBEBCF', 500: '#E8A33D', 700: '#B87A1F' },
                indigo: { 100: '#E7E6FC', 500: '#5B54E8', 700: '#423BC4' },
            },
            fontFamily: {
                display: ['"Space Grotesk"', 'sans-serif'],
                sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
            },
        },
    },
    plugins: [],
};