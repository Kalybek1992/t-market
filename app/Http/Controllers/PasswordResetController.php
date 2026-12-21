<?php

namespace App\Http\Controllers;

use App\Project\LogicManagerTg\PasswordResetMassageLM;
use App\Project\LogicPdoModel\BuyerUsersLM;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PasswordResetController extends Controller
{
    private const CODE_TTL = 900;
    private const RESEND_COOLDOWN = 60;
    private const MAX_ATTEMPTS = 5;

    public function show()
    {
        return view('AuthUser.forgot_password');
    }

    public function requestCode(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:32'],
        ], [
            'phone.required' => 'Введите номер телефона.',
        ]);

        $phone = BuyerUsersLM::normalizePhone($data['phone']);
        if (strlen($phone) < 9) {
            return response()->json([
                'message' => 'Введите корректный номер телефона.',
                'errors' => ['phone' => ['Введите корректный номер телефона.']],
            ], 422);
        }

        $user = DB::table('buyer_users')->where('phone', $phone)->first(['id', 'phone']);
        if (!$user) {
            return response()->json([
                'error' => 'phone_not_found',
                'message' => 'Такой номер не зарегистрирован. Проверьте номер или напишите в поддержку.',
                'errors' => ['phone' => ['Такой номер не зарегистрирован. Проверьте номер или напишите в поддержку.']],
            ], 422);
        }

        $now = time();
        $latest = DB::table('password_reset_codes')
            ->where('phone', $phone)
            ->orderByDesc('id')
            ->first();

        if ($latest && ($now - (int) $latest->created_at) < self::RESEND_COOLDOWN) {
            $wait = self::RESEND_COOLDOWN - ($now - (int) $latest->created_at);
            return response()->json([
                'error' => 'too_many_requests',
                'message' => 'Код уже отправлен. Повторите попытку через ' . max(1, $wait) . ' сек.',
            ], 429);
        }

        $code = (string) random_int(1000, 9999);

        DB::table('password_reset_codes')->where('phone', $phone)->delete();
        DB::table('password_reset_codes')->insert([
            'phone' => $phone,
            'code_hash' => hash('sha256', $code),
            'expires_at' => $now + self::CODE_TTL,
            'attempts' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        try {
            PasswordResetMassageLM::sendCode($phone, $code);
        } catch (\Throwable $e) {
            Log::warning('Password reset telegram failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Код подтверждения отправлен менеджеру в Telegram. Напишите в поддержку, чтобы получить код, затем введите его ниже.',
            'expires_in' => self::CODE_TTL,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:32'],
            'code' => ['required', 'string', 'size:4', 'regex:/^\d{4}$/'],
            'password' => ['required', 'string', 'min:6', 'max:100', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'max:100'],
        ], [
            'phone.required' => 'Введите номер телефона.',
            'code.required' => 'Введите код из Telegram.',
            'code.size' => 'Код должен состоять из 4 цифр.',
            'code.regex' => 'Код должен состоять из 4 цифр.',
            'password.required' => 'Придумайте новый пароль.',
            'password.min' => 'Пароль должен содержать минимум 6 символов.',
            'password.max' => 'Пароль не должен превышать 100 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password_confirmation.required' => 'Повторите новый пароль.',
        ]);

        $phone = BuyerUsersLM::normalizePhone($data['phone']);
        if (strlen($phone) < 9) {
            return response()->json([
                'message' => 'Введите корректный номер телефона.',
                'errors' => ['phone' => ['Введите корректный номер телефона.']],
            ], 422);
        }

        $record = DB::table('password_reset_codes')
            ->where('phone', $phone)
            ->orderByDesc('id')
            ->first();

        if (!$record || (int) $record->expires_at < time() || (int) $record->attempts >= self::MAX_ATTEMPTS) {
            return response()->json([
                'error' => 'code_expired',
                'message' => 'Код недействителен или истёк. Запросите новый код.',
                'errors' => ['code' => ['Код недействителен или истёк. Запросите новый код.']],
            ], 422);
        }

        $code = trim((string) $data['code']);
        if (!hash_equals((string) $record->code_hash, hash('sha256', $code))) {
            $attempts = (int) $record->attempts + 1;
            DB::table('password_reset_codes')->where('id', $record->id)->update([
                'attempts' => $attempts,
                'updated_at' => time(),
            ]);

            $message = $attempts >= self::MAX_ATTEMPTS
                ? 'Слишком много неверных попыток. Запросите новый код.'
                : 'Неверный код. Проверьте код из Telegram и попробуйте ещё раз.';

            return response()->json([
                'error' => 'invalid_code',
                'message' => $message,
                'errors' => ['code' => [$message]],
            ], 422);
        }

        $user = DB::table('buyer_users')->where('phone', $phone)->first(['id']);
        if (!$user) {
            return response()->json([
                'error' => 'phone_not_found',
                'message' => 'Аккаунт с таким номером не найден.',
            ], 422);
        }

        DB::transaction(function () use ($user, $phone, $data) {
            DB::table('buyer_users')
                ->where('id', (int) $user->id)
                ->update(['password' => password_hash((string) $data['password'], PASSWORD_DEFAULT)]);

            DB::table('password_reset_codes')->where('phone', $phone)->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Пароль изменён. Теперь войдите с новым паролем.',
        ]);
    }
}
