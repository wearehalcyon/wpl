@extends('admin.layouts.admin')

@section('title', 'Themes')

@section('content')
    <div class="flex items-center gap-3 mb-4">
        <h1 class="text-[23px] font-normal text-wp-text m-0">Themes</h1>
        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full bg-wp-text-muted text-white text-[12px] font-semibold">
            {{ count($themes) }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($themes as $theme)
            <div class="bg-white border {{ $theme['active'] ? 'border-wp-primary ring-1 ring-wp-primary' : 'border-wp-border' }} shadow-xs flex flex-col overflow-hidden">
                {{-- Theme Visual Preview Card --}}
                <div class="h-44 p-5 flex flex-col justify-between {{ $theme['slug'] === 'classic-journal' ? 'bg-[#1d2327] text-white' : 'bg-[#fbfaf8] text-[#111111] border-b border-wp-border-light' }}">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] uppercase tracking-wider opacity-70">{{ $theme['slug'] }}</span>
                        <span class="text-[11px] px-2 py-0.5 rounded {{ $theme['active'] ? 'bg-wp-primary text-white' : 'bg-black/10' }}">
                            v{{ $theme['version'] }}
                        </span>
                    </div>
                    <div>
                        <div class="text-xl font-semibold">{{ $theme['name'] }}</div>
                        <div class="text-[12px] opacity-75 mt-1 line-clamp-2">{{ $theme['description'] }}</div>
                    </div>
                </div>

                {{-- Footer Bar --}}
                <div class="px-4 py-3 flex items-center justify-between gap-2 {{ $theme['active'] ? 'bg-wp-sidebar text-white' : 'bg-[#f6f7f7] text-wp-text' }}">
                    <div class="truncate">
                        @if ($theme['active'])
                            <span class="font-semibold">Active:</span> {{ $theme['name'] }}
                        @else
                            <span class="font-semibold">{{ $theme['name'] }}</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @if ($theme['active'])
                            <a href="{{ url('/') }}" target="_blank" class="wp-button-primary text-[12px]">View Site</a>
                        @else
                            <form method="POST" action="{{ url('/wp-admin/themes.php/activate') }}">
                                @csrf
                                <input type="hidden" name="theme" value="{{ $theme['slug'] }}">
                                <button type="submit" class="wp-button-primary text-[12px]">Activate</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-wp-border p-8 text-center text-wp-text-muted">
                No themes found in <code>content/themes/</code>.
            </div>
        @endforelse
    </div>
@endsection
