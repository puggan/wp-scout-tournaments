<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\GameBreak;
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
        /** @see GameBreak */
        $builder->create('game_breaks', function (Blueprint $table) {
            $table->id('break_id');
            $table->string('break_name', 200);
            $table->dateTime('break_from');
            $table->dateTime('break_to');
            $table->boolean('break_hidden');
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
        $builder->dropIfExists('game_breaks');
    }
};
