<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('job_listings', function (Blueprint $table) {
               $table->ulid('id')->primary();
//            $table->unsignedBigInteger('employer_id');
           $table->foreignIdFor(\App\Models\Employer::class)->constrained()->cascadeOnDelete();
           $table->string('title');
           $table->string('company'); // pode manter como cache do nome da empresa ou puxar via $job->employer->name
           $table->string('logo');
           $table->string('logoBg');
           $table->string('location');
           $table->string('level');
           $table->string('salary');
           $table->dateTime('postedAt');
           $table->unsignedInteger('applicants')->default(0);
           $table->unsignedTinyInteger('steps')->default(1);
           $table->json('tags')->nullable();
           $table->text('description');
$table->json('benefits')->nullable();
$table->unsignedSmallInteger('repost_count')->default(0);
$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
