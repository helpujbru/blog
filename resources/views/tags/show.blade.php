<x-layout>
    <a href="{{ route('tags.edit', $tag->id) }}">Editar tag</a><br>
    <form action="{{ route('tags.destroy', $tag->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar este tag?')">
            Eliminar tag
        </button>
    </form>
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