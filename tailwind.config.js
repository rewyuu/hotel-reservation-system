/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      fontFamily: {
        ultrakill: ['"MedievalSharp"', 'serif'],
      },
      colors: {
        blood: '#8B0000',
        gold: '#FFD700',
        ash: '#1a1a1a',
      }
    },
  },
  plugins: [require('daisyui')],
  daisyui: {
    themes: [
      {
        ultrakill: {
          "primary": "#8B0000",
          "secondary": "#FFD700",
          "accent": "#ff0000",
          "neutral": "#1a1a1a",
          "base-100": "#0d0d0d",
          "base-content": "#ffffff",
        }
      }
    ],
    defaultTheme: "ultrakill",
  }
}