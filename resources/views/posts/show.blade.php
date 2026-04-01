<!DOCTYPE html>
<html>
<head>
    <title>Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-md mx-auto p-6">

    <div class="bg-white p-6 rounded-xl shadow">

        <h1 class="text-xl font-bold">{{ $post['title'] }}</h1>

        <p class="text-gray-600 mt-3">
            {{ $post['content'] }}
        </p>

        <a href="/posts"
           class="mt-4 inline-block text-blue-600">
            ← Back
        </a>

    </div>

</div>

</body>
</html>