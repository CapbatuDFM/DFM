import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** Token warna Renatha Living (CLAUDE.md, bagian UI). */
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Enums/*.php',
    ],

    theme: {
        extend: {
            colors: {
                charcoal: { DEFAULT: '#33373B', 2: '#42474C' },
                ink: '#23262A',
                muted: '#5E6266',
                slate: '#40444A',
                terracotta: { DEFAULT: '#9C4A33', hover: '#7E3A27', soft: '#F6E4DC', tint: '#FBF1EC' },
                lamp: '#F0924A',
                surface: { DEFAULT: '#F6F3F1', 2: '#F3F3F2', 3: '#EFEFEF' },
                line: { DEFAULT: '#E1E3E5', strong: '#D6D8DA', soft: '#E4E5E6' },
                success: { DEFAULT: '#24633A', soft: '#E1EFE3' },
                warning: { DEFAULT: '#7A4B00', soft: '#FEF3D6' },
                danger: { DEFAULT: '#B42318', soft: '#FCE0DE' },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['Manrope', '"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                kartu: '24px',
                input: '14px',
            },
        },
    },

    plugins: [forms({ strategy: 'class' })],
};
