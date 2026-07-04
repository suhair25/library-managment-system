<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->date('issue_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('return_date')->nullable();
            $table->enum('status', ['borrowed', 'returned', 'overdue', 'reserved'])->default('borrowed');
            $table->foreignId('reserved_for_member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('status');
            $table->index('due_date');
            $table->index('member_id');
            $table->index('book_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
