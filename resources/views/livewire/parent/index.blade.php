<div>
    @if ($displayMode === 1)
        @include('livewire.parent.list')
    @elseif ($displayMode === 2)
        @include('livewire.parent.form')
    @elseif ($displayMode === 3)
        @include('livewire.parent.show')
    @endif
</div>
