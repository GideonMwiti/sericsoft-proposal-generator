<!DOCTYPE html>
<html>
<head>
    <title>Proposal Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10 font-sans">
    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-md border-t-4 border-blue-600">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Sericsoft Proposal Gen</h2>
        <form action="/generate" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-2">Client Name</label>
                <input type="text" name="client_name" placeholder="e.g. Max Innovations" required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-2">Project Scope</label>
                <textarea name="project_description" rows="4" placeholder="Describe the software features..." required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Total Price (Ksh)</label>
                <input type="number" name="price" placeholder="50000" required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded hover:bg-blue-700 transition duration-200">Generate Professional Proposal</button>
        </form>
    </div>
</body>
</html>