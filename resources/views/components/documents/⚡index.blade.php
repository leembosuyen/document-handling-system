<?php

use App\Models\Document;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public string $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[Computed]
    public function documents()
    {
        return Document::where('user_id', auth()->id())
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('original_name', 'like', '%' . $this->search . '%')
                        ->orWhere('category', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);
    }

    public function delete(int $id)
    {
        $document = Document::where('user_id', auth()->id())->findOrFail($id);

        Storage::delete($document->file_path);
        $document->delete();
    }
};
?>

<div class="p-6 md:p-10">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My documents</h1>
            <p class="mt-1 text-gray-500">View, download and manage your files.</p>
        </div>

        <a href="/documents/upload"
            class="inline-block text-center px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
            + Upload document
        </a>
    </div>

    @if (session('success'))
        <div class="mt-6 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6">
        <input type="text" wire:model.live.debounce.300ms="search"
            placeholder="Search by title, file name or category..."
            class="w-full sm:w-96 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none">
    </div>

    <div class="mt-4 bg-white rounded-xl border border-gray-200 overflow-x-auto">

        @if ($this->documents->count())
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Size</th>
                        <th class="px-6 py-3">Uploaded</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($this->documents as $document)
                        <tr wire:key="doc-{{ $document->id }}" class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $document->title }}</p>
                                <p class="text-xs text-gray-500">{{ $document->original_name }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">
                                    {{ $document->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $document->formatted_size }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $document->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="/documents/{{ $document->id }}/download"
                                    class="text-blue-600 hover:text-blue-800 font-medium">Download</a>
                                <button wire:click="delete({{ $document->id }})"
                                    wire:confirm="Delete this document? This cannot be undone."
                                    class="ml-4 text-red-600 hover:text-red-800 font-medium">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-6 py-4 border-t border-gray-100">
                {{ $this->documents->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center text-gray-500">
                No documents found.
            </div>
        @endif

    </div>
</div>
