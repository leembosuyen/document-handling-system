<?php

use App\Models\Document;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('required|in:Report,Invoice,Contract,Certificate,Other')]
    public string $category = '';

    #[Validate('nullable|string|max:1000')]
    public string $description = '';

    #[Validate('required|file|max:10240')]
    public $file;

    public function save()
    {
        $this->validate();

        $path = $this->file->store('documents/' . auth()->id());

        Document::create([
            'user_id' => auth()->id(),
            'title' => $this->title,
            'category' => $this->category,
            'description' => $this->description ?: null,
            'file_path' => $path,
            'original_name' => $this->file->getClientOriginalName(),
            'size' => $this->file->getSize(),
        ]);

        session()->flash('success', 'Document uploaded successfully.');

        return $this->redirect('/documents');
    }
};
?>

<div class="p-6 md:p-10 max-w-2xl">

    <h1 class="text-2xl font-bold text-gray-900">Upload document</h1>
    <p class="mt-1 text-gray-500">Maximum file size: 10 MB.</p>

    <form wire:submit="save" class="mt-8 bg-white rounded-xl border border-gray-200 p-6 space-y-5">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
            <input type="text" wire:model="title"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none">
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
            <select wire:model="category"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none">
                <option value="">Select a category</option>
                <option>Report</option>
                <option>Invoice</option>
                <option>Contract</option>
                <option>Certificate</option>
                <option>Other</option>
            </select>
            @error('category')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description (optional)</label>
            <textarea wire:model="description" rows="3"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"></textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">File</label>
            <input type="file" wire:model="file"
                class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100">
            <div wire:loading wire:target="file" class="mt-1 text-sm text-gray-500">Uploading...</div>
            @error('file')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                class="px-5 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                <span wire:loading.remove wire:target="save">Upload</span>
                <span wire:loading wire:target="save">Saving...</span>
            </button>
            <a href="/documents" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
        </div>

    </form>
</div>
