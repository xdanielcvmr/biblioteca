<h1>Editar Livro</h1>

<form method="POST" action="{{ route('books.update', $book->id) }}">
    @csrf
    @method('PUT')

    <label for="title">Titulo:</label>
    <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required>
    <br>
    <label for="author">Autor:</label>
    <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" required>
    <br>
    <label for="year">Titulo:</label>
    <input type="number" id="year" name="year" value="{{ old('year', $book->year) }}" required>
    <br>
    <div style="margin-bottom: 1rem;">
    <label for="gender_id">Gênero:</label>
    <select name="gender_id" id="gender_id" required>
        <option value="">Selecione um gênero</option>
        @foreach ($genders as $gender)
            <option value="{{ $gender->id }}"
                {{ old('gender_id', $book->gender_id) == $gender->id ? 'selected' : '' }}>
                {{ $gender->name }}
            </option>
        @endforeach
    </select>
</div>
    <br>
    <button type="submit">Salvar</button>
    <br>
    <a href="{{ route('books.index') }}">Voltar</a>
</form>