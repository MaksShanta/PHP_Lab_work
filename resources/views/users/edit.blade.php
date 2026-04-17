<h1>Редагувати користувача</h1>

<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div>
        <label>Ім'я:</label>
        <input type="text" name="name" value="{{ $user->name }}" required>
    </div>

    <div>
        <label>Email:</label>
        <input type="email" name="email" value="{{ $user->email }}" required>
    </div>

    <div>
        <label>Новий пароль (залиште порожнім, якщо не хочете змінювати):</label>
        <input type="password" name="password">
    </div>

    <button type="submit">Оновити</button>
</form>