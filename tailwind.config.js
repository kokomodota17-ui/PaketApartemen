import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Navy
                primary: {
                    DEFAULT: '#1e3a8a',
                    50: '#eff4ff', 100: '#dbe6fe', 200: '#bfd0fc', 300: '#93b0f8',
                    400: '#6082ee', 500: '#3b5fd4', 600: '#2a47b3', 700: '#1e3a8a',
                    800: '#1a3070', 900: '#152558',
                },
                // Teal
                secondary: {
                    DEFAULT: '#0d9488',
                    50: '#f0fdfa', 100: '#ccfbf1', 200: '#99f6e4', 300: '#5eead4',
                    400: '#2dd4bf', 500: '#14b8a6', 600: '#0d9488', 700: '#0f766e',
                    800: '#115e59', 900: '#134e4a',
                },
                warning: {
                    DEFAULT: '#f59e0b',
                    50: '#fffbeb', 100: '#fef3c7', 200: '#fde68a', 500: '#f59e0b',
                    600: '#d97706', 700: '#b45309',
                },
                success: {
                    DEFAULT: '#16a34a',
                    50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0', 500: '#22c55e',
                    600: '#16a34a', 700: '#15803d',
                },
            },
            boxShadow: {
                soft: '0 1px 3px rgba(15,23,42,.06), 0 4px 14px rgba(15,23,42,.05)',
            },
        },
    },
    plugins: [forms],
};
