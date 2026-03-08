<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Reviews') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="space-y-4">
                        @forelse($reviews as $review)
                            <div class="border rounded-lg p-4 hover:bg-gray-50">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $review->book->title }}</h3>
                                        <p class="text-sm text-gray-600">{{ __('by') }} {{ $review->user->name }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 text-sm" onclick="return confirm('Are you sure?')">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                                
                                <div class="text-yellow-600 text-sm mb-2">
                                    {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                </div>
                                
                                <p class="text-gray-700 text-sm mb-2">{{ $review->comment }}</p>
                                
                                <p class="text-xs text-gray-500">{{ __('Posted') }} {{ $review->created_at->diffForHumans() }}</p>
                            </div>
                        @empty
                            <p class="text-center text-gray-500">{{ __('No reviews found') }}</p>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $reviews->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
