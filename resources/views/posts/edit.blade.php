<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-md mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Edit Post</h1>

    <form action="/posts/{{ $post['id'] }}" method="POST"
          class="bg-white p-6 rounded-xl shadow space-y-4">
        @csrf
        @method('PUT')

        <input name="title"
               value="{{ $post['title'] }}"
               class="w-full border p-2 rounded-lg">

        <textarea name="content"
                  class="w-full border p-2 rounded-lg">{{ $post['content'] }}</textarea>

        <button
            class="w-full bg-yellow-500 text-white py-2 rounded-lg hover:bg-yellow-600">
            Update
        </button>

    </form>

    <a href="/posts" class="block mt-4 text-blue-600">Back</a>

</div>

</body>
</html>