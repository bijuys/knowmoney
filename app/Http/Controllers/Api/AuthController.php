<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    private function u(User $u): array {
        return ['id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'role' => $u->role, 'active' => (bool) $u->active];
    }
    private function out(User $u): array {
        return ['token' => $u->createToken('kpocket')->plainTextToken, 'user' => $this->u($u)];
    }
    public function register(Request $r) {
        $d = $r->validate(['name' => 'required|string|max:80', 'email' => 'required|email|unique:users', 'password' => 'required|min:6']);
        $u = User::create(['name' => $d['name'], 'email' => strtolower($d['email']), 'password' => Hash::make($d['password'])]);
        $u->forceFill(['role' => 'user', 'active' => true])->save();
        return $this->out($u);
    }
    public function login(Request $r) {
        $u = User::where('email', strtolower((string) $r->email))->first();
        if (!$u || !Hash::check((string) $r->password, $u->password)) return response()->json(['message' => 'Invalid email or password'], 422);
        if (!$u->active) return response()->json(['message' => 'Account disabled by admin'], 403);
        return $this->out($u);
    }
    public function me(Request $r) { return $this->u($r->user()); }
    public function logout(Request $r) { $r->user()->currentAccessToken()->delete(); return ['ok' => true]; }
    public function profile(Request $r) {
        $u = $r->user();
        $d = $r->validate(['name' => 'required|max:80', 'email' => 'required|email|unique:users,email,' . $u->id, 'password' => 'nullable|min:6']);
        $u->name = $d['name']; $u->email = strtolower($d['email']);
        if (!empty($d['password'])) $u->password = Hash::make($d['password']);
        $u->save();
        return $this->u($u);
    }
}
