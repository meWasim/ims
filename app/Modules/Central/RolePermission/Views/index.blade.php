<flux:card>

    {{-- Header --}}
    <div class="flex items-center justify-between gap-4">

        <div>
            <flux:heading>
                Roles & Permissions
            </flux:heading>

            <flux:text class="mt-1">
                Manage system roles and their permissions.
            </flux:text>
        </div>

        <flux:button size="sm" icon="plus" wire:click="create">
            Assign Permissions
        </flux:button>

    </div>


    {{-- Success Message --}}
    @if (session()->has('success'))
        <flux:text class="mt-4 text-green-600">
            {{ session('success') }}
        </flux:text>
    @endif


    {{-- Table --}}
    <flux:table bleed container:class="mt-6">

        <flux:table.columns>

            <flux:table.column align="start">
                Role
            </flux:table.column>

            <flux:table.column>
                Permissions
            </flux:table.column>

            <flux:table.column align="end">
                Actions
            </flux:table.column>

        </flux:table.columns>


        <flux:table.rows>

            @forelse ($roles as $role)

                <flux:table.row :key="$role->id">

                    {{-- Role --}}
                    <flux:table.cell variant="strong">
                        {{ $role->name }}
                    </flux:table.cell>


                    {{-- Permissions --}}
                    <flux:table.cell>

                        @forelse ($role->permissions as $permission)
                            <span class="inline-block outline rounded bg-gray-100 px-2 py-1 text-xs mr-1 mb-1">
                                {{ $permission->name }}
                            </span>

                        @empty

                            <span class="text-gray-500 text-sm">
                                No permissions assigned
                            </span>
                        @endforelse

                    </flux:table.cell>


                    {{-- Actions --}}
                    <flux:table.cell align="end">

                        @if ($role->name !== 'admin')
                            <flux:button size="sm" variant="ghost" color="warning" icon="pencil"
                                wire:click="edit({{ $role->id }})">
                                Edit
                            </flux:button>

                            <flux:button size="sm" variant="ghost" color="danger" icon="trash"
                                wire:click="delete({{ $role->id }})">
                                Delete
                            </flux:button>
                        @endif

                    </flux:table.cell>

                </flux:table.row>

            @empty

                <flux:table.row>

                    <flux:table.cell align="center" colspan="3">
                        <span class="text-gray-500 text-sm">
                            No roles found.
                        </span>
                    </flux:table.cell>

                </flux:table.row>

            @endforelse

        </flux:table.rows>

    </flux:table>


    {{-- Add / Edit Modal --}}
    <flux:modal wire:model="showModal" name="role-permission-modal">

        <div class="space-y-6">

            <div>

                <flux:heading size="lg">
                    {{ $editingRoleId ? 'Edit Role Permissions' : 'Assign Role Permissions' }}
                </flux:heading>

                <flux:text class="mt-1">
                    Select a role and assign permissions.
                </flux:text>

            </div>


            {{-- Role Name / ID --}}
            <flux:input label="Role Name" placeholder="Enter role name, e.g. manager"
                wire:model="role_name" />

            @error('role_name')
                <flux:text class="mt-1 text-red-600">
                    {{ $message }}
                </flux:text>
            @enderror

            @if ($editingRoleId !== null)
                <flux:input label="Role ID" wire:model="role_id" disabled />
            @endif

            @error('role_id')
                <flux:text class="mt-1 text-red-600">
                    {{ $message }}
                </flux:text>
            @enderror


            {{-- Permissions --}}
            <div>

                <flux:text class="mb-2">
                    Permissions
                </flux:text>

                <div class="space-y-2">

                    @foreach ($permissions as $permission)
                        <label class="flex items-center gap-2">

                            <input type="checkbox" wire:model="permission_ids" value="{{ $permission->id }}">

                            <span class="text-sm">
                                {{ $permission->name }}
                            </span>

                        </label>
                    @endforeach

                </div>

                @error('permission_ids')
                    <flux:text class="mt-1 text-red-600">
                        {{ $message }}
                    </flux:text>
                @enderror

            </div>


            {{-- Buttons --}}
            <div class="flex justify-end gap-2">

                <flux:button variant="ghost" wire:click="$set('showModal', false)">
                    Cancel
                </flux:button>

                <flux:button wire:click="save">
                    {{ $editingRoleId ? 'Update' : 'Save' }}
                </flux:button>

            </div>

        </div>

    </flux:modal>

</flux:card>
