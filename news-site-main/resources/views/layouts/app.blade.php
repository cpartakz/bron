<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Чудо Обувь — каталог обуви</title>
    <style>
        /* Сброс отступов */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* Чтобы подвал был внизу */
        html, body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        main {
            flex: 1; /* Растягивает контент, прижимая подвал вниз */
            padding: 20px;
            max-width: 900px;
            margin: 0 auto;
            width: 100%;
        }

        /* Стили для карточек статей и столиков */
        .card {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: white;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>
    <x-header />
    
    <main>
        @if(session('success'))
            <p style="color: green; padding: 10px; background: #d4edda; border-radius: 5px;">
                {{ session('success') }}
            </p>
        @endif
        
        @yield('content')
    </main>

    <x-footer />
</body>
</html>