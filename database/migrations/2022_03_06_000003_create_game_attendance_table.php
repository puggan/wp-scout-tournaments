<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\Attendance;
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
        /** @see Attendance */
        $builder->create('game_attendance', function (Blueprint $table) {
            $table->foreignId('team_id')->primary()->constrained('game_teams', 'team_id');
            $table->string('attendance_status');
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
        $builder->dropIfExists('game_attendance');
    }
};
