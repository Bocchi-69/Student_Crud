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
         Schema::table('students', function (Blueprint $table) {
            $table->string('middle_name')->nullable()->after('first_name');
            $table->renameColumn('contact_number', 'phone_number');
            $table->dropColumn('student_number');
            $table->dropColumn('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('middle_name');
            $table->renameColumn('phone_number', 'contact_number');
            $table->string('student_number')->unique();
            $table->enum('status', ['active', 'inactive', 'graduated', 'dropped'])->default('active');
        });
    }
};
