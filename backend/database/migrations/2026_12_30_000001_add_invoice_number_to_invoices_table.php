<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('invoice_number', 60)->nullable()->unique()->after('id');
        });

        // Existing invoices keep the number they were already printed with.
        foreach (DB::table('invoices')->get(['id', 'created_at']) as $row) {
            DB::table('invoices')->where('id', $row->id)->update([
                'invoice_number' => strtoupper(Carbon::parse($row->created_at)->format('yM')).'_SMP_'.str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropUnique(['invoice_number']);
            $table->dropColumn('invoice_number');
        });
    }
};
