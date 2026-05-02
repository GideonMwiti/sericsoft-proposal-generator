<!DOCTYPE html>
<html>
<head>
    <title>Proposal - {{ $client_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style> @media print { .no-print { display: none; } } </style>
</head>
<body class="bg-gray-50 p-6 md:p-12">
    <div class="max-w-3xl mx-auto bg-white p-12 shadow-sm border rounded">
        <div class="flex justify-between items-start mb-8 border-b pb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-blue-800">Sericsoft Innovations Ltd</h1>
                <p class="text-gray-500">Custom Software & Project Management</p>
            </div>
            <div class="text-right">
                <p class="font-bold uppercase tracking-widest text-xs text-gray-400">Proposal For</p>
                <p class="text-lg font-semibold">{{ $client_name }}</p>
            </div>
        </div>

        <section class="mb-8">
            <h2 class="text-xl font-bold text-gray-800 mb-3 underline">Project Objective</h2>
            <p class="text-gray-700 leading-relaxed">{{ $project_description }}</p>
        </section>

        <section class="mb-10 bg-blue-50 p-6 rounded-lg">
            <h2 class="text-xl font-bold text-blue-900 mb-2 font-mono italic">Investment Summary</h2>
            <p class="text-3xl font-black text-blue-700">Ksh {{ number_format($price) }}</p>
            <p class="text-xs text-blue-500 mt-2">*Inclusive of initial maintenance and support.</p>
        </section>

        <div class="grid grid-cols-2 gap-10 mt-12 pt-8 border-t">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase">Authorized By</p>
                <div class="mt-8 border-b border-gray-300 w-full"></div>
                <p class="mt-2 text-sm font-bold text-gray-800">Gideon Mwiti, CEO</p>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase">Accepted By (Client)</p>
                <div class="mt-8 border-b border-gray-300 w-full"></div>
                <p class="mt-2 text-sm font-bold text-gray-800">{{ $client_name }}</p>
            </div>
        </div>

        <div class="mt-12 no-print flex gap-4 justify-center">
            <button onclick="window.print()" class="bg-green-600 text-white px-6 py-2 rounded-full font-bold hover:bg-green-700 shadow-lg">Download as PDF</button>
            <a href="/" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-bold hover:bg-gray-300">Create New</a>
        </div>
    </div>
</body>
</html>