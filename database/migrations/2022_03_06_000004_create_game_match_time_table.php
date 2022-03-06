<?php /** @noinspection UnusedFunctionResultInspection */

use App\Enum\MatchStatus;
use App\Models\MatchTime;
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
        /** @see MatchTime */
        $builder->create('game_match_time', function (Blueprint $table) {
            $table->foreignId('match_id')->primary()->constrained('game_matches', 'match_id');
            $table->foreignId('field_id')->constrained('game_fields', 'field_id');
            $table->dateTime('match_time');
            $table->enum('match_status', array_column(MatchStatus::cases(), 'value'));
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
        $builder->dropIfExists('game_match_time');
    }
};
