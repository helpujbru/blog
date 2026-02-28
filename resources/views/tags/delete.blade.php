<x-layout>
    <form action="{{ route('tags.destroy', $tag->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar este tag?')">
            Eliminar
        </button>
    </form>
</x-layout>
