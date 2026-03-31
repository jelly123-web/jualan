@extends('layouts.app')

@section('title', 'Table Access')

@push('styles')
<style>
    .access-shell { display: grid; gap: 24px; }
    .access-card {
        background: #fff;
        border: 1px solid #dceee2;
        border-radius: 28px;
        box-shadow: 0 18px 40px rgba(63, 143, 99, 0.08);
    }
    .access-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 860px;
    }
    .access-table th,
    .access-table td {
        padding: 16px 14px;
        border-bottom: 1px solid #edf4ef;
        vertical-align: top;
    }
    .access-table thead th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #5c7a68;
        background: #f7fbf8;
        position: sticky;
        top: 0;
        z-index: 1;
    }
    .access-check {
        width: 22px;
        height: 22px;
        accent-color: #2f8f53;
    }
    .role-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 999px;
        background: #edf8f1;
        color: #2f6c4b;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }
</style>
@endpush

@section('content')
<div class="access-shell">
    <div>
        <p class="text-green-600 font-medium">Kontrol akses dari database</p>
        <h2 class="font-display text-3xl md:text-4xl font-bold text-green-900">Table Access</h2>
        <p class="text-sm text-slate-500 mt-2">Checklist ini menentukan fitur apa saja yang boleh dipakai oleh setiap role. Superadmin selalu full akses.</p>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-green-800 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="access-card p-6 md:p-8">
        <div class="flex flex-wrap gap-3 mb-6">
            <span class="role-chip">superadmin: full access</span>
            @foreach($roles as $role)
                <span class="role-chip">{{ $role }}</span>
            @endforeach
        </div>

        <form action="{{ route('table-access.update') }}" method="POST" class="space-y-8">
            @csrf

            @foreach($permissions as $groupName => $groupPermissions)
                <section class="space-y-4">
                    <div>
                        <h3 class="text-xl font-bold text-green-950">{{ $groupName }}</h3>
                        <p class="text-sm text-slate-500">Atur checklist hak akses untuk grup fitur ini.</p>
                    </div>

                    <div class="overflow-x-auto rounded-[24px] border border-green-100">
                        <table class="access-table">
                            <thead>
                                <tr>
                                    <th style="min-width: 320px;">Fitur</th>
                                    @foreach($roles as $role)
                                        <th class="text-center">{{ strtoupper($role) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($groupPermissions as $permissionKey => $permission)
                                    <tr>
                                        <td>
                                            <p class="font-bold text-green-950">{{ $permission['label'] }}</p>
                                            <p class="text-sm text-slate-500 mt-1">{{ $permission['description'] }}</p>
                                            <p class="text-[11px] font-mono text-slate-400 mt-2">{{ $permissionKey }}</p>
                                        </td>
                                        @foreach($roles as $role)
                                            <td class="text-center">
                                                <input
                                                    type="checkbox"
                                                    class="access-check"
                                                    name="permissions[{{ $role }}][{{ $permissionKey }}]"
                                                    value="1"
                                                    {{ !empty($matrix[$role][$permissionKey]) ? 'checked' : '' }}
                                                >
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endforeach

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-2xl bg-green-600 text-white font-bold shadow-lg shadow-green-100 hover:bg-green-700 transition-all">
                    Simpan Hak Akses
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
