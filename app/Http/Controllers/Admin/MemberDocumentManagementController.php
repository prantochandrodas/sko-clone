<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MemberDocument;
use App\Models\MemberDocumentLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

/**
 * Upload, edit, verify, delete and download the files of one member.
 * The page itself is MemberController::documents() (/admin/memberships/{person}/documents).
 */
class MemberDocumentManagementController extends Controller
{
    public function store(Request $request, $person): RedirectResponse
    {
        $this->memberOrFail($person);

        $data = $request->validate([
            'document_type' => ['required', Rule::in(array_keys(MemberDocument::TYPES))],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $mime = $file->getClientMimeType();
        $size = $file->getSize();
        $path = UploadHelper::upload($file, 'member-documents/'.$person);

        $document = MemberDocument::create([
            'member_id' => $person,
            'document_type' => $data['document_type'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path' => $path,
            'original_name' => $originalName,
            'mime_type' => $mime,
            'file_size' => $size,
            'status' => 'pending',
            'uploaded_by' => auth()->id(),
        ]);

        MemberDocumentLog::record((int) $person, $document->id, 'uploaded', $document->title.' ('.$originalName.')');

        return $this->back($person, $document->id, ui('Document uploaded successfully'));
    }

    public function update(Request $request, $person, $document): RedirectResponse
    {
        $record = $this->documentOrFail($person, $document);

        $data = $request->validate([
            'document_type' => ['required', Rule::in(array_keys(MemberDocument::TYPES))],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $record->update($data);
        MemberDocumentLog::record((int) $person, $record->id, 'updated', $record->title);

        return $this->back($person, $record->id, ui('Document updated successfully'));
    }

    /** Sets the review status: verified, rejected or pending. */
    public function status(Request $request, $person, $document): RedirectResponse
    {
        $record = $this->documentOrFail($person, $document);
        $status = $request->validate(['status' => ['required', Rule::in(MemberDocument::STATUSES)]])['status'];

        $record->update([
            'status' => $status,
            'verified_by' => $status === 'pending' ? null : auth()->id(),
            'verified_at' => $status === 'pending' ? null : now(),
        ]);
        MemberDocumentLog::record((int) $person, $record->id, $status, $record->title);

        return $this->back($person, $record->id, ui('Document status updated'));
    }

    public function destroy($person, $document): RedirectResponse
    {
        $record = $this->documentOrFail($person, $document);

        Storage::disk('uploads')->delete($this->diskPath($record));
        MemberDocumentLog::record((int) $person, null, 'deleted', $record->title);
        $record->delete();

        return $this->back($person, null, ui('Document deleted successfully'));
    }

    public function download($person, $document): BinaryFileResponse
    {
        $record = $this->documentOrFail($person, $document);
        abort_unless(Storage::disk('uploads')->exists($this->diskPath($record)), 404);

        return response()->download(Storage::disk('uploads')->path($this->diskPath($record)), $record->original_name);
    }

    /** All files of the member in one ZIP. */
    public function downloadAll($person): BinaryFileResponse|RedirectResponse
    {
        $this->memberOrFail($person);

        $zipPath = tempnam(sys_get_temp_dir(), 'memberdocs');
        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::OVERWRITE);
        $added = 0;
        foreach (MemberDocument::where('member_id', $person)->get() as $document) {
            if (Storage::disk('uploads')->exists($this->diskPath($document))) {
                $zip->addFile(Storage::disk('uploads')->path($this->diskPath($document)), $document->id.'-'.$document->original_name);
                $added++;
            }
        }
        $zip->close();

        if ($added === 0) {
            @unlink($zipPath);

            return $this->back($person, null, null)->withErrors(['file' => ui('No records found')]);
        }

        return response()->download($zipPath, 'member-'.$person.'-documents.zip')->deleteFileAfterSend(true);
    }

    /** The saved path starts with "uploads/", the uploads disk starts inside that folder. */
    private function diskPath(MemberDocument $document): string
    {
        return Str::after($document->file_path, 'uploads/');
    }

    private function memberOrFail($person): void
    {
        abort_unless(Member::whereKey($person)->exists(), 404);
    }

    private function documentOrFail($person, $document): MemberDocument
    {
        return MemberDocument::where('member_id', $person)->findOrFail($document);
    }

    private function back($person, ?int $documentId, ?string $message): RedirectResponse
    {
        $redirect = redirect()->route('admin.memberships.documents', array_filter(['person' => $person, 'doc' => $documentId]));

        return $message ? $redirect->with('success', $message) : $redirect;
    }
}
