<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * The Member Document Management page now shows the files saved with the member
 * (members.photo_path and members.nid_softcopy_path), so the extra tables are not needed.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('member_document_logs');
        Schema::dropIfExists('member_documents');
    }

    public function down(): void
    {
        // The removed tables held no data that cannot be uploaded again.
    }
};
