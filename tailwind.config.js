import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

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
                primary: {
                    DEFAULT: '#E8820C',
                    50: '#FFF4E6',
                    100: '#FFFBF5',
                    200: '#FED7AA',
                    300: '#FBBF24',
                    400: '#FCD34D',
                    500: '#E8820C',
                    600: '#D4720A',
                    700: '#B45309',
                    800: '#92400E',
                    900: '#78350F',
                },
                secondary: {
                    DEFAULT: '#6366F1',
                    50: '#EEF2FF',
                    500: '#6366F1',
                    900: '#312E81',
                },
                accent: {
                    DEFAULT: '#F59E0B',
                    50: '#FFFBEB',
                    500: '#F59E0B',
                },
                slate: {
                    950: '#020617',
                }
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Inter', 'sans-serif'],
            },
            borderRadius: {
                '2xl': '1rem',
                '3xl': '1.5rem',
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            boxShadow: {
                'premium': '0 20px 50px -12px rgba(0, 0, 0, 0.08)',
                'premium-hover': '0 30px 60px -12px rgba(0, 0, 0, 0.12)',
                'primary-glow': '0 10px 30px -5px rgba(10, 88, 202, 0.3)',
            },
            animation: {
                'float': 'float 6s ease-in-out infinite',
                'shimmer': 'shimmer 2s infinite linear',
                'gradient-x': 'gradient-x 15s ease infinite',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-20px)' },
                },
                shimmer: {
                    '0%': { transform: 'translateX(-100%)' },
                    '100%': { transform: 'translateX(100%)' },
                },
                'gradient-x': {
                    '0%, 100%': { 'background-position': '0% 50%' },
                    '50%': { 'background-position': '100% 50%' },
                }
            }
        },
    },

    plugins: [forms, typography],
};
