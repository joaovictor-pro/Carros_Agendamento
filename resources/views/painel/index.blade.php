<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela Principal</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .navbar h2 {
            font-size: 24px;
        }

        .navbar-right {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #4CAF50;
            color: white;
        }

        .btn-primary:hover {
            background: #45a049;
        }

        .btn-danger {
            background: #f44336;
            color: white;
        }

        .btn-danger:hover {
            background: #da190b;
        }

        .btn-warning {
            background: #ff9800;
            color: white;
        }

        .btn-warning:hover {
            background: #e68900;
        }

        .btn-info {
            background: #2196F3;
            color: white;
        }

        .btn-info:hover {
            background: #0b7dda;
        }

        .btn-logout {
            background: #d32f2f;
        }

        .btn-logout:hover {
            background: #b71c1c;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .success {
            background: #4CAF50;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .filtro-section {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .filtro-section select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .filtro-section select:focus {
            outline: none;
            border-color: #667eea;
        }

        .equipamentos-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 100%;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
        }

        .card-id {
            background: #667eea;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-weight: bold;
            min-width: 50px;
            text-align: center;
        }

        .card-title {
            flex: 1;
        }

        .card-title h3 {
            color: #333;
            font-size: 18px;
            margin-bottom: 5px;
        }

        .card-placa {
            background: #f0f0f0;
            padding: 8px 12px;
            border-radius: 5px;
            font-weight: bold;
            color: #333;
            min-width: 120px;
            text-align: center;
        }

        .card-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-item label {
            color: #666;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-item-value {
            color: #333;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-disponivel {
            background: #4CAF50;
            color: white;
        }

        .status-agendado {
            background: #ff9800;
            color: white;
        }

        .card-divider {
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .card-actions form {
            margin: 0;
        }

        .card-actions button {
            margin: 0;
        }

        .btn-small {
            padding: 8px 12px;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <h2>Tela Principal</h2>
        <div class="navbar-right">
            <span>{{ session('user_name') }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button class="btn btn-logout" type="submit">Sair</button>
            </form>
        </div>
    </div>

    <div class="container">
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <div style="margin-bottom: 20px; display: flex; gap: 10px;">
            <a href="{{ route('equipamento.create') }}" class="btn btn-primary">Adicionar Carro</a>
        </div>

        <!-- Filtro por Status -->
        <div class="filtro-section">
            <label for="filtro-status"><strong>Filtrar por Status:</strong></label>
            <select id="filtro-status" onchange="filtrarPorStatus(this.value)">
                <option value="">Todos</option>
                <option value="Disponível">Disponível</option>
                <option value="Agendado">Agendado</option>
            </select>
        </div>

        <div class="equipamentos-list">
            @foreach ($equipamentos as $equipamento)
                <div class="card" data-status="{{ $equipamento->status }}">
                    <div class="card-header">
                        <div class="card-id">#{{ $equipamento->id }}</div>
                        <div class="card-title">
                            <h3>{{ $equipamento->nome }}</h3>
                        </div>
                        <div class="card-placa">{{ $equipamento->placa }}</div>
                        <span
                            class="status {{ $equipamento->status === 'Disponível' ? 'status-disponivel' : 'status-agendado' }}">
                            {{ $equipamento->status }}
                        </span>
                    </div>

                    <div class="card-divider"></div>

                    <div class="card-info-grid">
                        <div class="info-item">
                            <label>Marca</label>
                            <div class="info-item-value">{{ $equipamento->marca }}</div>
                        </div>
                        <div class="info-item">
                            <label>Modelo</label>
                            <div class="info-item-value">{{ $equipamento->modelo }}</div>
                        </div>
                        <div class="info-item">
                            <label>Ano</label>
                            <div class="info-item-value">{{ $equipamento->ano }}</div>
                        </div>
                        @if ($equipamento->descricao)
                            <div class="info-item" style="grid-column: 1 / -1;">
                                <label>Descrição</label>
                                <div class="info-item-value">{{ $equipamento->descricao }}</div>
                            </div>
                        @endif
                    </div>

                    <div class="card-actions">
                        @if ($equipamento->status === 'Disponível')
                            <a href="{{ route('emprestimo.criar', $equipamento) }}"
                                class="btn btn-primary btn-small">Agendar</a>
                            <a href="{{ route('equipamento.edit', $equipamento) }}"
                                class="btn btn-info btn-small">Editar</a>
                            <form method="POST" action="{{ route('equipamento.destroy', $equipamento) }}"
                                style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-small"
                                    onclick="return confirm('Tem certeza que deseja excluir este carro?')">Excluir</button>
                            </form>
                        @elseif ($equipamento->status === 'Agendado')
                            <form method="POST" action="{{ route('emprestimo.devolver', $equipamento) }}"
                                style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-small">Finalizar Agendamento</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if ($equipamentos->count() === 0)
            <div style="text-align: center; padding: 40px; color: #999;">
                <p style="font-size: 18px;">Nenhum carro cadastrado ainda.</p>
            </div>
        @endif
    </div>

    <script>
        function filtrarPorStatus(status) {
            const cards = document.querySelectorAll('.card');

            cards.forEach(card => {
                if (status === '' || card.getAttribute('data-status') === status) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>

</html>
