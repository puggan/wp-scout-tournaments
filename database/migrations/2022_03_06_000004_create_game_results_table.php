<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\MatchResult;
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
        /** @see MatchResult */
        $builder->create('game_results', function (Blueprint $table) {
            $table->foreignId('match_id')->primary()->constrained('game_matches', 'match_id');
            $table->foreignId('referee_id')->constrained('game_referees', 'referee_id');
            $table->unsignedInteger('home_goals');
            $table->unsignedInteger('away_goals');
            $table->boolean('done');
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
        $builder->dropIfExists('game_results');
    }
};
