@extends('layouts.app')

@section('title', 'Detalhes da Categoria')

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h2>Detalhes da Categoria</h2>
        <div class="actions">
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">Editar</a>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </div>

    <div style="background: #f8f9fa; padding: 20px; border-radius: 5px; border-left: 4px solid #667eea;">
        <div style="margin-bottom: 20px;">
            <strong style="color: #667eea; display: block; margin-bottom: 5px;">ID:</strong>
            <span>{{ $category->id }}</span>
        </div>

        <div style="margin-bottom: 20px;">
            <strong style="color: #667eea; display: block; margin-bottom: 5px;">Nome:</strong>
            <span>{{ $category->nome }}</span>
        </div>

        <div style="margin-bottom: 20px;">
            <strong style="color: #667eea; display: block; margin-bottom: 5px;">Descrição:</strong>
            <span>{{ $category->descricao ?? 'Sem descrição' }}</span>
        </div>

        <div style="margin-bottom: 20px;">
            <strong style="color: #667eea; display: block; margin-bottom: 5px;">Criado em:</strong>
            <span>{{ $category->created_at->format('d/m/Y H:i:s') }}</span>
        </div>

        <div>
            <strong style="color: #667eea; display: block; margin-bottom: 5px;">Atualizado em:</strong>
            <span>{{ $category->updated_at->format('d/m/Y H:i:s') }}</span>
        </div>
    </div>

    <div style="margin-top: 20px;">
        <form action="{{ route('categories.destroy', $category) }}" method="POST"
            onsubmit="return confirm('Tem certeza que deseja excluir esta categoria?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Excluir Categoria</button>
        </form>
    </div>
@endsection