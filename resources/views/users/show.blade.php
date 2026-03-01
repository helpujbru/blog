<x-layout>
    <a href="{{ route('users.edit', $user->id) }}">Editar usuario</a><br>
    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar este usuario?')">
            Eliminar usuario
        </button>
    </form>
    <h1>{{ $user->name }}</h1>
    <p>Email: {{ $user->email }}</p>
    <ul>
        @foreach ($user->posts as $post)
            <li>
                <a href="{{ route('posts.show', $post->id) }}">
                    {{ $post->title }}
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>