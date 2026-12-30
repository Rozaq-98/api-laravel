<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:6'],
            'id_cabang' => ['nullable', 'integer', 'exists:branches,id'],
            'office_id' => ['nullable', 'integer', 'exists:offices,id'],
        ]);

        if (! empty($data['id_cabang']) && ! empty($data['office_id'])) {
            $officeValid = Office::where('id', $data['office_id'])
                ->where('branch_id', $data['id_cabang'])
                ->exists();

            if (! $officeValid) {
                return response()->json([
                    'message' => 'office_id tidak sesuai dengan id_cabang yang dipilih.',
                ], 422);
            }
        }

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'role_id'   => Role::STAFF,
            'id_cabang' => $data['id_cabang'],
            'office_id' => $data['office_id'],
        ]);

        $user->load(['role', 'branch', 'office']);

        return response()->json([
            'message' => 'Register berhasil',
            'user'    => [
                'id'        => $user->id,
                'name'      => $user->name,
                'email'     => $user->email,
                'role_id'   => $user->role_id,
                'role'      => $user->role?->name,
                'id_cabang' => $user->id_cabang,
                'cabang'    => $user->branch?->name,
                'office_id' => $user->office_id,
                'office'    => $user->office?->name,
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::with(['role', 'branch', 'office'])
            ->where('email', $data['email'])
            ->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah',
            ], 401);
        }

        return response()->json([
            'message' => 'Login berhasil',
            'user'    => [
                'id'        => $user->id,
                'name'      => $user->name,
                'email'     => $user->email,
                'role_id'   => $user->role_id,
                'role'      => $user->role?->name,
                'id_cabang' => $user->id_cabang,
                'cabang'    => $user->branch?->name,
                'office_id' => $user->office_id,
                'office'    => $user->office?->name,
            ],
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user) {
            return response()->json([
                'message' => 'Jika email terdaftar, token reset password telah dibuat.',
            ]);
        }

        $plainToken = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token'      => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        return response()->json([
            'message'    => 'Token reset password berhasil dibuat.',
            'email'      => $user->email,
            'reset_code' => $plainToken,
            'expires_in' => '15 menit',
        ]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'token'    => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $data['email'])
            ->first();

        if (! $record || ! Hash::check($data['token'], $record->token)) {
            return response()->json([
                'message' => 'Token reset password tidak valid.',
            ], 422);
        }

        if (now()->diffInMinutes($record->created_at) > 15) {
            DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

            return response()->json([
                'message' => 'Token reset password sudah kedaluwarsa.',
            ], 422);
        }

        $user = User::where('email', $data['email'])->first();
        if (! $user) {
            return response()->json([
                'message' => 'User tidak ditemukan.',
            ], 404);
        }

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

        return response()->json([
            'message' => 'Password berhasil direset.',
        ]);
    }
}
