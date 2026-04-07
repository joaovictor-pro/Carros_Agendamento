<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emprestar Equipamento</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .navbar { background: #667eea; color: white; padding: 15px 30px; }
        .container { max-width: 600px; margin: 40px auto; padding: 0 20px; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .equipment-info { background: #f9f9f9; padding: 15px; border-left: 4px solid #667eea; margin-bottom: 20px; border-radius: 5px; }
        .equipment-info p { margin: 8px 0; color: #555; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #555; font-weight: bold; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        input:focus { outline: none; border-color: #667eea; box-shadow: 0 0 5px rgba(102, 126, 234, 0.3); }
        .form-actions { display: flex; gap: 10px; }
        .btn { padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; font-weight: bold; }
        .btn-primary { background: #4CAF50; color: white; }
        .btn-primary:hover { background: #45a049; }
        .btn-secondary { background: #999; color: white; }
        .btn-secondary:hover { background: #777; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Emprestar Equipamento</h2>
    </div>

    <div class="container">
        <div class="form-container">
            <h1>Emprestar Equipamento</h1>
            
            <div class="equipment-info">
                <p><strong>Equipamento:</strong> {{ $equipamento->nome }}</p>
                <p><strong>Descrição:</strong> {{ $equipamento->descricao }}</p>
            </div>

            <form method="POST" action="{{ route('emprestimo.emprestar', $equipamento) }}">
                @csrf
                <div class="form-group">
                    <label for="nome_requerente">Nome de Quem Está Pegando:</label>
                    <input type="text" id="nome_requerente" name="nome_requerente" required placeholder="Digite o nome do requerente">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Confirmar Empréstimo</button>
                    <a href="{{ route('painel') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>