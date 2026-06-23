<?php

namespace Tests\Feature;

use Tests\TestCase;
use Database\Seeders\MetaDataSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class MetaDataSeederTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Create the tables needed for the seeder
        Schema::create('tab_parameters', function (Blueprint $table) {
            $table->id();
        });

        Schema::create('meta_data_lists', function (Blueprint $table) {
            $table->id();
            $table->integer('group_id');
            $table->enum('type', ['input', 'dropdown', 'date', 'checkbox', 'textarea', 'toggle'])->default('input');
            $table->text('meta_title')->nullable();
            $table->string('meta_key')->unique()->comment('unique key for metadata item');
            $table->longText('meta_value')->nullable();
            $table->boolean('status')->default(true)->index();
            $table->timestamps();
        });
    }

    public function test_seeder_performance_and_query_count(): void
    {
        DB::enableQueryLog();

        $startTime = microtime(true);

        $seeder = new MetaDataSeeder();
        $seeder->run();

        $endTime = microtime(true);
        $duration = $endTime - $startTime;

        $queryCount = count(DB::getQueryLog());

        $this->assertGreaterThan(0, \App\Models\MetaDataList::count());

        echo "\nBaseline Seeder Duration: {$duration} seconds";
        echo "\nBaseline Seeder Query Count: {$queryCount}\n";
    }
}
