<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('genealogy_place_names', function (Blueprint $table): void {
            $table->string('jurisdiction')->nullable()->after('name');
            $table->boolean('is_default')->default(false)->after('valid_to');
            $table->index(['place_id', 'is_default']);
        });
    }

    public function down(): void
    {
        Schema::table('genealogy_place_names', function (Blueprint $table): void {
            $table->dropIndex(['place_id', 'is_default']);
            $table->dropColumn(['jurisdiction', 'is_default']);
        });
    }
};
