<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Přidat nového studenta</h2>
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Jméno</label>
                <input type="text" name="first_name" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Příjmení</label>
                <input type="text" name="last_name" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Třída</label>
                <input type="text" name="class_name" class="w-full border p-2 rounded" placeholder="např. 4.B" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Průměrný prospěch</label>
                <input type="number" step="0.01" name="average_grade" class="w-full border p-2 rounded" placeholder="1.00" required>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold">Uložit studenta</button>
                <a href="{{ route('students.index') }}" class="text-gray-600 hover:underline">Zpět</a>
            </div>
        </form>
    </div>
</body>
</html>