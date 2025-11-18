<?php

namespace App\Observers;

use App\Models\Document;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class DocumentObserver
{
    public function created(Document $doc)
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'document_id' => $doc->id,
            'details' => 'Uploaded '.$doc->original_filename
        ]);
    }

    public function deleted(Document $doc)
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'document_id' => $doc->id,
            'details' => 'Deleted '.$doc->original_filename
        ]);
    }
}
