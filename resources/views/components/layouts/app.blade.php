<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Area' }} | {{ config('app.name', 'Aura Luxury Spa') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        zinc: {
                            850: '#202024',
                        }
                    }
                }
            }
        }
    </script>
    @livewireStyles
</head>
<body class="bg-zinc-950 text-zinc-100 antialiased font-sans">
    {{ $slot }}
    @livewireScripts
</body>
</html>
