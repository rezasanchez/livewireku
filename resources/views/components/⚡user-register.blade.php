<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    #[Validate('required|min:3')]
    public $name = '';

    #[Validate('required|email:dns|unique:users')]
    public $email = '';

    #[Validate('required|min:3')]
    public $password = '';

    #[Validate('image|max:5000')]
    public $avatar;

    public function createNewUser()
    {
        $validated = $this->validate();

        if ($this->avatar) {
            $validated['avatar'] = $this->avatar->store('avatar', 'public');
        }

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'avatar' => $validated['avatar'],
        ]);

        $this->reset();

        session()->flash('success', 'User successfully created');

        $this->dispatch('user-created');
    }
};
?>



<div class="w-1/3">
    <div class="flex flex-col items-center justify-center px-4 py-8 mx-auto lg:px-0 sm:py-16 lg:py-24">

        <div class="my-6">
            <h2 class="text-4xl font-semibold text-indigo-600">Create Users</h2>
        </div>


        @if (session('success'))
        <div class="p-4 mb-4 text-sm text-fg-success-strong rounded-base bg-success-soft" role="alert">
            <span class="font-medium">Success alert!</span> Change a few things up and try submitting again.
        </div>
        @endif


        <div
            class="w-full p-5 border shadow bg-neutral-primary-soft rounded-base border-default md:mt-0 sm:max-w-xl md:p-8">
            <form wire:submit="createNewUser" action="POST">
                <div class="mb-4">
                    <label for="name" class="block mb-2.5 text-sm font-medium text-heading">Your name</label>
                    <input wire:model="name" type="text" id="name" name="name"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                        placeholder="Johnd doe" />
                    @error('name')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="email" class="block mb-2.5 text-sm font-medium text-heading">Your email</label>
                    <input wire:model="email" type="text" id="email" name="email"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                        placeholder="example@company.com" />
                    @error('email')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="password" class="block mb-2.5 text-sm font-medium text-heading">Your
                        password</label>
                    <input wire:model="password" type="password" id="password" name="password"
                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                        placeholder="•••••••••" />
                    @error('password')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block mb-2.5 text-sm font-medium text-heading" for="avatar">Upload avatar</label>
                    <input wire:model="avatar"
                        class="block w-full text-sm border shadow-xs cursor-pointer bg-neutral-secondary-medium border-default-medium text-heading rounded-base focus:ring-4 focus:ring-brand-medium focus:outline-hidden placeholder:text-body"
                        id="avatar" name="avatar" type="file" accept="image/png, image/jpg, image/jpeg">
                    @error('avatar')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div wire:loading wire:target="avatar"
                    class="flex items-center justify-center w-20 h-20 text-xs font-medium border border-gray-400 rounded bg-neutral-100">
                    <div
                        class="px-2 py-px text-xs font-medium rounded-sm ring-1 ring-inset ring-neutral-100 bg-neutral-100 animate-pulse">
                        loading...</div>
                </div>

                @if ($avatar)
                <div class="my-2">
                    <p class="font-medium text-sm/6">Preview</p>
                    <img src="{{ $avatar->temporaryUrl() }}" class="block object-cover w-20 h-20 rounded">
                </div>
                @endif

                <button type="submit"
                    class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none w-full mb-3">Login</button>
            </form>
        </div>
    </div>
</div>