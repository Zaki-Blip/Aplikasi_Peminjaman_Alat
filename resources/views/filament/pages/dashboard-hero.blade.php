@php
    use App\Filament\Resources\AssetReturns\AssetReturnResource;
    use App\Filament\Resources\Assets\AssetResource;
    use App\Filament\Resources\Tickets\TicketResource;
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();
    $hour = (int) now()->format('G');
    $greeting = match (true) {
        $hour < 11 => 'Selamat pagi',
        $hour < 15 => 'Selamat siang',
        $hour < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };
    $firstName = str((string) ($user?->name ?? 'Pengguna'))->trim()->explode(' ')->first() ?: 'Pengguna';
    $isStaff = (bool) $user?->hasAnyRole(['super_admin', 'staff']);
    $roleLabel = match (true) {
        (bool) $user?->hasRole('super_admin') => 'Super Admin',
        (bool) $user?->hasAnyRole(['staff']) => 'Staf',
        default => 'Peminjam',
    };

    $actions = array_values(array_filter([
        TicketResource::canCreate()
            ? ['label' => 'Buat Peminjaman', 'url' => TicketResource::getUrl('create'), 'icon' => 'heroicon-m-plus', 'primary' => true]
            : null,
        AssetReturnResource::canCreate()
            ? ['label' => 'Catat Pengembalian', 'url' => AssetReturnResource::getUrl('create'), 'icon' => 'heroicon-m-arrow-uturn-left', 'primary' => false]
            : null,
        AssetResource::canCreate()
            ? ['label' => 'Tambah Aset', 'url' => AssetResource::getUrl('create'), 'icon' => 'heroicon-m-cube', 'primary' => false]
            : null,
    ]));
@endphp

<section class="lp-hero">
    <div class="lp-hero-main">
        <span class="lp-eyebrow">
            <span class="lp-dot"></span>
            Ringkasan Operasional
        </span>

        <h1 class="lp-hero-title">{{ $greeting }}, {{ $firstName }}</h1>

        <p class="lp-hero-desc">
            @if ($isStaff)
                Pantau peminjaman, pengembalian, dan kondisi alat dalam satu tampilan.
            @else
                Pantau status peminjaman alat Anda dan ajukan pengembalian dengan mudah.
            @endif
        </p>

        <div class="lp-hero-meta">
            <span class="lp-meta-chip">
                <x-filament::icon icon="heroicon-m-calendar-days" class="lp-chip-icon" />
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
            <span class="lp-meta-chip">
                <x-filament::icon icon="heroicon-m-shield-check" class="lp-chip-icon" />
                {{ $roleLabel }}
            </span>
        </div>
    </div>

    @if (count($actions))
        <div class="lp-hero-actions">
            @foreach ($actions as $action)
                <a href="{{ $action['url'] }}" class="lp-btn {{ $action['primary'] ? 'lp-btn-primary' : 'lp-btn-secondary' }}">
                    <x-filament::icon :icon="$action['icon']" class="lp-btn-icon" />
                    {{ $action['label'] }}
                </a>
            @endforeach
        </div>
    @endif
</section>
