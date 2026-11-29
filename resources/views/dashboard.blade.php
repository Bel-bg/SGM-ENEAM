{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tableau de bord - SGM ENEAM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cloudflare.com">
</head>
<body class="bg-[#F4F6F9] text-slate-800 font-sans antialiiased">
    <nav class="bg-white border-b border-slate-200 px-6 py-3 sticky top-0 z-50">
        <div class="max-w 7xl-auto flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xs">
                    ENEAM
                </div>
                <span class="text-sm font-semibold text-slate-700 leading-tight">
                    Ecole Nationale d'Economie<br>Appliquée et de Management
                </span>
            </div>

            <div class="hidden md:flex items-center space-x-6 text-xs font-semibold tracking-wider text-slate-600 uppercase">
                <a href="#" class="hover:text-blue-600">L'ENEAM <i class="fa-solid fa-chevron-down text-[10px] ml-1"></i></a>
                <a href="#" class="hover:text-blue-600">Formation <i class="fa-solid fa-chevron-down text-[10px] ml-1"></i></a>
                <a href="#" class="hover:text-blue-600">Recherches <i class="fa-solid fa-chevron-down text-[10px] ml-1"></i></a>
                <a href="#" class="hover:text-blue-600">Etudiants <i class="fa-solid fa-chevron-down text-[10px] ml-1"></i></a>           
            </div>

        </div>
    </nav>
    
</body>
</html>