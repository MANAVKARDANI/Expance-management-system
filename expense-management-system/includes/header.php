<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Management System</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f4f5f7; 
            color: #1f2937; 
        }

        /* Glassmorphism & Cards */
        .glassmorphism { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px); 
            border: 1px solid rgba(255,255,255,0.4); 
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }

        /* Universal Container Padding Enhancement */
        main .max-w-7xl {
            padding-top: 2rem !important;
            padding-bottom: 3rem !important;
        }

        /* Beautiful Global Hover Effects for Cards/Containers */
        .bg-white.shadow, .bg-white.shadow-sm, .shadow-md, .shadow-lg {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f3f4f6;
        }
        .bg-white.shadow:hover, .bg-white.shadow-sm:hover, .shadow-md:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #e5e7eb;
        }

        /* Button Enhancements */
        button, a.bg-gray-900, input[type="submit"] {
            transition: all 0.25s ease-in-out !important;
        }
        button:hover, a.bg-gray-900:hover, input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(17, 24, 39, 0.2), 0 4px 6px -2px rgba(17, 24, 39, 0.1);
            filter: brightness(1.15);
        }

        /* Form Inputs & Focus states */
        input:not([type="checkbox"]):not([type="radio"]), select, textarea {
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.02);
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }
        input:focus, select:focus, textarea:focus {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px -2px rgba(17, 24, 39, 0.15) !important;
            border-color: #374151 !important;
        }

        /* Table Enhancements */
        tbody tr { 
            transition: all 0.2s ease; 
        }
        tbody.bg-white tr:hover { 
            background-color: #f8fafc !important; 
            transform: scale(1.001);
            box-shadow: inset 2px 0 0 0 #111827;
        }
        th {
            letter-spacing: 0.05em;
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }
        td {
            padding-top: 1.25rem !important;
            padding-bottom: 1.25rem !important;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
