<!DOCTYPE html>
<html>
<head>
    <title>Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="mx-auto max-w-screen-md px-4 py-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Posts</h1>

        <a href="/posts/create"
           class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            Add Post
        </a>
    </div>

    @foreach($posts as $post)

    <div class="rounded-xl border bg-white p-4 mb-4 shadow-sm hover:shadow-md transition">

        <h2 class="text-lg font-semibold">{{ $post['title'] }}</h2>

        <p class="text-gray-600 mt-2">
            {{ $post['content'] }}
        </p>

        <a href="/posts/{{ $post['id'] }}"
           class="text-blue-600 mt-3 inline-block hover:underline">
            Read more 
        </a>

    </div>

    @endforeach

</div>

</body>
</html>