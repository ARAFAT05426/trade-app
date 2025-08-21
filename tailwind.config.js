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
            screens: {
                xs: '360px',
                sm: '480px',
                md: '640px',
                lg: '820px',
                xl: '1080px',
                '2xl': '1280px',
                '3xl': '1600px',
                '4xl': '1920px',
            },
            container: {
                center: true,
                padding: {
                    DEFAULT: '1rem',
                    sm: '1.5rem',
                    md: '2rem',
                    lg: '3rem',
                    xl: '3.5rem',
                    '2xl': '4rem',
                    '3xl': '5rem',
                },
                screens: {
                    xs: '100%',
                    sm: '500px',
                    md: '640px',
                    lg: '800px',
                    xl: '960px',
                    '2xl': '1150px',
                    '3xl': '1420px',
                },
            },
            fontFamily: {
                inter: ['Inter', 'sans-serif'],
                montserrat: ['Montserrat', 'serif']
            },
            fontSize: {
                xsm: ['0.5rem', { lineHeight: '0.5rem' }],
                xxs: ['0.625rem', { lineHeight: '0.75rem' }],
            },
            colors: {
                body: "#F8F8FFBF",
                carbon: "#232323",
                dark: "#1c1c1c",
                primary: "#00D094",
                secondary: "#1E293B",
                accent: "#F3F4F6",
                muted: "#2e2d2d",
                danger: "#EF4444",
                success: "#22C55E",
            },
            borderWidth: {
                '0.25': '0.25px',
                '0.5': '0.5px',
                '0.7': '0.7px',
                '1.5': '1.5px',
                '2.5': '2.5px',
                '3': '3px',
                '3.5': '3.5px',
            },
            // Border Radius
            borderRadius: {
                'xs': '1',
            },

            aspectRatio: {
                '4/3': '4 / 3',
                '3/2': '3 / 2',
                '2/3': '2 / 3',
                '9/16': '9 / 16',
                '16/8': '16 / 8',
                '16/9': '16 / 9',
            },

            zIndex: {
                '1': '1',
                '2': '2',
                '2.5': '2.5',
                '3': '3',
                '3.5': '3.5',
                '4': '4',
                '5': '5',
                '9999': '9999',
            },

            keyframes: {
                'fade-in-up': {
                    from: { transform: 'translateY(12.5%)', opacity: '0' },
                    to: { transform: 'translateY(0)', opacity: '1' },
                },
                'fade-in-down': {
                    from: { transform: 'translateY(-12.5%)', opacity: '0' },
                    to: { transform: 'translateY(0)', opacity: '1' },
                },
                'fade-in': { from: { opacity: '0' }, to: { opacity: '1' } },
                'zoom-in': {
                    from: { transform: 'scale(0.5)', opacity: '0' },
                    to: { transform: 'scale(1)', opacity: '1' },
                },
                'zoom-out': {
                    from: { transform: 'scale(1)', opacity: '1' },
                    to: { transform: 'scale(0.5)', opacity: '0' },
                },
                'slide-left-right': {
                    '0%': { transform: 'translateY(-12.5%)' },
                    '50%': { transform: 'translateY(0)' },
                    '100%': { transform: 'translateY(-12.5%)' },
                },
            },
            animation: {
                'fade-in': 'fade-in 0.5s ease-in forwards',
                'fade-in-up': 'fade-in-up 0.35s ease-in forwards',
                'fade-in-down': 'fade-in-down 0.35s ease-in forwards',
                'zoom-in': 'zoom-in 0.25s ease-out forwards',
                'zoom-out': 'zoom-out 0.25s ease-out forwards',
                'slide-left-right': 'slide-left-right 7.5s ease-in-out infinite',
            },
        },
    },

    plugins: [forms],
};
