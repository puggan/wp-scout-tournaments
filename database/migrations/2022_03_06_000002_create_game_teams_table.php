<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\Team;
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
        /** @see Team */
        $builder->create('game_teams', function (Blueprint $table) {
            $table->id('team_id');
            $table->foreignId('class_id')->constrained('game_classes', 'class_id');
            $table->foreignId('group_id')->nullable()->constrained('game_groups', 'group_id');
            $table->string('team_name', 200);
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
        $builder->dropIfExists('game_teams');
    }
};
