<form action="{{ route('tags.update', $tag) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Nombre</label><br>
        <input type="text" name="name" id="name" value="{{ old('name', $tag->name) }}">
        <br>
        @error('name')
            <span style="color: red">
                {{ $message }}
            </span><br>
        @enderror
        <button type="submit">Editar tag</button>
    </form>