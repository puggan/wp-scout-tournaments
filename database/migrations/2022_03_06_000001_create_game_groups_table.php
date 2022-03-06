<?php /** @noinspection UnusedFunctionResultInspection */

use App\Models\Group;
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
        /** @see Group */
        $builder->create('game_groups', function (Blueprint $table) {
            $table->id('group_id');
            $table->foreignId('class_id')->constrained('game_classes', 'class_id');
            $table->string('group_name', 200);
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
        $builder->dropIfExists('game_groups');
    }
};
