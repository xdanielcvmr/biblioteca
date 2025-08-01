<h1>Detalhes do Livro</h1>

<p><strong>ID:</strong> {{ $book->id }}</p>
<p><strong>Nome:</strong> {{ $book->nome }}</p>
<p><strong>Autor:</strong> {{ $book->author }}</p>
<p><strong>Ano:</strong> {{ $book->year }}</p>

@if($book->gender)
    <p><strong>Gênero:</strong> {{ $book->gender->name }}</p>
@else
    <p><strong>Gênero:</strong> Não informado</p>
@endif

<br>

<a href="{{ route('books.edit', $book->id) }}">Editar</a>
<a href="{{ route('books.destroy.view', $book->id) }}">Excluir</a>
<a href="{{ route('books.index') }}">Voltar</a>