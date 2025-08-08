<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
</head>
<body>
    <h1>Lista de Produtos</h1>
    @foreach($products as $product)
        <div>
            <h3>{{ $product->name }}</h3>
            <p><strong>Preço:</strong> R$ {{ number_format($product->price, 2, ',', '.') }}</p>
            <p><strong>Descrição:</strong> {{ $product->description ?? 'Sem descrição' }}</p>
        </div>
    @endforeach
</body>
</html>
