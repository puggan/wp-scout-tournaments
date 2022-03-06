<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\PlayOffTeam;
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
        /** @see PlayOffTeam */
        $builder->create('game_playoffs_teams', function (Blueprint $table) {
            $table->id('playoffs_team_id');
            $table->foreignId('playoff_id')->constrained('game_playoffs', 'playoff_id');
            $table->unsignedInteger('playoffs_team_position');
            $table->foreignId('team_id')->nullable()->constrained('game_teams', 'team_id');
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
        $builder->dropIfExists('game_playoffs_teams');
    }
};
