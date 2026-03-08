<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Users') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="border-b bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">ID</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Name</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Email</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Role</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Email Verified</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">2FA</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-2 text-sm">#{{ $user->id }}</td>
                                        <td class="px-4 py-2 text-sm font-medium">{{ $user->name }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $user->email }}</td>
                                        <td class="px-4 py-2 text-sm">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                @if($user->isAdmin()) bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800
                                                @endif
                                            ">{{ ucfirst($user->role ?? 'customer') }}</span>
                                        </td>
                                        <td class="px-4 py-2 text-sm">
                                            @if($user->hasVerifiedEmail())
                                                <span class="text-green-600">✓ Yes</span>
                                            @else
                                                <span class="text-red-600">✗ No</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-sm">
                                            @if($user->isTwoFactorEnabled())
                                                <span class="text-green-600">✓ Enabled</span>
                                            @else
                                                <span class="text-gray-600">Disabled</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-sm">{{ $user->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-2 text-center text-gray-500">{{ __('No users found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
