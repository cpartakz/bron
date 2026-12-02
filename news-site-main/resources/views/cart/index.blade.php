@extends('layouts.app')

@section('content')
    <h1>Корзина</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(empty($cart))
        <p>Корзина пуста. <a href="/catalog">В каталог</a></p>
    @else
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #D2F6E7;">
                    <th>Товар</th>
                    <th>Размер</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Сумма</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['size'] }}</td>
                        <td>{{ number_format($item['price'], 2, ',', ' ') }} ₽</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} ₽</td>
                        <td><a href="{{ route('cart.remove', $id) }}" style="color: red;">Удалить</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <h3 style="text-align: right;">Итого: {{ number_format($total, 2, ',', ' ') }} ₽</h3>
        <div style="text-align: right; margin-top: 15px;">
            <a href="{{ route('checkout') }}" style="display: inline-block; padding: 10px 20px; background: #70B2AF; color: white; text-decoration: none; border-radius: 5px;">
                Оформить заказ
            </a>
        </div>
    @endif
@endsection