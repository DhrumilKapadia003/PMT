@extends('brackets/admin-ui::admin.layout.default')
@section('title', trans('Role Permissions'))
@section('body')
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-align-justify"></i> {{ trans('Role Permissions') }}
            </div>
            <div class="card-body">
                <form action="{{ url('admin/roles/' . $role->id . '/rolepermission/') }}" method="POST">
                    @csrf
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Module</th>
                                <th>Read</th>
                                <th>Write</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                // Filter out the record where name is exactly "admin"
                                $filteredPermissions = $permissions->reject(fn($p) => $p->name === 'admin');

                                // Group permissions by module
                                $groupedPermissions = [];
                                foreach ($filteredPermissions as $per) {
                                    $parts = explode('.', $per->name);
                                    $module = isset($parts[1]) ? $parts[1] : 'admin';
                                    $groupedPermissions[$module][] = $per;
                                }

                                // Custom labels for display
                                $customLabels = [
                                    'driver-document' => 'Certificate',
                                    'driver-proof' => 'Employee Document',
                                ];

                                // 🔤 Sort based on the label that will be displayed
                                uksort($groupedPermissions, function ($a, $b) use ($customLabels) {
                                    $labelA =
                                        $customLabels[$a] ??
                                        ucwords(str_replace('driver', 'Employee', str_replace('-', ' ', $a)));
                                    $labelB =
                                        $customLabels[$b] ??
                                        ucwords(str_replace('driver', 'Employee', str_replace('-', ' ', $b)));
                                    return strcasecmp($labelA, $labelB);
                                });

                            @endphp
                            <tr style="display:none">
                                <td><strong>Admin</strong></td>
                                <td colspan="3"> <!-- Spanning across all three columns (Read, Write, Delete) -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="permissionCheckbox-admin"
                                            name="permissions[admin][]" value="1" checked>
                                        <!-- Always checked and disabled -->
                                        <label class="form-check-label" for="permissionCheckbox-admin">
                                            Full Access (Required)
                                        </label>
                                    </div>
                                    <input type="hidden" name="permissions[admin][]" value="4">
                                    <!-- Hidden admin.translation.rescan -->
                                    <input type="hidden" name="permissions[admin][]" value="10">
                                </td>
                            </tr>

                            @foreach ($groupedPermissions as $module => $perms)
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input select-all-row" type="checkbox"
                                                id="selectAll-{{ $module }}" data-module="{{ $module }}">

                                            <label class="form-check-label" for="selectAll-{{ $module }}">
                                                <!-- <strong>{{ ucwords(str_replace('driver', 'Employee', str_replace('-', ' ', $module))) }}</strong> -->
                                                @php
                                                    // Custom label overrides
                                                    $customLabels = [
                                                        'driver-document' => 'Certificate',
                                                        'driver-proof' => 'Employee Document',
                                                    ];

                                                    $label =
                                                        $customLabels[$module] ??
                                                        ucwords(
                                                            str_replace(
                                                                'driver',
                                                                'Employee',
                                                                str_replace('-', ' ', $module),
                                                            ),
                                                        );
                                                @endphp

                                                <strong>{{ $label }}</strong>
                                            </label>
                                        </div>
                                    </td>


                                    <!-- Read Permissions (module, index, show) -->
                                    <td>
                                        @php
                                            $readPermissions = collect($perms)
                                                ->whereIn('name', [
                                                    'admin.' . $module,
                                                    'admin.' . $module . '.index',
                                                    'admin.' . $module . '.show',
                                                ])
                                                ->pluck('id')
                                                ->toArray();
                                            $isReadChecked = collect($permissionsForRoles)
                                                ->flatten(1)
                                                ->whereIn('permission_id', $readPermissions)
                                                ->isNotEmpty();
                                        @endphp
                                        <div class="form-check">
                                            <input class="form-check-input module-checkbox-{{ $module }}"
                                                type="checkbox" id="permissionCheckbox-{{ $module }}-read"
                                                name="permissions[{{ $module }}][read]"
                                                value="{{ implode(',', $readPermissions) }}"
                                                {{ $isReadChecked ? 'checked' : '' }}>
                                            <label class="form-check-label"
                                                for="permissionCheckbox-{{ $module }}-read"></label>
                                        </div>
                                    </td>

                                    <!-- Write Permissions (create, edit) -->
                                    <td>
                                        @php
                                            $writePermissions = collect($perms)
                                                ->whereIn('name', [
                                                    'admin.' . $module . '.create',
                                                    'admin.' . $module . '.edit',
                                                ])
                                                ->pluck('id')
                                                ->toArray();
                                            $isWriteChecked = collect($permissionsForRoles)
                                                ->flatten(1)
                                                ->whereIn('permission_id', $writePermissions)
                                                ->isNotEmpty();
                                        @endphp
                                        <div class="form-check">
                                            <input class="form-check-input module-checkbox-{{ $module }}"
                                                type="checkbox" id="permissionCheckbox-{{ $module }}-write"
                                                name="permissions[{{ $module }}][write]"
                                                value="{{ implode(',', $writePermissions) }}"
                                                {{ $isWriteChecked ? 'checked' : '' }}>
                                            <label class="form-check-label"
                                                for="permissionCheckbox-{{ $module }}-write"></label>
                                        </div>
                                    </td>

                                    <!-- Delete Permissions (delete, bulk-delete) -->
                                    <td>
                                        @php
                                            $deletePermissions = collect($perms)
                                                ->whereIn('name', [
                                                    'admin.' . $module . '.delete',
                                                    'admin.' . $module . '.bulk-delete',
                                                ])
                                                ->pluck('id')
                                                ->toArray();
                                            $isDeleteChecked = collect($permissionsForRoles)
                                                ->flatten(1)
                                                ->whereIn('permission_id', $deletePermissions)
                                                ->isNotEmpty();
                                        @endphp
                                        <div class="form-check">
                                            <input class="form-check-input module-checkbox-{{ $module }}"
                                                type="checkbox" id="permissionCheckbox-{{ $module }}-delete"
                                                name="permissions[{{ $module }}][delete]"
                                                value="{{ implode(',', $deletePermissions) }}"
                                                {{ $isDeleteChecked ? 'checked' : '' }}>
                                            <label class="form-check-label"
                                                for="permissionCheckbox-{{ $module }}-delete"></label>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <button type="submit" class="btn btn-primary float-right">Submit</button>
                </form>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const modules = @json(array_keys($groupedPermissions));

                        modules.forEach(module => {
                            const selectAll = document.querySelector(`#selectAll-${module}`);
                            const checkboxes = document.querySelectorAll(`.module-checkbox-${module}`);

                            // When 'Select All' is toggled
                            selectAll?.addEventListener('change', function() {
                                checkboxes.forEach(cb => cb.checked = this.checked);
                            });

                            // When any Read/Write/Delete checkbox is toggled
                            checkboxes.forEach(cb => {
                                cb.addEventListener('change', function() {
                                    const allChecked = Array.from(checkboxes).every(input => input
                                        .checked);
                                    selectAll.checked = allChecked;
                                });
                            });

                            // Initial check: if all individual boxes are checked, mark 'Select All' checked
                            const allChecked = Array.from(checkboxes).every(input => input.checked);
                            if (selectAll) {
                                selectAll.checked = allChecked;
                            }
                        });
                    });
                </script>

            </div>
        </div>
    </div>
@endsection
<style>
    /* Properly style the checkboxes */
    .form-check-input {
        position: relative !important;
        /* Ensure they stay in place */
        margin: 5px;
        /* Add spacing around checkboxes */
        width: 18px;
        height: 18px;
        vertical-align: middle;
    }

    /* Ensure label and checkbox align properly */
    .form-check {
        display: flex;
        align-items: center;
        gap: 5px;
        /* Space between checkbox and label */
    }
</style>
