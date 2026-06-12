<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use App\Models\Design;
use App\Models\Glass;
use App\Models\KeyLock;
use App\Models\Material;
use App\Models\Screen;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    protected array $map = [
        'designs'   => [Design::class,  ['name','code','price_per_sqm','description','is_active']],
        'materials' => [Material::class,['name','price_per_sqm','installation_rate_per_sqm','is_active']],
        'colors'    => [Color::class,   ['material_id','name','hex','price_per_sqm','is_active']],
        'glasses'   => [Glass::class,   ['material_id','name','price_per_sqm','is_active']],
        'screens'   => [Screen::class,  ['design_id','name_1','price_1_per_sqm','name_2','price_2_per_sqm','is_active']],
        'key_locks' => [KeyLock::class, ['design_id','name','price_each','is_active']],
    ];

    public function index(Request $request)
    {
        $tab = $request->get('tab', 'designs');
        if (! isset($this->map[$tab])) {
            $tab = 'designs';
        }
        [$modelClass] = $this->map[$tab];
        $rows = $tab === 'screens'
            ? $modelClass::orderBy('name_1')->get()
            : $modelClass::orderBy('name')->get();
        if (in_array($tab, ['colors', 'glasses'], true)) {
            $rows->load('material');
        }
        if (in_array($tab, ['screens', 'key_locks'], true)) {
            $rows->load('design');
        }

        return view('admin.pricing.index', [
            'tab' => $tab,
            'rows' => $rows,
            'fields' => $this->map[$tab][1],
            'materials' => in_array($tab, ['colors', 'glasses'], true) ? Material::orderBy('name')->get(['id', 'name']) : collect(),
            'designs' => in_array($tab, ['screens', 'key_locks'], true)
                ? Design::orderBy('name')->get(['id', 'name', 'price_per_sqm'])
                : collect(),
        ]);
    }

    public function store(Request $request, string $type)
    {
        abort_unless(isset($this->map[$type]), 404);
        [$modelClass, $fields] = $this->map[$type];

        $rules = $this->rulesFor($fields);
        $data = $request->validate($rules);
        $data['is_active'] = $request->boolean('is_active', true);

        $modelClass::create($data);
        \App\Models\Setting::flush();
        return redirect()->route('admin.pricing.index', ['tab' => $type])->with('success', 'Entry added.');
    }

    public function update(Request $request, string $type, int $id)
    {
        abort_unless(isset($this->map[$type]), 404);
        [$modelClass, $fields] = $this->map[$type];
        $model = $modelClass::findOrFail($id);

        $rules = $this->rulesFor($fields);
        $data = $request->validate($rules);
        $data['is_active'] = $request->boolean('is_active', true);

        $model->update($data);
        return redirect()->route('admin.pricing.index', ['tab' => $type])->with('success', 'Entry updated.');
    }

    public function destroy(string $type, int $id)
    {
        abort_unless(isset($this->map[$type]), 404);
        [$modelClass] = $this->map[$type];
        $modelClass::findOrFail($id)->delete();
        return redirect()->route('admin.pricing.index', ['tab' => $type])->with('success', 'Entry deleted.');
    }

    protected function rulesFor(array $fields): array
    {
        $map = [
            'material_id' => ['required','integer','exists:materials,id'],
            'design_id' => ['required','integer','exists:designs,id'],
            'name' => ['required','string','max:255'],
            'name_1' => ['required','string','max:255'],
            'name_2' => ['required','string','max:255'],
            'code' => ['nullable','string','max:50'],
            'hex'  => ['nullable','string','max:10'],
            'description' => ['nullable','string'],
            'price_per_sqm' => ['required','numeric','min:0'],
            'price_1_per_sqm' => ['required','numeric','min:0'],
            'price_2_per_sqm' => ['required','numeric','min:0'],
            'installation_rate_per_sqm' => ['required','numeric','min:0'],
            'price_each' => ['required','numeric','min:0'],
        ];
        $rules = [];
        foreach ($fields as $f) {
            if ($f === 'is_active') continue;
            $rules[$f] = $map[$f] ?? ['nullable'];
        }
        return $rules;
    }
}
