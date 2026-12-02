<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\Table;
use App\Models\Text;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Заполняет базу демонстрационными данными.
     *
     * Сидер можно безопасно запускать повторно: он не создаёт дубликаты
     * и не сбрасывает остатки товаров, которые уже изменились в магазине.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);
        Role::firstOrCreate(['name' => 'journalist']);

        $admin = User::firstOrCreate(
            ['login' => 'admin'],
            [
                'password' => Hash::make('admin123'),
                'role_id' => $adminRole->id,
            ]
        );

        User::firstOrCreate(
            ['login' => 'user'],
            [
                'password' => Hash::make('user123'),
                'role_id' => $userRole->id,
            ]
        );

        if (Product::query()->count() === 0) {
            $this->call(ProductSeeder::class);
        }

        if (Table::query()->count() === 0) {
            $this->call(TableSeeder::class);
        }

        $newsCategory = Category::firstOrCreate(['name' => 'Новости магазина']);
        Category::firstOrCreate(['name' => 'Полезные советы']);

        Text::firstOrCreate(
            ['heading' => 'Добро пожаловать в «Чудо Обувь»'],
            [
                'text' => 'Мы рады приветствовать вас в нашем онлайн-каталоге обуви. Выбирайте модель, размер и оформляйте заказ прямо на сайте.',
                'category_id' => $newsCategory->id,
                'user_id' => $admin->id,
            ]
        );
    }
}
