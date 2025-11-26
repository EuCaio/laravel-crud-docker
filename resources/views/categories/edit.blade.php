@extends('layouts.app')

@section('title', 'Editar Categoria')

@section('content')
    <div class="mb-3">
        <h2>Editar Categoria</h2>
    </div>

    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nome">Nome *</label>
            <input type="text" class="form-control @error('nome') is-invalid @enderror" id="nome" name="nome"
                value="{{ old('nome', $category->nome) }}" required placeholder="Digite o nome da categoria">
            @error('nome')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea class="form-control @error('descricao') is-invalid @enderror" id="descricao" name="descricao"
                placeholder="Digite uma descrição para a categoria (opcional)">{{ old('descricao', $category->descricao) }}</textarea>
            @error('descricao')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Atualizar</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection