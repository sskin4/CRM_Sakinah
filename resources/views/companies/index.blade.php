<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-6">

        {{-- Create New Company Button (Moved outside the Page Header structure) --}}
        <div class="mb-4">
            <a href="{{ route('companies.create') }}"
               class="text-white font-bold py-2 px-4 rounded" style= "background-color: #2742F5;">
                Create new company
            </a>
        </div>

        {{-- Table Card Container --}}
        <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
            
            {{-- Companies List Header --}}
            <h2 class="text-xl font-semibold text-gray-800 p-4 border-b">
                Companies list
            </h2>

            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        {{-- Name Column --}}
                        <th class="py-3 px-4 font-medium text-gray-600">Name</th>
                        {{-- Website Column (Assuming it was in the database) --}}
                        <th class="py-3 px-4 font-medium text-gray-600">Website</th>
                        {{-- Email Column --}}
                        <th class="py-3 px-4 font-medium text-gray-600">Email</th>
                        {{-- Actions Column --}}
                        <th class="py-3 px-4 text-center font-medium text-gray-600 w-36"></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($companies as $company)
                        <tr class="border-b hover:bg-gray-50">
                            {{-- Name --}}
                            <td class="py-3 px-4">{{ $company->name }}</td>
                            {{-- Website (Assuming a website attribute exists) --}}
                            <td class="py-3 px-4">
                                @if($company->website)
                                    <a href="{{ $company->website }}" target="_blank" class="text-blue-600 hover:underline">
                                        {{ $company->website }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                            {{-- Email --}}
                            <td class="py-3 px-4">{{ $company->email }}</td>

                            {{-- Actions --}}
                            <td class="py-1 px-4 text-center space-x-2 flex items-center justify-end h-full">
                                {{-- Edit Button --}}
                                <a href="{{ route('companies.edit', $company->id) }}"
                                   class="text-gray-700 bg-white border border-gray-300 hover:bg-gray-100 px-3 py-1 rounded text-sm shadow-sm h-7 flex items-center">
                                    Edit
                                </a>

                                {{-- Delete Button (using a form for DELETE request) --}}
                                <form action="{{ route('companies.destroy', $company->id) }}"
                                      method="POST" class="inline-block"
                                      onsubmit="return confirm('Delete this company?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm shadow-sm h-7 flex items-center">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-500 py-6">
                                No companies available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        {{-- Pagination (Keeping the existing one) --}}
        <div class="mt-5">
            {{ $companies->links() }}
        </div>

    </div>
</x-app-layout>