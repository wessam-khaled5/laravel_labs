<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="mx-auto max-w-md px-4 py-8">

    <h1 class="text-2xl font-bold mb-6">Add Post</h1>

    <form class="space-y-4 bg-white p-6 rounded-xl shadow">

        <div>
            <label class="text-sm font-medium">Title</label>
            <input type="text"
                   class="w-full border rounded-lg p-2 mt-1">
        </div>

        <div>
            <label class="text-sm font-medium">Content</label>
            <textarea
                class="w-full border rounded-lg p-2 mt-1"></textarea>
        </div>

        <button
            class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
            Save
        </button>

    </form>

    <a href="/posts" class="block mt-4 text-blue-600">Back</a>

</div>

</body>
</html>