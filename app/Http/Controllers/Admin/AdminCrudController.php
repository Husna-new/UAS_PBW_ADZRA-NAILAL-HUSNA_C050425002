<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Media;
use App\Support\PortalFormat;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Fondasi CRUD admin: otorisasi Policy, pencarian whereLike, paginasi,
 * slug unik, dan unggahan gambar melalui disk konfigurasi.
 */
abstract class AdminCrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    /** @var class-string<FormRequest> */
    protected string $request;

    protected string $title;

    protected string $routeName;

    protected string $description = '';

    /** @var array<int, string> */
    protected array $searchable = [];

    /** @var array<int, string> */
    protected array $with = [];

    /** @var array<string, string> */
    protected array $orderBy = ['id' => 'desc'];

    protected ?string $imageField = null;

    protected string $imageFolder = 'media';

    /** @var array<string, mixed> */
    protected array $defaults = [];

    /** @var array<int, array<string, mixed>> */
    protected array $columns = [];

    /** @var array<int, array<string, mixed>> */
    protected array $fields = [];

    /** @var array<int, array<string, mixed>> */
    protected array $filters = [];

    /** @var array<string, string> */
    protected array $detailFields = [];

    public function index(Request $request): View
    {
        $this->authorize('viewAny', $this->model);

        $q = trim((string) $request->query('q', ''));
        $query = $this->model::query()->with($this->with);
        $this->applyExtraFilters($query, $request);

        if ($q !== '') {
            $pattern = PortalFormat::likePattern($q);
            $query->where(function ($query) use ($pattern) {
                foreach ($this->searchable as $column) {
                    $query->orWhereLike($column, $pattern);
                }
            });
        }

        foreach ($this->orderBy as $column => $direction) {
            $query->orderBy($column, $direction);
        }

        $appends = $request->only(array_merge(['q'], array_column($this->filters, 'name')));
        $records = $query->paginate(10)->appends($appends);

        return view('admin.partials.index', array_merge([
            'records' => $records,
            'q' => $q,
            'title' => $this->title,
            'description' => $this->description,
            'routeName' => $this->routeName(),
            'modelClass' => $this->model,
            'columns' => $this->columns,
            'filters' => $this->filters,
            'format' => PortalFormat::class,
            'media' => Media::class,
        ], $this->indexData()));
    }

    public function create(): View
    {
        $this->authorize('create', $this->model);

        return $this->formView(null);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', $this->model);

        $formRequest = $this->makeFormRequest();
        $data = $this->prepareData($formRequest, null);
        $record = $this->model::create($data);
        $this->afterSave($record, $data, null);

        return redirect()->route($this->routeName().'.index')
            ->with('success', "{$this->title} berhasil ditambahkan.");
    }

    public function show(int|string $record): View
    {
        $record = $this->findRecord($record);
        $this->authorize('view', $record);

        $fields = $this->detailFields !== []
            ? $this->detailFields
            : collect($record->getFillable())->mapWithKeys(fn (string $field): array => [$field => Str::headline($field)])->all();

        return view('admin.partials.show', [
            'record' => $record,
            'title' => $this->title,
            'routeName' => $this->routeName(),
            'fields' => $fields,
            'imageField' => $this->imageField,
            'format' => PortalFormat::class,
            'media' => Media::class,
        ]);
    }

    public function edit(int|string $record): View
    {
        $record = $this->findRecord($record);
        $this->authorize('update', $record);

        return $this->formView($record);
    }

    public function update(Request $request, int|string $record): RedirectResponse
    {
        $record = $this->findRecord($record);
        $this->authorize('update', $record);

        $formRequest = $this->makeFormRequest();
        $data = $this->prepareData($formRequest, $record);
        $oldImage = $this->imageField !== null ? $record->{$this->imageField} : null;
        $record->update($data);

        if ($this->imageField !== null && isset($data[$this->imageField]) && $oldImage !== $data[$this->imageField]) {
            Media::delete($oldImage);
        }

        $this->afterSave($record, $data, $oldImage);

        return redirect()->route($this->routeName().'.index')
            ->with('success', "{$this->title} berhasil diperbarui.");
    }

    public function destroy(int|string $record): RedirectResponse
    {
        $record = $this->findRecord($record);
        $this->authorize('delete', $record);

        $oldImage = $this->imageField !== null ? $record->{$this->imageField} : null;
        $record->delete();
        Media::delete($oldImage);

        return redirect()->route($this->routeName().'.index')
            ->with('success', "{$this->title} berhasil dihapus.");
    }

    protected function routeName(): string
    {
        return $this->routeName;
    }

    protected function findRecord(int|string $record): Model
    {
        return $this->model::query()->with($this->with)->findOrFail($record);
    }

    protected function makeFormRequest(): FormRequest
    {
        /** @var FormRequest $formRequest */
        $formRequest = app($this->request);
        $formRequest->validateResolved();

        return $formRequest;
    }

    /**
     * @return array<string, mixed>
     */
    protected function prepareData(FormRequest $request, ?Model $record): array
    {
        $data = $request->validated();

        if ($record === null) {
            $data = array_merge($this->defaults, $data);
        }

        if ($this->imageField !== null && $request->hasFile($this->imageField)) {
            $data[$this->imageField] = Media::upload($request->file($this->imageField), $this->imageFolder);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function afterSave(Model $record, array $data, ?string $oldImage): void
    {
        //
    }

    protected function applyExtraFilters(Builder $query, Request $request): void
    {
        //
    }

    /**
     * @return array<string, mixed>
     */
    protected function indexData(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function formData(?Model $record): array
    {
        return [];
    }

    /**
     * @return View
     */
    protected function formView(?Model $record): View
    {
        return view('admin.partials.form', array_merge([
            'record' => $record,
            'title' => $this->title,
            'description' => $this->description,
            'routeName' => $this->routeName(),
            'fields' => $this->fields,
            'defaults' => $this->defaults,
            'format' => PortalFormat::class,
            'media' => Media::class,
        ], $this->formData($record)));
    }
}
