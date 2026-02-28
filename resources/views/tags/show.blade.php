<x-layout>
    <a href="{{ route('tags.edit', $tag->id) }}"></a>
    <h1>{{ $tag->name }}</h1>
</x-layout>