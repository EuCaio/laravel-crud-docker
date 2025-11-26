@extends('layouts.app')

@section('title', 'Lista de Categorias')

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h2>Lista de Categorias</h2>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Nova Categoria</a>
    </div>

    @if($categories->isEmpty())
        <p style="text-align: center; color: #6c757d; padding: 40px 0;">
            Nenhuma categoria cadastrada. Clique em "Nova Categoria" para começar.
        </p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Criado em</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->nome }}</td>
                        <td>{{ Str::limit($category->descricao ?? 'Sem descrição', 50) }}</td>
                        <td>{{ $category->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-info">Ver</a>
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">Editar</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display: inline;"
                                    onsubmit="return confirm('Tem certeza que deseja excluir esta categoria?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection