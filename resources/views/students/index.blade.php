<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Evidence Studentů</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto bg-white shadow-xl rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-indigo-600 flex justify-between items-center text-white">
            <h1 class="text-2xl font-bold uppercase">Seznam Studentů</h1>
            <a href="{{ route('students.create') }}" class="bg-white text-indigo-600 px-4 py-2 rounded font-bold hover:bg-gray-100">Nový Student</a>
        </div>
        <div class="p-6">
            @if(session('status'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 border border-green-400 rounded">
                    {{ session('status') }}
                </div>
            @endif
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="p-3 font-semibold text-sm uppercase text-gray-600">Jméno a Příjmení</th>
                        <th class="p-3 font-semibold text-sm uppercase text-gray-600">Třída</th>
                        <th class="p-3 font-semibold text-sm uppercase text-gray-600 text-center">Průměr</th>
                        <th class="p-3 font-semibold text-sm uppercase text-gray-600 text-right">Akce</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 font-medium">{{ $student->last_name }} {{ $student->first_name }}</td>
                        <td class="p-3 text-gray-600">{{ $student->class_name }}</td>
                        <td class="p-3 text-center font-bold">{{ $student->average_grade }}</td>
                        <td class="p-3 text-right flex justify-end gap-3">
                            <a href="{{ route('students.edit', $student) }}" class="text-blue-600 hover:underline">Upravit</a>
                            <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Opravdu smazat?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline">Smazat</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>