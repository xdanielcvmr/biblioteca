<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Gender;

class BookController extends Controller
{
    // Listar todos os livros com seus gêneros
    public function index()
    {
        $search = request('search');

        $books = Book::with('gender')
        ->when($search, function ($query, $search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('year', 'like', "%{$search}%")
                  ->orWhereHas('gender', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        })
        ->paginate(5);

    return view('book.index', compact('books'));

    }

    // Mostrar detalhes de um livro específico
    public function show($id)
    {
        $book = Book::with('gender')->findOrFail($id);
        return view('book.show', compact('book'));
    }

    // Formulário de criação de livro
    public function create()
    {
        $genders = Gender::all();
        return view('book.create', compact('genders'));
    }

    // Salvar novo livro
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer|max:' . date('Y'),
            'gender_id' => 'required|exists:genders,id',
        ]);

        Book::create($validated);
        return redirect()->route('books.index');
    }

    // Formulário de confirmação de exclusão
    public function destroyView($id)
    {
        $book = Book::findOrFail($id);
        return view('book.destroy', compact('book'));
    }

    // Excluir livro
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect()->route('books.index');
    }

    // Formulário de edição de livro
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $genders = Gender::all();
        return view('book.edit', compact('book', 'genders'));
    }

    // Atualizar livro existente
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer|max:' . date('Y'),
            'gender_id' => 'required|exists:genders,id',
        ]);

        $book = Book::findOrFail($id);
        $book->update($validated);

        return redirect()->route('books.index');
    }
}
