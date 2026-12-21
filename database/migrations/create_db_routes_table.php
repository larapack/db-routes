<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('db-routes.table', 'routes'), function (Blueprint $table) {
            $table->id();
            $table->string('method')->default('GET');      // GET, POST, "GET|POST" or ANY
            $table->string('uri');                         // eg: about-us or blog/{slug}
            $table->string('action')->nullable();          // App\Http\Controllers\PageController@show
            $table->string('view')->nullable();            // render a view instead of an action
            $table->string('redirect')->nullable();        // or redirect to another URL
            $table->unsignedSmallInteger('status')->nullable(); // redirect status, default 302
            $table->string('name')->nullable()->index();
            $table->json('middleware')->nullable();        // ["web", "auth"]
            $table->json('where')->nullable();             // {"slug": "[a-z0-9-]+"}
            $table->string('domain')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('db-routes.table', 'routes'));
    }
};
