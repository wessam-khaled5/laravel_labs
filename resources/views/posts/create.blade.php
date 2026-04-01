<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-md mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Add Post</h1>

    <form action="/posts" method="POST"
          class="bg-white p-6 rounded-xl shadow space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium">Title</label>
            <input name="title"
                   class="w-full border p-2 rounded-lg mt-1">
        </div>

        <div>
            <label class="block text-sm font-medium">Content</label>
            <textarea name="content"
                      class="w-full border p-2 rounded-lg mt-1"></textarea>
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