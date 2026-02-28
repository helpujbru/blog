<x-layout>
    <a href="{{ route('comments.create') }}">Crear comentario</a>
    <h1>Listado de comentarios</h1>

    <ul>
        @foreach ($comments as $comment)
            <li>
                <a href="{{ route('comments.show', $comment->id) }}">
                    {{ $comment->body }}
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>