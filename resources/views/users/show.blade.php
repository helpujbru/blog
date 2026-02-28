<x-layout>
    <a href="{{ route('users.edit', $user->id) }}"></a>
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