<x-layout>
    <a href="{{ route('tags.edit', $tag->id) }}"></a>
    <h1>{{ $tag->name }}</h1>
    <h2>Posts</h2>
    <ul>
        @foreach ($tag->posts as $post)
            <li>
                <a href="{{ route('posts.show', $post->id) }}">
                    {{ $post->title }}
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>