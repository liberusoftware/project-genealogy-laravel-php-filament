<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('genealogy_person_life_events', function (Blueprint $table): void {
            $table->uuid('place_id')->nullable()->after('place');
            $table->index(['team_id', 'place_id']);
        });
    }

    public function down(): void
    {
        Schema::table('genealogy_person_life_events', function (Blueprint $table): void {
            $table->dropIndex(['team_id', 'place_id']);
            $table->dropColumn('place_id');
        });
    }
};
