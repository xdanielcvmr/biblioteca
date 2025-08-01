<style>
    body {
        margin: 0;
        padding: 0;
    }
</style>

<body>

<div style="background-color: #F1F1F1; text-align: center; font-size: 32px; margin-bottom: 15px; padding: 10px;">
    <a href="{{ route('books.index') }}" style="text-decoration: none" >Home</a>
    <br>
    <a style="text-decoration: none" href="{{ route('genders.index') }}">Gêneros</a>
</div>

<div style="margin-left: 20px; text-align: center">
<a href="{{ route('books.create') }}" style="display:inline-block; margin-bottom: 10px;">
    <button style="padding: 6px 12px;">+ Novo Livro</button>
</a>

<form method="GET" action="{{ route('books.index') }}" style="margin-bottom: 20px;">
    <input type="text" name="search" placeholder="Buscar por título, autor, ano ou gênero" value="{{ request('search') }}" style="padding: 8px; width: 300px;">
    <button type="submit" style="padding: 8px;">Pesquisar</button>
</form>

@if($books->isEmpty())
    <p>Nenhum livro encontrado para "{{ request('search') }}".</p>
@endif

<table border="1" cellpadding="8" cellspacing="0" style="margin: auto; margin-bottom: 20px">
    <thead>
        <tr>
            <th>Titulo</th>
            <th>Autor</th>
            <th>Ano</th>
            <th>Gêneros</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book ->author }}</td>
                <td>{{$book ->year}}</td>
                <td>{{ $book->gender->name ?? 'Sem gênero' }}</td>
                <td>
                    <a href="{{ route('books.show', $book->id ) }}">Ver</a> <br>
                    <a href="{{ route('books.edit', $book->id ) }}">Editar</a> <br>
                    <a href="{{ route('books.destroy.view', $book->id) }}">Excluir</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $books->links() }}

</div>

</body>
