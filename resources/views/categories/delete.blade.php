<x-layout>
    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar esta categoría?')">
            Eliminar
        </button>
    </form>
</x-layout>
