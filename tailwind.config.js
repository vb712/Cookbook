import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    safelist: [
        // Dynamic palette classes used in styleguide + components
        { pattern: /^(bg|text|border)-(cream|ivory|ink|espresso|wine|tomato|burnt|mustard|sage|olive|rose|cocoa)$/ },
        { pattern: /^(bg|text|border)-(cream|ivory|ink|espresso|wine|tomato|burnt|mustard|sage|olive|rose|cocoa)\/(10|20|30|40|50|60|70|80|90)$/ },
    ],
    theme: {
        extend: {
            colors: {
                cream:    '#F5EBD8',
                ivory:    '#FAF3E3',
                ink:      '#1F1A14',
                espresso: '#3C2A1E',
                wine:     '#6A1B1A',
                tomato:   '#D14B3D',
                burnt:    '#E27849',
                mustard:  '#E8B53B',
                sage:     '#7B8E5C',
                olive:    '#3F4A2A',
                rose:     '#D8A28A',
                cocoa:    '#4A2C1A',
            },
            fontFamily: {
                display: ['Fraunces', 'serif'],
                doodle:  ['Caveat', 'cursive'],
                sans:    ['Inter', 'system-ui', 'sans-serif'],
                chip:    ['Archivo', 'sans-serif'],
                hand:    ['"Shadows Into Light Two"', 'cursive'],
            },
            boxShadow: {
                'paper-sm': '4px 4px 0 #1F1A14',
                'paper':    '6px 6px 0 #1F1A14',
                'paper-lg': '10px 10px 0 #1F1A14',
            },
            backgroundImage: {
                'grain':   "url('/img/textures/paper-grain.png')",
                'doodles': "url('/img/textures/doodle-pattern.svg')",
            },
            transitionTimingFunction: {
                'bounce-soft': 'cubic-bezier(0.34, 1.56, 0.64, 1)',
            },
            fontSize: {
                'display-xl': ['8rem',   { lineHeight: '0.85', letterSpacing: '-0.02em' }],
                'display-lg': ['5rem',   { lineHeight: '0.9',  letterSpacing: '-0.02em' }],
                'display-md': ['3.5rem', { lineHeight: '0.95', letterSpacing: '-0.015em' }],
            },
        },
    },
    plugins: [forms],
};
