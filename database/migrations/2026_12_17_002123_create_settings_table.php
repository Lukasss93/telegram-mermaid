<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->bigInteger('chat_id')->primary();
            $table->string('theme')->default('mermaid:default');
            $table->string('locale')->default('en');
            $table->integer('scale')->default(5);

            $table->foreign('chat_id')->references('chat_id')->on('chats')->cascadeOnDelete();
        });

        DB::table('settings')->insertUsing(['chat_id'], DB::table('chats')->select('chat_id'));
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
