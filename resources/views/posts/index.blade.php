<!DOCTYPE html>
<html>
<head>
    <title>Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Posts</h1>

        <a href="/posts/create"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Add Post
        </a>
    </div>

    @foreach($posts as $post)

    <div class="bg-white p-4 mb-4 rounded-xl shadow-sm hover:shadow-md transition">

        <h2 class="text-lg font-semibold">{{ $post['title'] }}</h2>

        <p class="text-gray-600 mt-2">{{ $post['content'] }}</p>

        <div class="mt-3 flex gap-4">

            <a href="/posts/{{ $post['id'] }}"
               class="text-green-600 hover:underline">
                View
            </a>

            <a href="/posts/{{ $post['id'] }}/edit"
               class="text-blue-600 hover:underline">
                Edit
            </a>

            <form action="/posts/{{ $post['id'] }}" method="POST"
                  onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button class="text-red-600 hover:underline">
                    Delete
                </button>
            </form>

        </div>

    </div>

    @endforeach

</div>

</body>
</html>