<h1>Список користувачів</h1>

@if(session('success'))
    <div style="color: green; margin-bottom: 10px;">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('users.create') }}">Додати нового</a>

<table border="1" style="margin-top: 10px; width: 100%; text-align: left;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <a href="{{ route('users.show', $user->id) }}">Переглянути</a>
                <a href="{{ route('users.edit', $user->id) }}">Редагувати</a>
                
                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Ви впевнені?')">Видалити</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Користувачів поки немає.</td>
        </tr>
        @endforelse
    </tbody>
</table>