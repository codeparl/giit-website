import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config}  */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            screens:{
                "xxl":'1390px'
            },
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
                noto: ["noto", "light"],
                notolight: ["notolight"],
                notomedium: ["notomedium"],
            },
            colors: {
                "giit-orange": "#CE9A3A",
                giit: {
                    DEFAULT:"#8B4389",
                    50: "#fcf7fc",
                    100: "#f8eef9",
                    200: "#f1dcf2",
                    300: "#e6c0e7",
                    400: "#d79ad8",
                    500: "#c272c3",
                    600: "#a653a5",
                    700: "#8b4389",
                    800: "#70386d",
                    900: "#5d325a",
                    950: "#3b1739",
                },
            },
        },
    },

    plugins: [forms],
};
