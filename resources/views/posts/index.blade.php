@extends('layout')

@section('content')

<div class="flex justify-between mb-6">
    <h1 class="text-2xl font-bold">Posts</h1>

    <a href="/posts/create"
       class="bg-blue-600 text-white px-4 py-2 rounded">
        Add Post
    </a>
</div>

@foreach($posts as $post)

<div class="bg-white p-5 mb-5 rounded-xl shadow hover:shadow-lg transition">

    <h2 class="text-lg font-bold">{{ $post->title }}</h2>

    <p class="text-gray-600">{{ $post->description }}</p>
    <p class="text-xs text-gray-400">
    {{ $post->slug }}
</p>

    <p class="text-sm text-gray-400">
        {{ $post->user->name ?? 'No User' }}
    </p>

 @if($post->image && file_exists(public_path('images/'.$post->image)))
    <img src="{{ asset('images/'.$post->image) }}"
         class="w-32 h-32 object-cover rounded mt-2">
@else
    <p class="text-sm text-gray-400">No Image</p>
@endif

    <div class="mt-3 flex gap-4">

        <a href="/posts/{{ $post->id }}">View</a>

        <a href="/posts/{{ $post->id }}/edit">Edit</a>

        <form method="POST" action="/posts/{{ $post->id }}">
            @csrf
            @method('DELETE')
            <button class="text-red-600">Delete</button>
        </form>

      
        @if($post->trashed())
    <a href="/restore/{{ $post->id }}" class="text-yellow-600">Restore</a>

    <a href="{{ route('posts.forceDelete',$post->id) }}"
       class="text-red-800">
       Delete Forever
    </a>
@endif

    </div>

</div>

@endforeach

@endsection