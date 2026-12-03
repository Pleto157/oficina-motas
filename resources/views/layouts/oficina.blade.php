<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoFix Madeira - Oficina Especializada em Motociclos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    input[type="text"],
    input[type="number"],
    input[type="email"],
    input[type="password"],
    input[type="date"],
    select,
    textarea {
        border: 1px solid #d1d5db !important;
        border-radius: 0.375rem;
        padding: 0.5rem 0.75rem;
        background-color: #ffffff;
    }
    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: #ea580c !important;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.2);
    }
</style>
</head>
<body class="bg-gray-100 text-gray-800 flex flex-col min-h-screen">

    <!-- Barra de Navegação -->
    <nav class="bg-slate-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-orange-500">🏍️ MotoFix Madeira</a>
                    <a href="{{ route('home') }}" class="hover:text-orange-400">Serviços</a>
                    <a href="{{ route('publico.tipos') }}" class="hover:text-orange-400">Categorias</a>
                    <a href="{{ route('publico.contactos') }}" class="hover:text-orange-400">Contactos</a>

                    @auth
                        <a href="{{ route('marcacoes.index') }}" class="hover:text-orange-400">
                            {{ auth()->user()->is_admin ? 'Todas as Marcações' : 'As Minhas Marcações' }}
                        </a>
                        @if(auth()->user()->is_admin)
                            <span class="text-gray-500">|</span>
                            <a href="{{ route('admin.servicos.index') }}" class="text-amber-400 hover:text-amber-300 font-semibold">Gerir Serviços</a>
                            <a href="{{ route('admin.tipos.index') }}" class="text-amber-400 hover:text-amber-300 font-semibold">Gerir Categorias</a>
                        @endif
                    @endauth
                </div>

                <!-- Área de Autenticação (Guest vs Auth) -->
                <div class="flex items-center space-x-4">
                    @guest
                        <a href="{{ route('login') }}" class="bg-orange-600 hover:bg-orange-700 px-3 py-1.5 rounded text-sm font-medium">Login</a>
                        <a href="{{ route('register') }}" class="border border-gray-500 hover:border-white px-3 py-1.5 rounded text-sm">Registar</a>
                    @else
                        <span class="text-sm text-gray-300">Olá, <strong>{{ auth()->user()->name }}</strong></span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded text-sm font-medium">Logout</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Mensagens de Feedback -->
    <div class="max-w-7xl mx-auto w-full px-4 mt-4">
        @if(session('sucesso'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('sucesso') }}
            </div>
        @endif
        @if(session('erro'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
                {{ session('erro') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Conteúdo Principal -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 py-6">
        @yield('conteudo')
    </main>

    <!-- Rodapé -->
    <footer class="bg-slate-900 text-gray-400 text-center py-4 mt-8 text-sm">
        &copy; {{ date('Y') }} MotoFix Madeira - Oficina Especializada em Motociclos | Projeto ACR - UMa
    </footer>
</body>
</html>