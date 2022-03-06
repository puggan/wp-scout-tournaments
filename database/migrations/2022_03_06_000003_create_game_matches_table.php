<?php /** @noinspection UnusedFunctionResultInspection */

use App\Enum\MatchType;
use App\Models\GameMatch;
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
        /** @see GameMatch */
        $builder->create('game_matches', function (Blueprint $table) {
            $table->id('match_id');
            $table->enum('match_type', array_column(MatchType::cases(), 'value'));
            $table->foreignId('match_type_id')->nullable();
            $table->foreignId('home_team_id')->nullable()->constrained('game_teams', 'team_id');
            $table->foreignId('away_team_id')->nullable()->constrained('game_teams', 'team_id');
            $table->string('home_team_description')->nullable();
            $table->string('away_team_description')->nullable();
            $table->string('match_display_name')->nullable();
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
        $builder->dropIfExists('game_matches');
    }
};
