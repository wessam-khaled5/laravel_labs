@extends('layout')

@section('content')

<h1 class="text-2xl font-bold mb-6">Edit Post</h1>

<form method="POST" action="{{ route('posts.update',$post->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input name="title" value="{{ $post->title }}" class="border p-2 w-full mb-2">

    <textarea name="description" class="border p-2 w-full mb-2">
        {{ $post->description }}
    </textarea>

    <select name="user_id" class="border p-2 w-full mb-2">
        @foreach($users as $user)
            <option value="{{ $user->id }}"
                {{ $post->user_id == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>

    @if($post->image)
        <img src="{{ asset('images/'.$post->image) }}" width="100">
    @endif

    <input type="file" name="image" class="mb-2">

    <button class="bg-yellow-500 text-white px-4 py-2">
        Update
    </button>

</form>

@endsection