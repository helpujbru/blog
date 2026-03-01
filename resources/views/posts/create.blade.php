<x-layout>
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <label for="title">Título</label><br>
        <input type="text" name="title" id="title" value="{{ old('title') }}">
        <br>
        @error('title')
            <span style="color: red">
                {{ $message }}
            </span><br>
        @enderror

        <label for="body">Cuerpo</label><br>
        <textarea name="body" id="body" rows="7" cols="40">{{ old('body') }}</textarea>
        <br>
        @error('body')
            <span style="color: red">
                {{ $message }}
            </span><br>
        @enderror

        <label for="slug">Slug</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug') }}">
        <br>
        @error('slug')
            <span style="color: red">
                {{ $message }}
            </span><br>
        @enderror

        <label for="category_id">Categoría</label>
        <select name="category_id" id="category_id">
            <option value="" selected disabled></option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <br>
        @error('category_id')
            <span style="color: red">
                {{ $message }}
            </span><br>
        @enderror
        <button type="submit">Crear post</button>
    </form>
</x-layout>
