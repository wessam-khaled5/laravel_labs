@extends('layout')

@section('content')

<div class="bg-white p-6 rounded-xl shadow">

   <h1 class="text-xl font-bold">{{ $post->title }}</h1>

<p>{{ $post->description }}</p>

<p>{{ $post->user->name }}</p>

{{-- 🔥 عرض الصورة --}}
@if($post->image)
    <img src="{{ asset('images/'.$post->image) }}"
         class="w-48 mt-4 rounded">
@endif

    <h3 class="font-bold">Comments</h3>

    @foreach($post->comments as $comment)
        <p class="bg-gray-100 p-2 rounded mt-2">
            {{ $comment->content }}
        </p>
    @endforeach

    <form method="POST" action="/comments" class="mt-4">
    @csrf

    <input name="content"
           placeholder="Add comment"
           class="border p-2 w-full rounded">

    <input type="hidden" name="post_id" value="{{ $post->id }}">

    <button class="bg-blue-600 text-white px-3 py-2 mt-2 rounded">
        Add Comment
    </button>

    </form>

    <a href="/posts" class="block mt-4 text-blue-600">Back</a>

</div>

@endsection