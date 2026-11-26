<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('user');
            $t->boolean('active')->default(true);
        });
        // One generic table holds accounts, categories and transactions (type column).
        Schema::create('records', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('rid', 40);              // client-generated id
            $t->string('type', 12);             // account | category | tx
            $t->json('data')->nullable();
            $t->boolean('deleted')->default(false);
            $t->unsignedBigInteger('ts');       // client edit time (last-write-wins)
            $t->unsignedBigInteger('ver')->index(); // server version (for pulling)
            $t->unique(['user_id', 'rid']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('records');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'active']));
    }
};
