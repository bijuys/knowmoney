<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Record;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SyncController extends Controller {
    // Push local changes and pull everything newer than `since` in one call.
    public function sync(Request $r) {
        $u = $r->user();
        abort_unless($u->active, 403, 'Account disabled');
        $r->validate([
            'since' => 'integer', 'changes' => 'array|max:2000',
            'changes.*.id' => 'required|string|max:40',
            'changes.*.type' => 'required|in:account,category,tx',
            'changes.*.ts' => 'required|integer',
        ]);
        $since = (int) $r->input('since', 0);
        $now = (int) (microtime(true) * 1000);

        DB::transaction(function () use ($r, $u, $now) {
            foreach ($r->input('changes', []) as $c) {
                $rec = Record::firstOrNew(['user_id' => $u->id, 'rid' => $c['id']]);
                if ($rec->exists && $rec->ts >= $c['ts']) continue; // server copy is newer: keep it
                $del = !empty($c['del']);
                $rec->fill(['type' => $c['type'], 'data' => $del ? null : ($c['data'] ?? null), 'deleted' => $del, 'ts' => $c['ts'], 'ver' => $now])->save();
            }
        });

        $changes = Record::where('user_id', $u->id)->where('ver', '>', $since)->get()
            ->map(fn ($x) => ['type' => $x->type, 'id' => $x->rid, 'ts' => $x->ts, 'del' => $x->deleted, 'data' => $x->data]);
        return ['now' => $now, 'changes' => $changes];
    }
}
