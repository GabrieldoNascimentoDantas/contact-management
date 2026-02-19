<!DOCTYPE html> 
<html lang="pt-BR"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Criar Contato</title> 
</head>
<body>
    <h1>Criar Novo Contato</h1>
    <form action="{{ route('contacts.store') }}" method="POST">
        @csrf
        <label for="name">Nome:</label><br>
        <input type="text" id="name" name="name" required><br><br>
        
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>
        
        <label for="contact">Telefone:</label><br>
        <input type="text" id="contact" name="contact" required><br><br>
        
        <button type="submit">Salvar Contato</button>
    </form>
        @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif 
</body>
</html>