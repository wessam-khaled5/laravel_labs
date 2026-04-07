@extends('layout')

@section('content')

<h1 class="text-2xl font-bold mb-6">Add Post</h1>
<form method="POST" action="/posts"
      class="bg-white p-6 rounded-xl shadow space-y-4">

    @csrf

    <input type="text" name="title"
           placeholder="Title"
           class="w-full border p-2 rounded-lg">

    <textarea name="description"
              placeholder="Description"
              class="w-full border p-2 rounded-lg"></textarea>

    <select name="user_id"
            class="w-full border p-2 rounded-lg">
        @foreach($users as $user)
            <option value="{{ $user->id }}">
                {{ $user->name }}
            </option>
        @endforeach
    </select>

    <button type="submit"
            class="bg-green-600 text-white px-4 py-2 rounded-lg w-full">
        Save
    </button>

</form>


<a href="/posts"
   class="block mt-4 text-blue-600 hover:underline">
   ← Back to Posts
</a>

@endsection