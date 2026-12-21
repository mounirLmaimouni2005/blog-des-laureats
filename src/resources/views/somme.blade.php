
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcul de somme</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md text-center">

        <h1 class="text-2xl font-bold mb-6">
            Calcul de somme
        </h1>

        <div class="flex justify-center gap-8 mb-6">
            <div>
                <p class="text-gray-500">X</p>
                <p class="text-3xl font-bold">{{ $x }}</p>
            </div>

            <div>
                <p class="text-gray-500">Y</p>
                <p class="text-3xl font-bold">{{ $y }}</p>
            </div>
        </div>

        <div class="bg-green-100 p-5 rounded-lg">
            <p class="text-gray-600">Résultat</p>
            <p class="text-4xl font-bold text-green-700">
                {{ $result }}
            </p>
        </div>

    </div>

</body>
</html>
























