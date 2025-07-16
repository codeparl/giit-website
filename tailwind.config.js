import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";
const plugin = require("tailwindcss/plugin");
const search = require("./resources/css/searchOverlay");
const overlay = require("./resources/css/overlay");

/** @type {import('tailwindcss').Config}  */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        textShadow: {
      sm: '1px 1px 2px rgba(0, 0, 0, 0.25)',
      DEFAULT: '2px 2px 4px rgba(0, 0, 0, 0.25)',
      lg: '3px 3px 6px rgba(0, 0, 0, 0.3)',
    },
        extend: {
            screens:{
                "xxl":'1390px'
            },
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
                noto: ["noto", "light"],
                notolight: ["notolight"],
                notobold: ["notobold"],
                notomedium: ["notomedium"],
                notoligter:["notoligter"],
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
                primary: {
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
                badge1: {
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
            animation: {
                fade: "fadeIn 0.2s linear",
                marquee: "marquee 12s infinite linear",
                fadeInDown: "fadeInDown 0.33s linear forwards",
            },

            // this is actual animation
            keyframes: (theme) => ({
                fadeIn: {
                    "0%": { opacity: 0 },
                    "100%": { opacity: 1 },
                },
                marquee: {
                    "0% ": {
                        transform: "translateX(0)",
                    },
                    "100%": {
                        transform: "translateX(-100%)",
                    },
                },
                fadeInDown: {
                    "0%": {
                        opacity: 0,
                        transform: "scale(0)",
                    },
                    "100%": { opacity: 1, transform: "scale(1)" },
                },
            }),
        },
    },

    plugins: [forms,
        require("@tailwindcss/typography"),
        require('tailwindcss-textshadow'),
        plugin(function ({ addComponents }) {
            addComponents(search);
            addComponents(overlay);
        }),
        plugin(function({ matchUtilities, theme }) {
            matchUtilities(
              {
                'translate-z': (value) => ({
                  '--tw-translate-z': value,
                  transform: ` translate3d(var(--tw-translate-x), var(--tw-translate-y), var(--tw-translate-z)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))`,
                }), // this is actual CSS
              },
              { values: theme('translate'), supportsNegativeValues: true }
            )
          })

    ],
};
