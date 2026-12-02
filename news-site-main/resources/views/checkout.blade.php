@extends('layouts.app')

@section('content')
    <h1>Оформление заказа</h1>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <thead>
            <tr style="background: #D2F6E7;">
                <th>Товар</th>
                <th>Размер</th>
                <th>Кол-во</th>
                <th>Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['size'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} ₽</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="text-align: right;">Итого: {{ number_format($total, 2, ',', ' ') }} ₽</h3>

    <form method="POST" action="{{ route('checkout.store') }}" style="max-width: 400px; margin-top: 20px;">
        @csrf
        <label>Ваше ФИО:</label>
        <input type="text" name="customer_name" required style="width: 100%; padding: 8px; margin-bottom: 10px;">
        <button type="submit" style="padding: 10px 20px; background: #70B2AF; color: white; border: none; border-radius: 5px;">Подтвердить заказ</button>
    </form>
@endsection