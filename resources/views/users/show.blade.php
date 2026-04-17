<h1>Профіль користувача: {{ $user->name }}</h1>
<p><strong>ID:</strong> {{ $user->id }}</p>
<p><strong>Email:</strong> {{ $user->email }}</p>
<p><strong>Дата створення:</strong> {{ $user->created_at }}</p>

<a href="{{ route('users.index') }}">Назад до списку</a>