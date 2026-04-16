@extends('layout')

@section('content')

<h1 class="text-2xl font-bold mb-6">Add Post</h1>

@if($errors->any())
<div class="text-red-600">
    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
</div>
@endif

<form method="POST" action="/posts" enctype="multipart/form-data">
    @csrf

    <input name="title" placeholder="Title" class="border p-2 w-full mb-2">

    <textarea name="description" class="border p-2 w-full mb-2"></textarea>

    <select name="user_id" class="border p-2 w-full mb-2">
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
    </select>

    <input type="file" name="image" class="mb-2">

    <button type="submit" class="bg-green-600 text-white px-4 py-2">
        Save
    </button>

</form>

@endsection