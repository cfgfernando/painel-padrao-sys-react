import forms from '@tailwindcss/forms';
import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.{js,jsx,ts,tsx}',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Libre Franklin', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                'primary-dark': '#0f172a',
                'accent': {
                    DEFAULT: '#2563eb',
                    hover: '#1d4ed8',
                },
                'background': '#f1f5f9',
                'card-bg': '#ffffff',
                'border-color': '#e2e8f0',
                'text-muted': '#64748b',
                'success': '#22c55e',
                'warning': '#f59e0b',
                'danger': '#ef4444',
                
                // Compatibility palette extensions
                primary: {
                    DEFAULT: '#1c2434',
                    dark: '#0f172a',
                    light: '#64748b',
                    soft: '#2563eb',
                },
                surface: {
                    DEFAULT: '#FFFFFF',
                    dim: '#d6dade',
                    low: '#f0f4f8',
                },
            },
            boxShadow: {
                'sm': '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
                'md': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
            }
        },
    },

    plugins: [forms],
};
