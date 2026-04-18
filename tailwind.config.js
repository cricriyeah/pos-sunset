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
                sans: ['Montserrat', ...defaultTheme.fontFamily.sans],
                serif: ['Montserrat', ...defaultTheme.fontFamily.sans],
            },
            spacing: {
                'sidebar': '16rem',
                'sidebar-collapsed': '5rem',
            },
            colors: {
                'sunset': {
                    'cream': 'rgba(44, 26, 14, 0.05)',
                    'sand': 'rgba(44, 26, 14, 0.1)',
                    'coffee': '#2C1A0E',
                    'terracotta': '#E6846A',
                    'brick': '#B5432E',
                    'emerald': '#53B076',
                },
                'page': {
                    'bg': 'rgba(44, 26, 14, 0.05)',
                    'bg-alt': 'rgba(44, 26, 14, 0.03)',
                    'text': '#2C1A0E',
                },
                'sc': {
                    'primary': '#2C1A0E',
                    'primary-dark': '#1a0f08',
                    'info': '#1E40AF', // Azul Oceánico Profundo
                    'warning': '#B45309', // Oro / Ocre Cálido
                    'danger': '#B91C1C', // Rojo Coral Intenso
                    'contrast': '#53B076',
                }
            },
            boxShadow: {
                'sutil': '0 1px 3px 0 rgba(0, 0, 0, 0.1)',
            },
            transitionProperty: {
                'standard': 'all',
            },
            transitionTimingFunction: {
                'standard': 'cubic-bezier(0.4, 0, 0.2, 1)',
            },
            transitionDuration: {
                '300': '300ms',
            }
        },
    },

    plugins: [forms],
};
