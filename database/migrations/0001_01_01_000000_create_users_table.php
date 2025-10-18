<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
          $table->id();
           $table->enum('role', ['user', 'admin'])->default('user');
            $table->string('fullname');
             $table->date('birthdate')->nullable();
             $table->enum('sex', ['male', 'female', 'other']) ->nullable();
             $table->enum('civil_status', ['single', 'married', 'widowed', 'divorced'])->nullable();
              $table->string('contact_number') ->nullable();
              $table->string('email')->unique();
               $table->string('address')->nullable();
               $table->string('password');
                $table->string('personal_picture')->nullable(); 
                $table->string('valid_id_front')->nullable();
                 $table->string('valid_id_back')->nullable();
                   $table->enum('status', ['pending', 'approved', 'rejected',])->default('pending')->nullable();
                  $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
     Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('status');
          $table->string('role')->default('user');
    });
    }
};
