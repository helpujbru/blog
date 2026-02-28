<x-layout>
    <a href="{{ route('comments.edit', $comment->id) }}"></a>
    <h1><a href="{{ route('posts.show', $comment->post->id) }}">{{ $comment->post->title }}</a></h1>
    <p>{{ $comment->body }}</p>
</x-layout>