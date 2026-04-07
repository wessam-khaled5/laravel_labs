@extends('layout')

@section('content')
@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Posts</h1>

    <a href="/posts/create"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        Add Post
    </a>
</div>

@foreach($posts as $post)

<div class="bg-white p-4 mb-4 rounded-xl shadow hover:shadow-md">

    <h2 class="text-lg font-semibold">{{ $post->title }}</h2>

    <p class="text-gray-600 mt-2">{{ $post->description }}</p>

    <p class="text-sm text-gray-500 mt-1">
        By:{{ $post->user->name ?? 'No User' }}
    </p>

    <p class="text-xs text-gray-400">
        {{ $post->created_at->format('Y-m-d') }}
    </p>

    <div class="mt-3 flex gap-4">

        <a href="/posts/{{ $post->id }}"
           class="text-green-600 hover:underline">View</a>

        <a href="/posts/{{ $post->id }}/edit"
           class="text-blue-600 hover:underline">Edit</a>

        <form method="POST" action="/posts/{{ $post->id }}"
              onsubmit="return confirm('Delete?')">
            @csrf
            @method('DELETE')
           <button class="text-red-600 hover:underline cursor-pointer">
                Delete
            </button>
        </form>

    </div>

    @if($post->trashed())
        <a href="/restore/{{ $post->id }}"
           class="text-yellow-600 mt-2 inline-block">
           Restore
        </a>
    @endif

</div>

@endforeach

{{ $posts->links() }}

@endsection