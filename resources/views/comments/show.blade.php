<x-layout>
    <a href="{{ route('comments.edit', $comment->id) }}">Editar comentario</a><br>
    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar este comentario?')">
            Eliminar comentario
        </button>
    </form>
    <h1><a href="{{ route('posts.show', $comment->post->id) }}">{{ $comment->post->title }}</a></h1>
    <p>{{ $comment->body }}</p>
</x-layout>