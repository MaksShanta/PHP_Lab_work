<h1>Створити користувача</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('users.store') }}" method="POST">
    @csrf 
    <div style="margin-bottom: 10px;">
        <label>Ім'я:</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
    </div>

    <div style="margin-bottom: 10px;">
        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required>
    </div>

    <div style="margin-bottom: 10px;">
        <label>Пароль:</label><br>
        <input type="password" name="password" required>
    </div>

    <button type="submit">Зберегти</button>
</form>

<hr>
<a href="{{ route('users.index') }}">Назад до списку</a>