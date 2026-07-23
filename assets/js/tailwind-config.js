tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                brand: {
                    orange: "#f97316",
                    "orange-hover": "#ea580c",
                    "orange-light": "#ffedd5",
                    dark: "#09090b",
                    cardDark: "#18181b",
                    borderDark: "#27272a"
                }
            },
            borderRadius: {
                "DEFAULT": "0.25rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "2xl": "1rem",
                "3xl": "1.5rem",
                "4xl": "2rem",
                "full": "9999px"
            },
            fontFamily: {
                sans: ["Geist", "Inter", "sans-serif"],
                heading: ["Montserrat", "sans-serif"],
                "body-lg": ["Inter", "sans-serif"],
                "body-md": ["Inter", "sans-serif"],
                "headline-xl": ["Montserrat", "sans-serif"],
                "headline-md": ["Montserrat", "sans-serif"],
                "label-md": ["Geist", "sans-serif"]
            }
        }
    }
};
