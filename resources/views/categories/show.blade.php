<x-layout>
    <a href="{{ route('categories.edit', $category->id) }}"></a>
    <h1>{{ $category->name }}</h1>
    <ul>
        @foreach ($category->posts as $post)
            <li>
                <a href="{{ route('posts.show', $post->id) }}">
                    {{ $post->title }}
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>