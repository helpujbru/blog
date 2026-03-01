<x-layout>
    <a href="{{ route('posts.edit', $post->id) }}">Editar post</a><br>
    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar este post?')">
            Eliminar post
        </button>
    </form>
    <h1>{{ $post->title }}</h1>
    <p>Categoría: {{ $post->category->name }}</p>
    <p>Extract: {{ $post->extract }}</p>
    <p>Tags: 
        @foreach ($post->tags as $tag)
            {{ $tag->name }}, 
        @endforeach
    </p>
    <p>{{ $post->body }}</p>
    <img style="width: 100px height: 100px" src="{{ $post->image_path }}" alt="image">
    <h2>Comentarios</h2>
    <ul>
        @foreach ($post->comments as $comment)
            <li>
                <a href="{{ route('comments.show', $comment->id) }}">
                    {{ $comment->body }}
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>