<x-layout>
    <a href="{{ route('categories.edit', $category->id) }}">Editar categoría</a><br>
    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar esta categoría?')">
            Eliminar categoría
        </button>
    </form>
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