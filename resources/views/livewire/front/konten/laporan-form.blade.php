<div>
   @auth
        @if (auth()->user()->role == 'user')
            <livewire:user.create-laporan>
        @else
            anda admin
        @endif
    @else

    @endauth
</div>
