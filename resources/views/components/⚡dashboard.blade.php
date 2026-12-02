<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div class="p-6 md:p-10">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">
            Welcome back, {{ auth()->user()->name }} 👋
        </h1>
        <p class="mt-1 text-gray-500">Here's an overview of your documents.</p>
    </div>

    {{-- Summary cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Total documents</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">0</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Uploaded this month</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">0</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Storage used</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">0 MB</p>
        </div>
    </div>

    {{-- Recent documents --}}
    <div class="mt-8 bg-white rounded-xl border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-900">Recent documents</h2>
        </div>

        <div class="px-6 py-12 text-center">
            <p class="text-gray-500">No documents yet.</p>
            <a href="#"
                class="inline-block mt-4 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                Upload your first document
            </a>
        </div>
    </div>

</div>
