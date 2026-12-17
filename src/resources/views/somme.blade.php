<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somme de deux nombres</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <main class="rounded-lg bg-white p-8 text-center shadow-md">
        <h1 class="mb-4 text-2xl font-bold text-gray-800">Calcul de la somme</h1>
        <p class="text-xl text-gray-700">{{ $x }} + {{ $y }} = <strong class="text-blue-700">{{ $somme }}</strong></p>
    </main>
</body>
</html>