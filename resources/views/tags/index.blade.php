<x-layout>
    <a href="{{ route('tags.create') }}">Crear tag</a>
    <h1>Listado de tags</h1>

    <ul>
        @foreach ($tags as $tag)
            <li>
                <a href="{{ route('tags.show', $tag->id) }}">
                    {{ $tag->name }}
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>