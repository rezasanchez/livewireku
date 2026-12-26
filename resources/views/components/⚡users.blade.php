<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Users List')] class extends Component {
    //
};
?>

<div class="flex justify-center gap-10">
    <livewire:user-register />
    <livewire:users-list lazy />
</div>
