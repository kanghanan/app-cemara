/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['ABeeZee', 'ui-sans-serif', 'system-ui'],
      },
      colors: {
        cemara: '#0aa982',
      },
    },
  },
  plugins: [],
}
