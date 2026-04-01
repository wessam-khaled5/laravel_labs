<!DOCTYPE html>
<html>
<head>
    <title>Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="mx-auto max-w-md px-4 py-8">

    <div class="bg-white p-6 rounded-xl shadow">

        <h1 class="text-xl font-bold">{{ $post['title'] }}</h1>

        <p class="text-gray-600 mt-3">
            {{ $post['content'] }}
        </p>

        <a href="/posts"
           class="mt-4 inline-block text-blue-600 hover:underline">
            Back
        </a>

    </div>

</div>

</body>
</html>