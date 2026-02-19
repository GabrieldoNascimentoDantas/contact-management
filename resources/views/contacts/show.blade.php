<h1>Detalhes do Contato</h1>

<p><strong>Nome:</strong> {{ $contact->name }}</p>
<p><strong>Email:</strong> {{ $contact->email }}</p>        
<p><strong>Telefone:</strong> {{ $contact->contact }}</p>

<a href="{{ route('contacts.index') }}">Voltar para a lista de contatos</a>

<a href="{{ route('contacts.edit', $contact->id) }}">Editar Contato</a>