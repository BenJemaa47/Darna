<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            if (! Schema::hasColumn('contracts', 'owner_id')) {
                $table->foreignId('owner_id')->nullable()->after('property_id')->constrained('users')->restrictOnDelete();
            }
            if (! Schema::hasColumn('contracts', 'created_by')) {
                $table->foreignId('created_by')->nullable()->after('owner_id')->constrained('users')->restrictOnDelete();
            }
            if (! Schema::hasColumn('contracts', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('contracts', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
            if (! Schema::hasColumn('contracts', 'owner_signed_at')) {
                $table->timestamp('owner_signed_at')->nullable();
            }
            if (! Schema::hasColumn('contracts', 'client_signed_at')) {
                $table->timestamp('client_signed_at')->nullable();
            }
            if (! Schema::hasColumn('contracts', 'signed_at')) {
                $table->timestamp('signed_at')->nullable();
            }
        });

        DB::table('contracts')->orderBy('id')->chunkById(100, function ($contracts): void {
            foreach ($contracts as $contract) {
                $property = DB::table('properties')->where('id', $contract->property_id)->first(['owner_id']);

                DB::table('contracts')->where('id', $contract->id)->update([
                    'owner_id' => $property?->owner_id,
                    'created_by' => $property?->owner_id,
                ]);
            }
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE contracts MODIFY status ENUM('active','completed','cancelled','draft','pending','approved','rejected','signed','expired') NOT NULL DEFAULT 'draft'");
        }

        DB::table('contracts')->where('status', 'active')->update(['status' => 'approved']);
        DB::table('contracts')->where('status', 'completed')->update(['status' => 'signed']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE contracts MODIFY status ENUM('draft','pending','approved','rejected','signed','cancelled','expired') NOT NULL DEFAULT 'draft'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE contracts MODIFY status ENUM('active','completed','cancelled') NOT NULL DEFAULT 'active'");
        }

        Schema::table('contracts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by');
            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('owner_id');
            $table->dropColumn(['approved_at', 'owner_signed_at', 'client_signed_at', 'signed_at']);
        });
    }
};
