<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\MatchReferee;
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
        /** @see MatchReferee */
        $builder->create('game_match_referees', function (Blueprint $table) {
            $table->foreignId('match_id')->constrained('game_matches', 'match_id');
            $table->foreignId('referee_id')->constrained('game_referees', 'referee_id');
            $table->primary(['match_id', 'referee_id']);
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
        $builder->dropIfExists('game_match_referees');
    }
};
