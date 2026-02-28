<x-layout>
    <a href="{{ route('categories.create') }}">Crear categoría</a>
    <h1>Listado de categorías</h1>

    <ul>
        @foreach ($categories as $category)
            <li>
                <a href="{{ route('categories.show', $category->id) }}">
                    {{ $category->name }}
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>