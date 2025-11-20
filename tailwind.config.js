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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
<<<<<<< HEAD
=======
            // MENAMBAHKAN PALET WARNA ANDA DI SINI
            colors: {
                brand: {
                    black: '#121212',    // Background utama
                    primary: '#4F08DF',  // Tombol utama / Header
                    violet: '#9747FF',   // Aksen terang / Hover
                    magenta: '#D22DC2',  // Aksen sekunder / Call to Action
                    darkp: '#8A12C2',    // Varian ungu gelap
                    lilac: '#C7ADFF',    // Teks secondary / Border halus
                }
            }
>>>>>>> origin/frontend/ui-revamp
        },
    },

    plugins: [forms],
<<<<<<< HEAD
};
=======
};
>>>>>>> origin/frontend/ui-revamp
