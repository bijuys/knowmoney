<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Record;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller {
    private function guard(Request $r): void { abort_unless($r->user()->role === 'admin', 403); }

    public function index(Request $r) {
        $this->guard($r);
        $n = Record::selectRaw('user_id, count(*) as c')->where('type', 'tx')->where('deleted', false)->groupBy('user_id')->pluck('c', 'user_id');
        return User::where('role', 'user')->orderBy('id')->get()->map(fn ($u) => [
            'id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'phone' => $u->phone, 'role' => $u->role,
            'active' => (bool) $u->active, 'created' => $u->created_at?->toDateString(), 'entries' => $n[$u->id] ?? 0,
        ]);
    }
    public function update(Request $r, User $user) {
        $this->guard($r); abort_if($user->role === 'admin', 403);
        $d = $r->validate(['active' => 'sometimes|boolean', 'password' => 'sometimes|min:6']);
        if (isset($d['active'])) { $user->active = $d['active']; if (!$d['active']) $user->tokens()->delete(); }
        if (isset($d['password'])) { $user->password = Hash::make($d['password']); $user->tokens()->delete(); }
        $user->save();
        return ['ok' => true];
    }
    public function destroy(Request $r, User $user) {
        $this->guard($r); abort_if($user->role === 'admin', 403);
        $user->tokens()->delete(); Record::where('user_id', $user->id)->delete(); $user->delete();
        return ['ok' => true];
    }
}
