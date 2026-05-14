<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Carro</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .navbar {
            background: #667eea;
            color: white;
            padding: 15px 30px;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        .car-info {
            background: #f9f9f9;
            padding: 15px;
            border-left: 4px solid #667eea;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .car-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .car-info-item {
            margin: 8px 0;
        }

        .car-info-item p {
            color: #555;
            font-size: 14px;
            margin: 4px 0;
        }

        .car-info-item strong {
            color: #333;
        }

        .car-placa {
            background: #667eea;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            grid-column: 1 / -1;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-primary {
            background: #4CAF50;
            color: white;
        }

        .btn-primary:hover {
            background: #45a049;
        }

        .btn-secondary {
            background: #999;
            color: white;
        }

        .btn-secondary:hover {
            background: #777;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <h2>Agendar Carro</h2>
    </div>

    <div class="container">
        <div class="form-container">
            <h1>Agendar Carro</h1>

            <div class="car-info">
                <div class="car-placa">Placa: {{ $equipamento->placa }}</div>
                <div class="car-info-grid">
                    <div class="car-info-item">
                        <p><strong>Nome:</strong></p>
                        <p>{{ $equipamento->nome }}</p>
                    </div>
                    <div class="car-info-item">
                        <p><strong>Marca:</strong></p>
                        <p>{{ $equipamento->marca }}</p>
                    </div>
                    <div class="car-info-item">
                        <p><strong>Modelo:</strong></p>
                        <p>{{ $equipamento->modelo }}</p>
                    </div>
                    <div class="car-info-item">
                        <p><strong>Ano:</strong></p>
                        <p>{{ $equipamento->ano }}</p>
                    </div>
                    @if ($equipamento->descricao)
                        <div class="car-info-item" style="grid-column: 1 / -1;">
                            <p><strong>Descrição:</strong></p>
                            <p>{{ $equipamento->descricao }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('emprestimo.emprestar', $equipamento) }}">
                @csrf
                <div class="form-group">
                    <label for="nome_requerente">Nome de Quem Está Agendando:</label>
                    <input type="text" id="nome_requerente" name="nome_requerente" required
                        placeholder="Digite o nome completo">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="data_emprestimo">Data do Agendamento:</label>
                        <input type="date" id="data_emprestimo" name="data_emprestimo" required>
                    </div>
                    <div class="form-group">
                        <label for="hora_emprestimo">Hora:</label>
                        <input type="time" id="hora_emprestimo" name="hora_emprestimo" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="observacoes">Observações (opcional):</label>
                    <textarea
                        style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; font-family: Arial, sans-serif;"
                        id="observacoes" name="observacoes" rows="3" placeholder="Adicione observações sobre o agendamento"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Confirmar Agendamento</button>
                    <a href="{{ route('painel') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
