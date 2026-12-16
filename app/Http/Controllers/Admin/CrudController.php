<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Generic CRUD for simple CMS models. Child controllers only describe
 * their fields (form) and columns (list table).
 *
 * Field: ['name', 'label', 'type' => text|textarea|richtext|image|icon|number|checkbox|select|date|lines,
 *         'rules' => '...', 'col' => 12|8|6|4|3, 'options' => [...], 'help' => '...', 'default' => ...]
 * Column: [key, label, type = text|image|icon|toggle|badge|date|stars|slug]
 */
abstract class CrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    protected string $route;

    protected string $title;

    protected string $singular;

    protected string $icon = 'fa-solid fa-layer-group';

    protected string $description = '';

    protected array $searchable = ['title'];

    protected ?string $slugFrom = null;

    /** Optional filter tabs: column => [value => label] */
    protected array $filters = [];

    abstract protected function fields(): array;

    abstract protected function columns(): array;

    protected function query()
    {
        return $this->model::query();
    }

    protected function hasColumn(string $col): bool
    {
        return Schema::hasColumn((new $this->model)->getTable(), $col);
    }

    protected function meta(): array
    {
        return [
            'route' => $this->route,
            'title' => $this->title,
            'singular' => $this->singular,
            'icon' => $this->icon,
            'description' => $this->description,
            'filters' => $this->filters,
            'searchable' => ! empty($this->searchable),
        ];
    }

    public function index(Request $request)
    {
        $q = $this->query();

        if ($s = trim((string) $request->get('q'))) {
            $q->where(function ($w) use ($s) {
                foreach ($this->searchable as $col) {
                    $w->orWhere($col, 'like', "%{$s}%");
                }
            });
        }
        foreach (array_keys($this->filters) as $col) {
            if ($request->filled($col)) {
                $q->where($col, $request->get($col));
            }
        }

        $this->hasColumn('sort_order') ? $q->orderBy('sort_order')->orderBy('id') : $q->latest('id');

        return view('admin.crud.index', [
            'items' => $q->paginate(20)->withQueryString(),
            'columns' => $this->columns(),
            'meta' => $this->meta(),
        ]);
    }

    public function create()
    {
        $item = new $this->model;
        foreach ($this->fields() as $f) {
            if (array_key_exists('default', $f)) {
                $item->{$f['name']} = $f['default'];
            }
        }
        if ($this->hasColumn('sort_order')) {
            $item->sort_order = (int) $this->model::max('sort_order') + 1;
        }
        if ($this->hasColumn('is_active') && $item->is_active === null) {
            $item->is_active = true;
        }

        return $this->form($item);
    }

    public function store(Request $request)
    {
        $item = $this->model::create($this->validated($request));

        return $this->redirectAfterSave($request, $item, "{$this->singular} created successfully.");
    }

    public function edit($id)
    {
        return $this->form($this->model::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $item = $this->model::findOrFail($id);
        $item->update($this->validated($request, $item));

        return $this->redirectAfterSave($request, $item, "{$this->singular} updated successfully.");
    }

    public function destroy($id)
    {
        $item = $this->model::findOrFail($id);
        foreach ($this->fields() as $f) {
            if ($f['type'] === 'image') {
                $this->deleteFile($item->{$f['name']});
            }
        }
        $item->delete();

        return redirect()->route("admin.{$this->route}.index")->with('success', "{$this->singular} deleted.");
    }

    protected function form(Model $item)
    {
        return view('admin.crud.form', ['item' => $item, 'fields' => $this->fields(), 'meta' => $this->meta()]);
    }

    protected function redirectAfterSave(Request $request, Model $item, string $msg)
    {
        return match ($request->input('_after')) {
            'new' => redirect()->route("admin.{$this->route}.create")->with('success', $msg),
            'stay' => redirect()->route("admin.{$this->route}.edit", $item->id)->with('success', $msg),
            default => redirect()->route("admin.{$this->route}.index")->with('success', $msg),
        };
    }

    protected function validated(Request $request, ?Model $item = null): array
    {
        $rules = [];
        $names = [];
        foreach ($this->fields() as $f) {
            $name = $f['name'];
            $rule = $f['rules'] ?? 'nullable';
            $names[$name] = strtolower($f['label']);
            if ($name === 'slug') {
                $rule = 'nullable|alpha_dash|max:255';
            }
            if ($f['type'] === 'image') {
                $required = str_contains($rule, 'required');
                $rules[$name.'_file'] = 'nullable|image|max:5120';
                $rules[$name.'_url'] = ($required ? 'required_without:'.$name.'_file|' : 'nullable|').'max:1000';
                $names[$name.'_url'] = strtolower($f['label']);
                $names[$name.'_file'] = strtolower($f['label']);
            } elseif ($f['type'] !== 'checkbox') {
                $rules[$name] = $rule;
            }
        }

        $request->validate($rules, [], $names);

        $data = [];
        foreach ($this->fields() as $f) {
            $name = $f['name'];
            switch ($f['type']) {
                case 'checkbox':
                    $data[$name] = $request->boolean($name);
                    break;
                case 'image':
                    if ($request->hasFile($name.'_file')) {
                        $this->deleteFile($item?->{$name});
                        $data[$name] = $request->file($name.'_file')->store('uploads/'.$this->route, 'public');
                    } else {
                        $url = trim((string) $request->input($name.'_url'));
                        if ($item && $url !== (string) $item->{$name}) {
                            $this->deleteFile($item->{$name});
                        }
                        $data[$name] = $url ?: null;
                    }
                    break;
                case 'number':
                    $data[$name] = (int) $request->input($name, 0);
                    break;
                default:
                    $v = $request->input($name);
                    $data[$name] = ($v === '' ? null : $v);
            }
        }

        if ($this->slugFrom && array_key_exists('slug', $data)) {
            $data['slug'] = $this->uniqueSlug((string) ($data['slug'] ?: ($data[$this->slugFrom] ?? '')), $item?->id);
        }

        return $data;
    }

    protected function uniqueSlug(string $slug, ?int $ignoreId): string
    {
        $slug = Str::slug($slug) ?: Str::lower(Str::random(6));
        $base = $slug;
        $i = 2;
        while ($this->model::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    protected function deleteFile(?string $path): void
    {
        if ($path && ! preg_match('#^(https?:)?//#', $path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
