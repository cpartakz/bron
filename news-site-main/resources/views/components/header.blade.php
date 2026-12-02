<header style="background: #333; color: white; padding: 15px;">
    <nav>
        <a href="/catalog" style="color: white; margin-right: 20px; text-decoration: none; font-weight: bold;">Чудо Обувь</a>
        <a href="/catalog" style="color: white; margin-right: 20px; text-decoration: none;">Каталог обуви</a>
        <a href="/cart" style="color: white; margin-right: 20px; text-decoration: none;">Корзина</a>
        
        @auth
            @if(auth()->user()->role->name == 'admin')
                <a href="/admin" style="color: white; margin-right: 20px; text-decoration: none;">Админка</a>
            @endif
            <span style="margin-left: 20px;">Привет, {{ auth()->user()->login }}!</span>
            <form method="POST" action="/logout" style="display:inline;">
                @csrf
                <button type="submit" style="margin-left: 10px;">Выйти</button>
            </form>
        @else
            <a href="/login" style="color: white; margin-left: 20px; text-decoration: none;">Вход</a>
            <a href="/register" style="color: white; margin-left: 10px; text-decoration: none;">Регистрация</a>
        @endauth
    </nav>
</header>