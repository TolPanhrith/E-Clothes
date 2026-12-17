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
        Schema::table('users', function (Blueprint $table) {
            //New: all users are not admin by default
            $table->boolean('is_admin')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //New: Remove the column if rolling back the migration
            $table->dropColumn('is_admin');
        });
    }
};
// boolean('is_admin') បង្កើត Column សម្រាប់កំណត់ថា User ជា Admin ឬអត់។
// default(false) កំណត់ User ថ្មីជាអ្នកប្រើប្រាស់ធម្មតាតាមលំនាំដើម។
// យើងមិនប្រើ after('password') ទេ ព្រោះ Project របស់អ្នកប្រើ PostgreSQL។
// down() អនុញ្ញាតឱ្យដក Column នេះចេញពេល Rollback Migration។