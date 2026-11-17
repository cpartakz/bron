<header style="background: #333; color: white; padding: 15px;">
    <nav>
        <a href="/booking" style="color: white; margin-right: 20px; text-decoration: none;">Бронирование</a>
        <a href="/my-bookings" style="color: white; margin-right: 20px; text-decoration: none;">Мои брони</a>
        
        @auth
            @if(auth()->user()->role->name == 'admin')
                <a href="/admin" style="color: white; margin-right: 20px; text-decoration: none;">Админка</a>
            @endif
            
            @if(auth()->user()->role->name == 'journalist' || auth()->user()->role->name == 'admin')
                <a href="/journalist" style="color: white; margin-right: 20px; text-decoration: none;">Журналист</a>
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