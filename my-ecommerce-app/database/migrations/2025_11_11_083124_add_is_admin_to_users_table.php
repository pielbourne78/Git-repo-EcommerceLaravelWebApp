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
        // Add 'is_admin' column after 'email'
        // default(0) means 'false' (not an admin)
        $table->boolean('is_admin')->after('email')->default(0);
        $table->index('is_admin'); // Optional: add an index for faster queries
        $table->comment = 'Table to store user information including admin status';
      });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_admin');
            $table->comment = 'Reverted: Removed is_admin column from users table';
            $table->dropIndex(['is_admin']); // Drop the index if it was created
     });
    }

};
