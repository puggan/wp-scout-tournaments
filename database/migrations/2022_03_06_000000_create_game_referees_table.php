<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\Referee;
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
        /** @see Referee */
        $builder->create('game_referees', function (Blueprint $table) {
            $table->id('referee_id');
            $table->string('referee_code', 10)->nullable();
            $table->string('referee_name', 200);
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
        $builder->dropIfExists('game_referees');
    }
};
