<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

/**
 * Downloads the files saved with a member (profile photo and NID softcopy).
 * The page itself is MemberController::documents() (/admin/memberships/{person}/documents).
 */
class MemberDocumentManagementController extends Controller
{
    /** document key in the URL => column of the members table */
    private const FILE_COLUMNS = [
        'nid' => 'nid_softcopy_path',
        'photo' => 'photo_path',
    ];

    public function download(int $person, string $document): BinaryFileResponse
    {
        $member = Member::findOrFail($person);
        $file = $this->filePath($member, $document);
        abort_unless($file, 404);

        return response()->download($file, $member->member_code.'-'.$document.'.'.pathinfo($file, PATHINFO_EXTENSION));
    }

    /** All files of the member in one ZIP. */
    public function downloadAll(int $person): BinaryFileResponse|RedirectResponse
    {
        $member = Member::findOrFail($person);

        $zipPath = tempnam(sys_get_temp_dir(), 'memberdocs');
        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::OVERWRITE);
        $added = 0;
        foreach (array_keys(self::FILE_COLUMNS) as $document) {
            $file = $this->filePath($member, $document);
            if ($file) {
                $zip->addFile($file, $member->member_code.'-'.$document.'.'.pathinfo($file, PATHINFO_EXTENSION));
                $added++;
            }
        }
        $zip->close();

        if ($added === 0) {
            @unlink($zipPath);

            return redirect()->route('admin.memberships.documents', $member->id)->withErrors(['file' => ui('No records found')]);
        }

        return response()->download($zipPath, $member->member_code.'-documents.zip')->deleteFileAfterSend(true);
    }

    /** Full path of the saved file, or null if the member has none (or the file is missing on disk). */
    private function filePath(Member $member, string $document): ?string
    {
        $column = self::FILE_COLUMNS[$document] ?? null;
        $path = $column ? $member->{$column} : null;
        $file = $path ? public_path($path) : null;

        return $file && is_file($file) ? $file : null;
    }
}
