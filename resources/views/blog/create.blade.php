<x-app-layout>
 <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            create Blog
        </h2>

    
<form class="flex  flex-col gap-4 container" action="{{ route('blog.index') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <input type="text" name="title" placeholder="enter title" value="{{ old('title') }}">
  @error('title')
  <p class="text-red-600 p3">{{ $message  }}</p>
@enderror
  <textarea name="text" cols="30" rows="10">
    {{ old('text') }}
  </textarea>
  @error('text')
  <p class="text-red-600 p3">{{ $message  }}</p>
@enderror
<select name="topic">
<option disabled value="_">choose Topic</option>
<option  value="food">food</option>
<option value="women">women</option>
<option value="men">men</option>

</select>
@error('topic')
  <p class="text-red-600 p3">{{ $message  }}</p>
@enderror
<input name="pic" type="file" accept="image/*">
@error('pic')
  <p class="text-red-600 p3">{{ $message  }}</p>
@enderror
<button class="bg-blue-500 rounded text-white self-center focus:outline-none py-2 px-6 font-medium" type="submit">Create</button>
</form>
    </x-slot>

</x-app-layout>

