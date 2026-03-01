<form action="{{ route('categories.update', $category) }}" method="POST">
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
        <button type="submit">Editar categoría</button>
    </form>