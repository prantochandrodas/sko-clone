<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveCentralInstructionRequest;
use App\Models\CentralInstruction;
use App\Models\CentralInstructionCategory;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class CentralInstructionController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'central_instruction_category_id' => ['nullable', 'integer'],
            'target_scope' => ['nullable', Rule::in(array_keys(CentralInstruction::TARGET_SCOPES))],
            'instruction_status' => ['nullable', Rule::in(array_keys(CentralInstruction::STATUSES))],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $search = $validated['search'] ?? '';
        $categoryId = $validated['central_instruction_category_id'] ?? null;
        $targetScope = $validated['target_scope'] ?? '';
        $instructionStatus = $validated['instruction_status'] ?? '';
        $status = $validated['status'] ?? '';

        $query = CentralInstruction::with(['category', 'organization']);

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title_bn', 'like', '%'.$search.'%')
                    ->orWhere('title_en', 'like', '%'.$search.'%')
                    ->orWhere('reference_no', 'like', '%'.$search.'%');
            });
        }

        if ($categoryId) {
            $query->where('central_instruction_category_id', $categoryId);
        }

        if ($targetScope !== '') {
            $query->where('target_scope', $targetScope);
        }

        if ($instructionStatus !== '') {
            $query->where('instruction_status', $instructionStatus);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $instructions = $query->orderByDesc('issued_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $categories = CentralInstructionCategory::orderBy('sort_order')->orderBy('id')->get();
        $targetScopes = CentralInstruction::TARGET_SCOPES;
        $statuses = CentralInstruction::STATUSES;

        return view('admin.central-instructions.index', compact(
            'instructions',
            'categories',
            'targetScopes',
            'statuses',
            'search',
            'categoryId',
            'targetScope',
            'instructionStatus',
            'status',
        ));
    }

    public function create(): View
    {
        return $this->formView(new CentralInstruction([
            'target_scope' => 'central',
            'issued_date' => today(),
            'instruction_status' => 'active',
            'is_important' => false,
            'is_new' => true,
            'sort_order' => 0,
            'is_active' => true,
        ]));
    }

    public function store(SaveCentralInstructionRequest $request): RedirectResponse
    {
        return $this->save($request, new CentralInstruction);
    }

    public function edit(CentralInstruction $centralInstruction): View
    {
        return $this->formView($centralInstruction);
    }

    public function update(
        SaveCentralInstructionRequest $request,
        CentralInstruction $centralInstruction,
    ): RedirectResponse {
        return $this->save($request, $centralInstruction);
    }

    public function destroy(CentralInstruction $centralInstruction): RedirectResponse
    {
        $filePath = $centralInstruction->file_path;
        $centralInstruction->delete();
        $this->deleteUpload($filePath);

        return to_route('admin.central-instructions.index')->with('success', ui('Record deleted'));
    }

    private function formView(CentralInstruction $instruction): View
    {
        $categories = CentralInstructionCategory::query()
            ->where(function ($q) use ($instruction): void {
                $q->where('is_active', true)
                    ->orWhere('id', $instruction->central_instruction_category_id);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $organizations = Organization::withoutGlobalScope('user-access')
            ->where(function ($q) use ($instruction): void {
                $q->where('status', 'active')
                    ->orWhere('id', $instruction->organization_id);
            })
            ->orderBy('name_bn')
            ->get();

        $targetScopes = CentralInstruction::TARGET_SCOPES;
        $statuses = CentralInstruction::STATUSES;

        return view('admin.central-instructions.form', compact(
            'instruction',
            'categories',
            'organizations',
            'targetScopes',
            'statuses',
        ));
    }

    private function save(SaveCentralInstructionRequest $request, CentralInstruction $instruction): RedirectResponse
    {
        $data = $request->safe()->except(['file', 'remove_file']);
        $data['organization_id'] = ($data['organization_id'] ?? null) ?: null;

        $oldFile = $instruction->file_path;
        $newFile = null;
        $removeExisting = $request->boolean('remove_file');

        if ($removeExisting) {
            $data['file_path'] = null;
        }

        try {
            if ($request->hasFile('file')) {
                $newFile = UploadHelper::upload($request->file('file'), 'central-instructions/files');
                $data['file_path'] = $newFile;
            }

            $instruction->fill($data)->save();
        } catch (Throwable $exception) {
            $this->deleteUpload($newFile);
            throw $exception;
        }

        if ($newFile || $removeExisting) {
            $this->deleteUpload($oldFile);
        }

        if ($request->user()->can('central-instructions.view')) {
            return to_route('admin.central-instructions.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/central-instructions/')) {
            Storage::disk('uploads')->delete(substr($path, 8));
        }
    }
}
