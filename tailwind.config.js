import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/filament/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './vendor/masmerise/livewire-toaster/resources/views/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                'handwritten-text': ['HandwrittenFont', 'Roboto'],
                'dropcap-single-text': ['DropCapSingleFont', 'Roboto'],
                'dropcap-line-text': ['DropCapLineFont', 'Roboto'],
                'main-text': ['MainFont', 'Roboto'],
                'header-text': ['HeaderFont', 'Roboto'],
                'signature-text': ['SignatureFont', 'Roboto'],
                'body': [
                    'Inter', 
                    'ui-sans-serif', 
                    'system-ui', 
                    '-apple-system', 
                    'system-ui', 
                    'Segoe UI', 
                    'Roboto', 
                    'Helvetica Neue', 
                    'Arial', 
                    'Noto Sans', 
                    'sans-serif', 
                    'Apple Color Emoji', 
                    'Segoe UI Emoji', 
                    'Segoe UI Symbol', 
                    'Noto Color Emoji'
                ],
                sans: [ 'Figtree', ...defaultTheme.fontFamily.sans],
            },            
            colors: {
                transparent: 'transparent',
                current: 'currentColor',
                'white': '#ffffff',
                primary: {"50":"#eff6ff","100":"#dbeafe","200":"#bfdbfe","300":"#93c5fd","400":"#60a5fa","500":"#3b82f6","600":"#2563eb","700":"#1d4ed8","800":"#1e40af","900":"#1e3a8a","950":"#172554"},
                secondary: {"50":"#fffbeb","100":"#fef3c7","200":"#fde68a","300":"#fcd34d","400":"#fbbf24","500":"#f59e0b","600":"#d97706","700":"#b45309","800":"#92400e","900":"#78350f","950":"#451a03"},
                accent: {"50":"#fce4ec","100":"#f8bbd0","200":"#f48fb1","300":"#f06292","400":"#ec407a","500":"#e91e63","600":"#d81b60", "700":"#c2185b","800":"#ad1457","900":"#880e4f","950":"#6b0a3e"},
                custom: {"50":"#ede7f6","100":"#d1c4e9","200":"#b39ddb","300":"#9575cd","400":"#7e57c2","500":"#673ab7","600":"#5e35b1", "700":"#512da8","800":"#4527a0","900":"#311b92","950":"#211263"},
            },
            spacing: {
                'body-sm': '18px',
                'body-md': '32px',
                'body-lg': '64px',
                'body-xl': '128px'
            },
            animation: {
                typewriter: 'typewriter 2s steps(11) forwards',
                caret: 'typewriter 2s steps(11) forwards, blink 1s steps(11) infinite 2s',
                'infinite-scroll-slow': 'infinite-scroll 85s linear infinite',
                'infinite-scroll-norm': 'infinite-scroll 45s linear infinite',
                'infinite-scroll-fast': 'infinite-scroll 10s linear infinite',
                'infinite-scroll-bolt': 'infinite-scroll 3s linear infinite',
            },
            keyframes: {
                typewriter: {
                    to: {
                        left: '100%',
                    },
                },
                blink: {
                    '0%': {
                        opacity: '0',
                    },
                    '0.1%': {
                        opacity: '1',
                    },
                    '50%': {
                        opacity: '1',
                    },
                    '50.1%': {
                        opacity: '0',
                    },
                    '100%': {
                        opacity: '0',
                    },
                },
                'infinite-scroll': {
                    from: { transform: 'translateX(0)' },
                    to: { transform: 'translateX(-100%)' },
                }
            },
        },
    },
    plugins: [],
};
