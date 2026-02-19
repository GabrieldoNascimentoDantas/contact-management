<h1>Editar Contato: {{ $contact->name }}</h1>

<form action="{{ route('contacts.update', $contact->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <label for="name">Nome:</label><br>
    <input type="text" id="name" name="name" value="{{ $contact->name }}" required><br><br>
    
    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" value="{{ $contact->email }}" required><br><br>
    
    <label for="contact">Telefone:</label><br>
    <input type="text" id="contact" name="contact" value="{{ $contact->contact }}" required><br><br>
    
    <button type="submit">Atualizar Contato</button>
</form>     
<a href="{{ route('contacts.index') }}">Voltar para a lista de contatos</a>