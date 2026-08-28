/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
    './resources/**/*.ts',
    './resources/**/*.tsx',
    './resources/**/*.vue',
    './resources/**/*.jsx',
    './resources/**/*.tsx',
    './resources/js/**/*.js',
    './resources/css/**/*.css',
    './app/**/*.php',
  ],
  theme: {
    extend: {
      colors: {
          primary: '#3B82F6', // Tailwind emerald-like accent
      },
      fontFamily: {
          sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif']
      },
    },
  },
  darkMode: 'class',
  plugins: [],
};
