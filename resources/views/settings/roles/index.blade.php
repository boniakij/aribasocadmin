<x-app-layout>
    <div class="flex flex-col justify-between items-start mt-6 mb-6 md:flex-row md:items-center">
        <h2 class="text-xl font-bold text-slate-800">
            Roles & Permissions
        </h2>
        <a href="{{ route('settings.roles.create') }}"
            class="px-4 py-2 bg-slate-800 text-white text-sm font-semibold rounded-lg hover:bg-slate-700 transition">
            Create New Role
        </a>
    </div>

    <div class="w-full overflow-hidden rounded-lg shadow-xs border border-slate-200">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-slate-500 uppercase border-b bg-slate-50">
                        <th class="px-4 py-3">Role Name</th>
                        <th class="px-4 py-3">Guard</th>
                        <th class="px-4 py-3">Permissions</th>
                        <th class="px-4 py-3">Users Count</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @foreach($roles as $role)
                        <tr class="text-slate-700">
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <div>
                                        <p class="font-semibold">{{ $role->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs font-mono text-slate-500">
                                {{ $role->guard_name }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($role->permissions->take(5) as $permission)
                                        <span
                                            class="px-2 py-1 font-semibold leading-tight text-blue-700 bg-blue-100 rounded-full text-xs">
                                            {{ $permission->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400 italic">No direct permissions</span>
                                    @endforelse
                                    @if($role->permissions->count() > 5)
                                        <span
                                            class="px-2 py-1 font-semibold leading-tight text-slate-700 bg-slate-100 rounded-full text-xs box-border">
                                            +{{ $role->permissions->count() - 5 }} more
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $role->users_count ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-4 text-sm">
                                    <button
                                        class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg focus:outline-none focus:shadow-outline-gray"
                                        aria-label="Edit">
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                            </path>
                                        </svg>
                                    </button>
                                    <button
                                        class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg focus:outline-none focus:shadow-outline-gray"
                                        aria-label="Delete">
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>