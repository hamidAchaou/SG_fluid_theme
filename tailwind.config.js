module.exports = {
    content: [
      "./*.php",
      "./**/*.php",
      "./inc/**/*.php",
      "./template-parts/**/*.php",
      "./assets/**/*.js",
    ],
    theme: {
      extend: {
        colors: {
          primary: "#0056b3",
          secondary: "#28a745",
          accent: "#ff6b35",
          dark: "#1a365d",
          graytext: "#4a5568",
          light: "#f7fafc",
        },
        fontFamily: {
          heading: ["Poppins", "system-ui", "-apple-system", "sans-serif"],
          body: ["Inter", "system-ui", "-apple-system", "sans-serif"],
        },
        animation: {
          fadeIn: "fadeIn 1.2s ease-in-out",
          slideUp: "slideUp 0.8s ease-out",
          pulseGlow: "pulseGlow 2s infinite",
          float: "float 3s ease-in-out infinite",
        },
        keyframes: {
          fadeIn: {
            "0%": { opacity: "0" },
            "100%": { opacity: "1" },
          },
          slideUp: {
            "0%": { transform: "translateY(30px)", opacity: "0" },
            "100%": { transform: "translateY(0)", opacity: "1" },
          },
          pulseGlow: {
            "0%, 100%": { boxShadow: "0 0 0 0 rgba(0, 86, 179, 0.4)" },
            "50%": { boxShadow: "0 0 20px 10px rgba(0, 86, 179, 0)" },
          },
          float: {
            "0%, 100%": { transform: "translateY(0)" },
            "50%": { transform: "translateY(-10px)" },
          },
        },
        boxShadow: {
          magical: "0 10px 30px -10px rgba(0, 86, 179, 0.5)",
          card: "0 4px 20px rgba(0, 0, 0, 0.1)",
          deep: "0 20px 50px -15px rgba(0, 0, 0, 0.2)",
        },
      },
    },
    plugins: [],
  }