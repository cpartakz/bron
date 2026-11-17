@extends('layouts.app')

@section('content')
    <h1>Админ-панель</h1>

    <h2>Все статьи</h2>
    @foreach($texts as $text)
        <div class="card" style="margin-bottom: 10px; padding: 10px; border: 1px solid #ccc;">
            <strong>{{ $text->heading }}</strong> (автор: {{ $text->user->login }})
            <form method="POST" action="/admin/text/{{ $text->id }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" style="color: red; cursor:pointer;">Удалить</button>
            </form>
        </div>
    @endforeach

    <h2 style="margin-top: 30px;">Пользователи</h2>
    @foreach($users as $user)
        <div class="card" style="margin-bottom: 10px; padding: 10px; border: 1px solid #ccc;">
            {{ $user->login }} (Сейчас: {{ $user->role->name }})
            <form method="POST" action="/admin/user/{{ $user->id }}/role" style="display:inline;">
                @csrf
                <select name="role_id">
                    @foreach(\App\Models\Role::all() as $role)
                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit">Сменить роль</button>
            </form>
        </div>
    @endforeach

    <h2 style="margin-top: 30px;">Все брони столиков</h2>
    @if($bookings->isEmpty())
        <p>Пока нет ни одной брони.</p>
    @else
        <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
            <thead>
                <tr style="background: #f4f4f4;">
                    <th style="border: 1px solid #ddd; padding: 8px;">Столик</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Пользователь</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Дата</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Время</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Статус</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">№{{ $booking->table->number }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $booking->user->login }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $booking->booking_date }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $booking->booking_time }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">
                            <span style="color: {{ $booking->status == 'active' ? 'green' : 'red' }}">
                                {{ $booking->status == 'active' ? 'Активна' : 'Отменена' }}
                            </span>
                        </td>
                        <td style="border: 1px solid #ddd; padding: 8px;">
                            @if($booking->status == 'active')
                                <form method="POST" action="/admin/booking/cancel/{{ $booking->id }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" style="color: red; cursor:pointer;">Отменить</button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection