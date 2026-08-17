<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request) {
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['token' => $token, 'user' => $user]);
    }

  /**
 * إنشاء مدير جديد - محصور فقط بالـ HR
 */
public function createManager(Request $request)
{
    $currentUser = $request->user();

    // القيد المطلوب: إذا لم يكن HR، يمنع من إضافة مديرين
    if (!$currentUser->is_hr) {
        return response()->json([
            'message' => 'غير مسموح لك بإضافة مديرين، هذه الصلاحية للموارد البشرية فقط.'
        ], 403);
    }

    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'is_hr' => 'required|boolean',
        'department_id' => 'nullable|exists:departments,id',
    ]);

    // تشفير كلمة المرور
    $validatedData['password'] = bcrypt($validatedData['password']);

    $manager = \App\Models\User::create($validatedData);

    return response()->json([
        'message' => 'تم إنشاء حساب المدير بنجاح',
        'manager' => $manager
    ], 201);
}
    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out and token deleted']);
    }
}
