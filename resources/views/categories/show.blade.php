<x-layout>
    <a href="{{ route('categories.edit', $category->id) }}">Editar categoría</a>
    <a href="{{ route('categories.delete', $category->id) }}">Eliminar categoría</a>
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