<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\FieldBreak;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $builder = Schema::connection('');
        /** @see FieldBreak */
        $builder->create('game_field_breaks', function (Blueprint $table) {
            $table->foreignId('field_id')->constrained('game_fields', 'field_id');
            $table->foreignId('break_id')->constrained('game_breaks', 'break_id');
            $table->primary(['break_id', 'field_id']);
            $table->index(['field_id', 'break_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        $builder = Schema::connection('');
        $builder->dropIfExists('game_field_breaks');
    }
};
