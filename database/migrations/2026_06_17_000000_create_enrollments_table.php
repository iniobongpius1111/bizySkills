<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(){Schema::create('enrollments',function(Blueprint $t){$t->id();$t->json('data')->nullable();$t->timestamps();});}
 public function down(){Schema::dropIfExists('enrollments');}
};
