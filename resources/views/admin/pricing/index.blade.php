@extends('layouts.app')
@section('title','Admin Pricing Sheet')
@section('subtitle','Only admins can manage pricing. All prices are per m² unless stated.')

@section('content')
@php
    $tabs = [
        'designs' => 'Designs',
        'materials' => 'Materials',
        'colors' => 'Colors',
        'glasses' => 'Glass',
        'screens' => 'Screens',
        'key_locks' => 'Key Locks (per piece)',
    ];
    $labels = [
        'material_id' => 'Material',
        'design_id' => 'Design',
        'name_1' => 'Name 1',
        'price_1_per_sqm' => 'Price 1 / m²',
        'name_2' => 'Name 2',
        'price_2_per_sqm' => 'Price 2 / m²',
        'name' => 'Name','code' => 'Code','hex' => 'Color Hex','description' => 'Description',
        'price_per_sqm' => 'Price / m²',
        'installation_rate_per_sqm' => 'Installation / m²',
        'price_each' => 'Price / piece',
    ];
@endphp

<div class="card">
    <div class="border-b border-slate-100 px-2 pt-2 flex flex-wrap gap-1">
        @foreach($tabs as $k => $label)
            <a href="{{ route('admin.pricing.index', ['tab' => $k]) }}"
               class="px-4 py-2.5 text-sm font-medium rounded-t-lg {{ $tab === $k ? 'bg-brand-500 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="p-5">
        <form method="POST" action="{{ route('admin.pricing.store', $tab) }}" class="bg-slate-50 border border-slate-200 rounded-lg p-4 mb-5">
            @csrf
            <div class="text-sm font-semibold text-slate-700 mb-3">Add new entry</div>
            <div class="grid grid-cols-1 md:grid-cols-{{ min(count($fields), 5) }} gap-3">
                @foreach($fields as $f)
                    @if($f === 'is_active')
                        <label class="flex items-center gap-2 text-sm text-slate-700 md:col-span-1 self-end mb-1.5">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded">Active
                        </label>
                    @elseif($f === 'description')
                        <div class="md:col-span-full">
                            <label class="label">{{ $labels[$f] ?? $f }}</label>
                            <textarea name="{{ $f }}" rows="2" class="textarea"></textarea>
                        </div>
                    @elseif($f === 'material_id')
                        <div>
                            <label class="label">{{ $labels[$f] ?? ucfirst(str_replace('_',' ',$f)) }}</label>
                            <select name="material_id" class="select" required>
                                <option value="">Select material</option>
                                @foreach($materials as $material)
                                    <option value="{{ $material->id }}">{{ $material->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @elseif($f === 'design_id')
                        <div>
                            <label class="label">{{ $labels[$f] ?? ucfirst(str_replace('_',' ',$f)) }}</label>
                            <select name="design_id" class="select" required>
                                <option value="">Select design</option>
                                @foreach($designs as $design)
                                    <option value="{{ $design->id }}">{{ $design->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div>
                            <label class="label">{{ $labels[$f] ?? ucfirst(str_replace('_',' ',$f)) }}</label>
                            @if(in_array($f, ['price_per_sqm','price_1_per_sqm','price_2_per_sqm','installation_rate_per_sqm','price_each']))
                                <input type="number" step="0.01" min="0" name="{{ $f }}" class="input" required>
                            @elseif($f === 'hex')
                                <input type="text" name="{{ $f }}" placeholder="#FFFFFF" class="input">
                            @else
                                <input type="text" name="{{ $f }}" class="input" {{ in_array($f, ['name','name_1','name_2']) ? 'required' : '' }}>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="mt-3 flex justify-end">
                <button class="btn btn-primary btn-sm">+ Add</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="data">
                <thead>
                    <tr>
                        @if($tab === 'screens')
                            <th>Design</th>
                            <th>Name 1</th>
                            <th>Price 1 / m²</th>
                            <th>Name 2</th>
                            <th>Price 2 / m²</th>
                            <th>Active</th>
                        @else
                            @foreach($fields as $f)
                                <th>{{ $labels[$f] ?? ucfirst(str_replace('_',' ',$f)) }}</th>
                            @endforeach
                        @endif
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <form method="POST" action="{{ route('admin.pricing.update', [$tab, $row->id]) }}" id="f-{{ $row->id }}">@csrf @method('PUT')</form>
                            @if($tab === 'screens')
                                <td>
                                    <select form="f-{{ $row->id }}" name="design_id" class="select !py-1 max-w-[200px]" required>
                                        <option value="">Select design</option>
                                        @foreach($designs as $design)
                                            <option value="{{ $design->id }}" {{ (int) $row->design_id === (int) $design->id ? 'selected' : '' }}>{{ $design->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input form="f-{{ $row->id }}" type="text" name="name_1" value="{{ $row->name_1 }}" class="input !py-1 max-w-[200px]" required>
                                </td>
                                <td>
                                    <input form="f-{{ $row->id }}" type="number" step="0.01" min="0" name="price_1_per_sqm" value="{{ $row->price_1_per_sqm }}" class="input !py-1 max-w-[140px]" required>
                                </td>
                                <td>
                                    <input form="f-{{ $row->id }}" type="text" name="name_2" value="{{ $row->name_2 }}" class="input !py-1 max-w-[200px]" required>
                                </td>
                                <td>
                                    <input form="f-{{ $row->id }}" type="number" step="0.01" min="0" name="price_2_per_sqm" value="{{ $row->price_2_per_sqm }}" class="input !py-1 max-w-[140px]" required>
                                </td>
                                <td>
                                    <label class="flex items-center gap-2 text-sm">
                                        <input form="f-{{ $row->id }}" type="checkbox" name="is_active" value="1" {{ $row->is_active ? 'checked' : '' }} class="rounded">
                                        {{ $row->is_active ? 'Active' : 'Inactive' }}
                                    </label>
                                </td>
                            @else
                                @foreach($fields as $f)
                                    <td>
                                        @if($f === 'is_active')
                                            <label class="flex items-center gap-2 text-sm">
                                                <input form="f-{{ $row->id }}" type="checkbox" name="is_active" value="1" {{ $row->is_active ? 'checked' : '' }} class="rounded">
                                                {{ $row->is_active ? 'Active' : 'Inactive' }}
                                            </label>
                                        @elseif(in_array($f, ['price_per_sqm','installation_rate_per_sqm','price_each']))
                                            <input form="f-{{ $row->id }}" type="number" step="0.01" min="0" name="{{ $f }}" value="{{ $row->$f }}" class="input !py-1 max-w-[140px]" required>
                                        @elseif($f === 'description')
                                            <textarea form="f-{{ $row->id }}" name="{{ $f }}" class="textarea !py-1" rows="1">{{ $row->$f }}</textarea>
                                        @elseif($f === 'material_id')
                                            <select form="f-{{ $row->id }}" name="material_id" class="select !py-1 max-w-[200px]" required>
                                                <option value="">Select material</option>
                                                @foreach($materials as $material)
                                                    <option value="{{ $material->id }}" {{ (int) $row->material_id === (int) $material->id ? 'selected' : '' }}>{{ $material->name }}</option>
                                                @endforeach
                                            </select>
                                        @elseif($f === 'design_id')
                                            <select form="f-{{ $row->id }}" name="design_id" class="select !py-1 max-w-[200px]" required>
                                                <option value="">Select design</option>
                                                @foreach($designs as $design)
                                                    <option value="{{ $design->id }}" {{ (int) $row->design_id === (int) $design->id ? 'selected' : '' }}>{{ $design->name }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input form="f-{{ $row->id }}" type="text" name="{{ $f }}" value="{{ $row->$f }}" class="input !py-1 max-w-[200px]" {{ $f === 'name' ? 'required' : '' }}>
                                        @endif
                                    </td>
                                @endforeach
                            @endif
                            <td class="text-right whitespace-nowrap">
                                <button form="f-{{ $row->id }}" class="btn btn-primary btn-sm">Save</button>
                                <form method="POST" action="{{ route('admin.pricing.destroy', [$tab, $row->id]) }}" class="inline" onsubmit="return confirm('Delete this entry?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($fields)+1 }}" class="text-center text-slate-500 py-8">No entries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
