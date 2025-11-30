<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                @if(auth()->user()->hasRole('SuperAdmin'))
                    Companies
                @else
                    Team Members
                @endif
            </h2>

            @if(auth()->user()->hasAnyRole(['SuperAdmin', 'Admin']))
                <a href="{{ route('invitations.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md
                          font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700
                          focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Invite
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 rounded-md bg-green-50 px-4 py-3 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        @if(auth()->user()->hasRole('SuperAdmin'))
                            <table class="min-w-full text-sm text-left border border-gray-200">
                                <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                                    <tr>
                                        <th class="px-4 py-3 border-b">Company Name</th>
                                        <th class="px-4 py-3 border-b text-center">Users</th>
                                        <th class="px-4 py-3 border-b text-center">Total Generated URLs</th>
                                        <th class="px-4 py-3 border-b text-center">Total URL Hits</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse($companies as $company)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <div class="font-medium text-gray-900">{{ $company->name }}</div>
                                                @if($company->domain)
                                                    <div class="text-xs text-gray-500">{{ $company->domain }}</div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                {{ $company->users_count }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                {{ $company->urls_count }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                {{ $company->urls_sum_clicks ?? 0 }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                                No clients found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        @elseif(auth()->user()->hasRole('Admin'))
                            <table class="min-w-full text-sm text-left border border-gray-200">
                                <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                                    <tr>
                                        <th class="px-4 py-3 border-b">Name</th>
                                        <th class="px-4 py-3 border-b">Email</th>
                                        <th class="px-4 py-3 border-b text-center">Role</th>
                                        <th class="px-4 py-3 border-b text-center">Total Generated URLs</th>
                                        <th class="px-4 py-3 border-b text-center">Total URL Hits</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse($teamMembers as $member)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <div class="font-medium text-gray-900">{{ $member->name }}</div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="text-sm text-gray-900">{{ $member->email }}</div>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                {{ $member->getRoleNames()->implode(', ') }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                {{ $member->urls_count }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                {{ $member->urls_sum_clicks ?? 0 }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                                No team members found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
