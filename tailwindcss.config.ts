/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./node_modules/flowbite/**/*.js",
    ],
    theme: {
        extend: {
            animation: {
                "slide-in": "slideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1)",
                "fade-in": "fadeIn 0.3s ease-out",
                "scale-in": "scaleIn 0.2s ease-out",
                progress: "progress 5s linear infinite",
            },
            keyframes: {
                slideIn: {
                    "0%": { transform: "translateX(100%)" },
                    "100%": { transform: "translateX(0)" },
                },
                fadeIn: {
                    "0%": { opacity: "0" },
                    "100%": { opacity: "1" },
                },
                scaleIn: {
                    "0%": { transform: "scale(0.8)", opacity: "0" },
                    "100%": { transform: "scale(1)", opacity: "1" },
                },
                progress: {
                    "0%": { width: "0%" },
                    "100%": { width: "100%" },
                },
            },
        },
    },
    plugins: [require("flowbite/plugin")],
};
