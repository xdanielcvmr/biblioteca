<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
        $table->foreignId('gender_id')->nullable()->constrained()->onDelete('cascade');
    });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
        $table->dropForeign(['gender_id']);
        $table->dropColumn('gender_id');
    });
    }
};
