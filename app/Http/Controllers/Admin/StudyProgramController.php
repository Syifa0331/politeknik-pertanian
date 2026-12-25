<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\TextList;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', StudyProgram::class);

        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', StudyProgram::class);

        return $this->listing($request);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        Gate::authorize('create', StudyProgram::class);

        $program = new StudyProgram();
        $this->fillProgram($program, $request, $request->validated());
        $program->save();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil disimpan.');
    }

    public function edit(Request $request, StudyProgram $studyProgram): View
    {
        Gate::authorize('update', $studyProgram);

        return $this->listing($request, $studyProgram);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('update', $studyProgram);

        $this->fillProgram($studyProgram, $request, $request->validated());
        $studyProgram->save();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('delete', $studyProgram);

        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function fillProgram(StudyProgram $program, Request $request, array $data): void
    {
        $program->fill([
            'name' => $data['name'],
            'degree' => $data['degree'],
            'accreditation' => $data['accreditation'],
            'icon' => filled($data['icon'] ?? null) ? $data['icon'] : null,
            'summary' => $data['summary'] ?? null,
            'description' => $data['description'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        $program->competencies = TextList::lines($data['competencies'] ?? null);
    }

    private function listing(Request $request, ?StudyProgram $editing = null): View
    {
        $q = trim((string) $request->query('q', ''));
        $term = '%'.$q.'%';

        $programs = StudyProgram::query()
            ->when($q !== '', function (Builder $query) use ($term): void {
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->whereLike('name', $term)
                        ->orWhereLike('degree', $term)
                        ->orWhereLike('accreditation', $term)
                        ->orWhereLike('summary', $term);
                });
            })
            ->ordered()
            ->paginate(8)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'editing' => $editing,
            'q' => $q,
        ]);
    }
}
