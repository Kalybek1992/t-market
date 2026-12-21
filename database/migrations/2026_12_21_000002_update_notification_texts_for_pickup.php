<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Обновляет тексты уже созданных демо-уведомлений под статусы и пункт выдачи
     * (без удаления записей).
     */
    public function up(): void
    {
        if (!Schema::hasTable('user_notifications')) {
            return;
        }

        DB::table('user_notifications')
            ->where('type', 'delivered')
            ->orderBy('id')
            ->get(['id', 'title', 'body'])
            ->each(function ($row) {
                $title = str_replace(' доставлен', ' в пункте выдачи', (string) $row->title);
                $body = str_replace(
                    'успешно доставлен.',
                    'прибыл в пункт выдачи T-MARKET.',
                    (string) $row->body
                );

                if ($title !== $row->title || $body !== $row->body) {
                    DB::table('user_notifications')->where('id', $row->id)->update([
                        'title' => $title,
                        'body' => $body,
                    ]);
                }
            });

        DB::table('user_notifications')
            ->where('type', 'order')
            ->orderBy('id')
            ->get(['id', 'title', 'body'])
            ->each(function ($row) {
                $title = str_replace(' передан курьеру', ' в пути в пункт выдачи', (string) $row->title);
                $body = (string) $row->body;

                $body = preg_replace(
                    '/^Курьер уже везёт ваш товар («[^»]+»)\. Ожидайте доставку сегодня с 10:00 до 18:00\.$/u',
                    'Ваш заказ $1 направлен в пункт выдачи T-MARKET. Сообщим, когда он поступит и можно будет забрать.',
                    $body
                );

                $body = preg_replace(
                    '/^Ваш заказ («[^»]+») уже собран и передан курьеру\. Доставка ожидается сегодня с 10:00 до 18:00\.$/u',
                    'Ваш заказ $1 направлен в пункт выдачи T-MARKET. Сообщим, когда он поступит и можно будет забрать.',
                    $body
                );

                $body = str_replace('передан курьеру', 'направлен в пункт выдачи', (string) $body);

                if ($title !== $row->title || $body !== $row->body) {
                    DB::table('user_notifications')->where('id', $row->id)->update([
                        'title' => $title,
                        'body' => $body,
                    ]);
                }
            });

        DB::table('user_notifications')
            ->where('type', 'delayed')
            ->orderBy('id')
            ->get(['id', 'title', 'body'])
            ->each(function ($row) {
                $body = (string) $row->body;
                $body = preg_replace(
                    '/^Ваш товар («[^»]+») застрял на сортировочном центре в Бишкеке\./u',
                    'Ваш заказ $1 задерживается в пути в пункт выдачи.',
                    $body
                );
                $body = str_replace(
                    'как только посылка продолжит путь',
                    'как только заказ продолжит путь',
                    (string) $body
                );

                if ($body !== $row->body) {
                    DB::table('user_notifications')->where('id', $row->id)->update([
                        'body' => $body,
                    ]);
                }
            });
    }

    public function down(): void
    {
        // Текстовое обновление не откатываем, чтобы не возвращать старые формулировки.
    }
};
