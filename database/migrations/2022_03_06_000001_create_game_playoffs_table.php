<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\PlayOff;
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
        /** @see PlayOff */
        $builder->create('game_playoffs', function (Blueprint $table) {
            $table->id('playoff_id');
            $table->foreignId('class_id')->constrained('game_classes', 'class_id');
            $table->string('playoff_name', 200);
            $table->unsignedInteger('team_count');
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
        $builder->dropIfExists('game_playoffs');
    }
};
