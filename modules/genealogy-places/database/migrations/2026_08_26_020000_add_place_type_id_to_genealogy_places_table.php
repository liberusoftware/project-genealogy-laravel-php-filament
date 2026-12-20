<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('genealogy_places', function (Blueprint $table): void {
            $table->foreignUuid('place_type_id')
                ->nullable()
                ->after('parent_id')
                ->constrained('genealogy_place_types')
                ->nullOnDelete();
            $table->index(['team_id', 'place_type_id']);
        });
    }

    public function down(): void
    {
        Schema::table('genealogy_places', function (Blueprint $table): void {
            $table->dropForeign(['place_type_id']);
            $table->dropIndex(['team_id', 'place_type_id']);
            $table->dropColumn('place_type_id');
        });
    }
};
