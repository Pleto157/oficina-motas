@extends('layouts.oficina')

@section('conteudo')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-white p-6 rounded-lg shadow">
        <div>
            <h1 class="text-2xl font-bold mb-4">Contacte a MotoFix Madeira</h1>
            <p class="text-gray-600 mb-4">Tem dúvidas sobre a manutenção da sua mota ou precisa de um orçamento personalizado? Fale connosco!</p>
            <ul class="space-y-3 text-gray-700">
                <li><strong>📍 Morada:</strong> Caminho de Santo António, Nº 120, Funchal, Madeira</li>
                <li><strong>📞 Telefone:</strong> +351 291 000 000</li>
                <li><strong>✉️ Email:</strong> geral@motofixmadeira.pt</li>
                <li><strong>🕒 Horário:</strong> Segunda a Sexta, das 09:00 às 18:30</li>
            </ul>
        </div>
        <div>
            <h2 class="text-xl font-bold mb-4">Envie-nos uma Mensagem</h2>
            <form method="POST" action="{{ route('publico.contactos.enviar') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium">O seu Nome</label>
                    <input type="text" name="nome" required class="w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium">O seu Email</label>
                    <input type="email" name="email" required class="w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label class="block text-sm font-medium">Mensagem</label>
                    <textarea name="mensagem" rows="4" required class="w-full border-gray-300 rounded-md"></textarea>
                </div>
                <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-bold px-6 py-2 rounded">Enviar Mensagem</button>
            </form>
        </div>
    </div>
@endsection