/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./public/**/*.php",
    "./admin/**/*.php",
    "./includes/**/*.php"
  ],
  theme: {
    extend: {
      colors: {
        fbci: {
          primary: "#012269",   // primary
          secondary: "#0051BA", // secondary
          text: "#7A7A7A",      // color-text
          accent: "#4A99D2",    // color-accent
          white: "#FFFFFF",     // color-1253320
          danger: "#E2472E",    // color-3f4558c
          navy: "#0A204E",      // color-eaa2604
          brown: "#4E2A19",     // color-47199a7
          ink: "#1C1C1C"        // color-d772c38
        }
      }
    },
  },
  plugins: [],
};
