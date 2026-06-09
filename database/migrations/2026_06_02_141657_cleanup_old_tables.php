<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('construction_management_tables');
    }

    public function down(): void
    {
        // Table is no longer needed - replaced by projects, workers, materials, assignments
    }
};
