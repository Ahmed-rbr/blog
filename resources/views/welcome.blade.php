<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Home
        </h2>
    </x-slot>

    <div class="container grid grid-cols-2 gap-6 p-6">
        @forelse ($blogs as $blog)
            <div class="flex flex-col gap-3 border rounded-lg p-4 shadow">
                <img src="{{ $blog->pic }}" alt="{{ $blog->title }}" class="rounded">

                <h1 class="text-xl font-bold">{{ $blog->title }}</h1>
                <span class="text-sm text-gray-500">{{ $blog->topic }}</span>
                <p>{{ $blog->content }}</p>
            </div>
        @empty
            <p class="col-span-2 text-center text-gray-500">No blogs found.</p>
        @endforelse
    </div>

    <div class="p-6">
        {{ $blogs->links() }}
    </div>
</x-app-layout>
