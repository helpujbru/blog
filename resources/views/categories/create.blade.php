<x-layout>
    <h1>Crear categoría</h1>
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Nombre</label><br>
        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}">
        <br>
        @error('name')
            <span style="color: red">
                {{ $message }}
            </span><br>
        @enderror
        <button type="submit">Crear categoría</button>
    </form>
</x-layout>