import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php", // Quét các file Blade
    ],

    theme: {
        extend: {
            fontFamily: {
                // Bạn có thể cài font Nunito hoặc Quicksand từ Google Fonts sau, hiện tại dùng sans mặc định
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Thêm bảng màu Sakura (Hồng pastel)
                sakura: {
                    50: "#fdf2f8", // Nền siêu nhạt
                    100: "#fce7f3",
                    200: "#fbcfe8",
                    300: "#f9a8d4",
                    400: "#f472b6", // Hồng chủ đạo
                    500: "#ec4899", // Hover nút bấm
                    600: "#db2777",
                },
            },
        },
    },

    plugins: [forms],
};
