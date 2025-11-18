<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema Hospitalar')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-hospital"></i> Sistema Hospitalar
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pacientes.index') }}">
                            <i class="bi bi-people"></i> Pacientes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('agendamentos.index') }}">
                            <i class="bi bi-calendar-check"></i> Agendamentos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('internacoes.index') }}">
                            <i class="bi bi-bed"></i> Internações
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('prescricoes.index') }}">
                            <i class="bi bi-prescription"></i> Prescrições
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('exames.index') }}">
                            <i class="bi bi-clipboard-pulse"></i> Exames
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('faturas.index') }}">
                            <i class="bi bi-receipt"></i> Faturas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('triagens.fila') }}">
                            <i class="bi bi-list-ul"></i> Fila de Atendimento
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('triagens.index') }}">
                            <i class="bi bi-clipboard-heart"></i> Triagens
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('atendimentos.index') }}">
                            <i class="bi bi-hospital"></i> Atendimentos
                        </a>
                    </li>
                    @can('ver-usuarios')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('users.index') }}">
                            <i class="bi bi-people-fill"></i> Usuários
                        </a>
                    </li>
                    @endcan
                    @can('ver-auditoria')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('auditoria.index') }}">
                            <i class="bi bi-shield-lock"></i> Auditoria
                        </a>
                    </li>
                    @endcan
                    @can('gerenciar-permissoes')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('permissoes.index') }}">
                            <i class="bi bi-shield-check"></i> Permissões
                        </a>
                    </li>
                    @endcan
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Sair</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

