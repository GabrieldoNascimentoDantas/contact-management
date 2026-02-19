

<h1>Lista de Contatos</h1>

@auth
<a href="{{ route('contacts.create') }}">Criar Novo contato</a>
@endauth

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            @auth
            <th>Status</th>
            <th>Ações</th>
            @endauth
        </tr>
    </thead>
    <tbody>
        @foreach ($contacts as $contact)
            <tr>
                <td>{{ $contact->id }}</td>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->contact }}</td>
            @auth
                <td>
                    @if ($contact->trashed())
                        <span style="color: red;">Deletado</span>
                    @else
                        <span style="color: green;">Ativo</span>    
                    @endif
                </td>
                <td>
                    <a href="{{ route('contacts.show', $contact->id) }}">Ver Detalhes</a>

               
                    <a href="{{ route('contacts.edit', $contact->id) }}">Editar</a>
                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Tem certeza que deseja deletar este contato?')">Deletar</button>
                    </form>

                    @if ($contact->trashed())
                        <form action="{{ route('contacts.restore', $contact->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit">Restaurar</button>
                        </form>
                    @endif
                @endauth   
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<button onclick="history.back()">Voltar</button>
