@extends('layout')

@section('content')

<h1 class="text-2xl font-bold mb-6">Edit Post</h1>

{{-- Errors --}}
@if($errors->any())
    <div class="bg-red-100 text-red-600 p-3 mb-4 rounded">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST"
      action="{{ route('posts.update',$post->id) }}"
      class="bg-white p-6 rounded-xl shadow space-y-4">

    @csrf
    @method('PUT')

    {{-- Title --}}
    <div>
        <label class="block text-sm font-medium mb-1">Title</label>
        <input type="text"
               name="title"
               value="{{ $post->title }}"
               class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-300">
    </div>

    {{-- Description --}}
    <div>
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea name="description"
                  class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-300">{{ $post->description }}</textarea>
    </div>

    {{-- Users --}}
    <div>
        <label class="block text-sm font-medium mb-1">User</label>
        <select name="user_id"
                class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-blue-300">
            @foreach($users as $user)
                <option value="{{ $user->id }}"
                    {{ $post->user_id == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Buttons --}}
    <div class="flex gap-3">
        <button type="submit"
                class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
            Update
        </button>

        <a href="{{ route('posts.index') }}"
           class="px-4 py-2 rounded-lg border hover:bg-gray-100">
           Cancel
        </a>
    </div>

</form>

@endsection