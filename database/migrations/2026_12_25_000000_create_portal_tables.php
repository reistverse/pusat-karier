<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('editor'));

        foreach (['posts', 'announcements', 'jobs'] as $name) {
            Schema::create($name, function (Blueprint $t) use ($name) {
                $t->id();
                $t->string('title');
                $t->string('slug')->unique();
                $t->text('body');
                $t->string('image')->nullable();
                if ($name === 'jobs') {
                    $t->string('company');
                    $t->string('location');
                    $t->date('deadline');
                }
                $t->timestamps();
            });
        }
        Schema::create('alumni', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedSmallInteger('graduation_year');
            $t->string('major');
            $t->string('position');
            $t->string('company');
            $t->string('image')->nullable();
            $t->timestamps();
        });
        foreach (['study_programs', 'facilities', 'settings'] as $name) {
            Schema::create($name, function (Blueprint $t) {
                $t->id();
                $t->string('name');
                $t->text('body');
                $t->string('image')->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach (['settings', 'facilities', 'study_programs', 'alumni', 'jobs', 'announcements', 'posts'] as $name) Schema::dropIfExists($name);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
