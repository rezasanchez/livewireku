<?php

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $query = '';

    #[On('user-created')]
    public function updatedQuery()
    {
        $this->resetPage();
    }

    public function search()
    {
        $this->resetPage();
    }

    public function placeholder()
    {
        return view('livewire.placeholders.skeleton');
    }

    #[Computed]
    public function users()
    {
        sleep(1);
        return User::latest()
            ->where('name', 'like', "%{$this->query}%")
            ->paginate(6);
    }
};
?>

<div wire:poll class="w-1/2 py-8 lg:px-0 sm:py-16 lg:py-24">

    <div class="my-6 text-center">
        <h2 class="text-4xl font-semibold text-indigo-600">Users list</h2>
    </div>

    <form wire:submit="search" class="max-w-md mx-auto">
        <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Search</label>
        <div class="relative">
            <div class="absolute inset-y-0 flex items-center pointer-events-none inset-s-0 ps-3">
                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>
            </div>
            <input wire:model.live="query" type="search" id="search" name="search"
                class="block w-full p-3 text-sm border shadow-xs ps-9 bg-neutral-secondary-medium border-default-medium text-heading rounded-base focus:ring-4 focus:ring-brand-medium placeholder:text-body"
                placeholder="Search User(s)..." />
            <button type="submit"
                class="absolute inset-e-1.5 bottom-1.5 text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Search</button>
        </div>
    </form>


    <ul role="list" class="divide-y divide-gray-100">
        @foreach ($this->users as $user)
        <li class="flex justify-between py-5 gap-x-6">
            <div class="flex gap-x-4">
                <img class="flex-none w-12 h-12 rounded-full bg-gray-50"
                    src="{{ $user->avatar ?? asset('img/default-avatar.jpeg') }}" alt="{{ $user->name }}">
                <div class="flex-auto min-w-0">
                    <p class="text-sm font-semibold leading-6 text-gray-900">{{ $user->name }}</p>
                    <p class="mt-1 text-xs leading-5 text-gray-500 truncate">{{ $user->email }}</p>
                </div>
            </div>
            <div class="hidden sm:flex sm:flex-col sm:items-end">
                <p class="mt-1 text-xs leading-5 text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
            </div>
        </li>
        @endforeach

    </ul>

    {{ $this->users->links() }}

</div>