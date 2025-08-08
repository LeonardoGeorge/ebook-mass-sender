<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disparo de E-books - Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold mb-6">📘 Disparo em Massa – E-books</h2>
            
            <form method="POST" action="{{ route('messages.send') }}">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">📱 Números (separados por vírgula):</label>
                    <input type="text" name="phones" placeholder="Ex: 5511999999999,5585988887777" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">✉ Mensagem:</label>
                    <textarea name="message" rows="5" placeholder="Digite a mensagem"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md" required></textarea>
                </div>
                
                <button type="submit" class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800">
                    Enviar
                </button>
            </form>

            @if(session()->has('success'))
                <div class="mt-4 p-3 bg-green-100 text-green-700 rounded">
                    ✅ Mensagens enviadas com sucesso!
                </div>
            @elseif(session()->has('failed'))
                <div class="mt-4 p-3 bg-red-100 text-red-700 rounded">
                    ❌ Falha ao enviar para: {{ implode(', ', session('failed')) }}
                </div>
            @endif
        </div>
    </div>
</body>
</html>