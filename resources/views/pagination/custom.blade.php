@if ($paginator->hasPages())
<div style="display:flex; align-items:center; justify-content:space-between;
    padding:15px 20px; background:white; border-top:1px solid #f0f4f8; flex-wrap:wrap; gap:10px;">

    {{-- Info --}}
    <div style="font-size:12px; color:#aaa; font-weight:600;">
        <span style="background:#eef4fd; color:#2e75b6; padding:4px 10px;
            border-radius:20px; font-weight:700;">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}
        </span>
        sur <strong style="color:#1a3a5c;">{{ $paginator->total() }}</strong> résultats
    </div>

    {{-- Buttons --}}
    <div style="display:flex; gap:4px; align-items:center;">

        {{-- First --}}
        @if (!$paginator->onFirstPage())
        <a href="{{ $paginator->url(1) }}"
            style="padding:7px 11px; background:white; border:1.5px solid #e8edf2;
            border-radius:8px; color:#1a3a5c; font-size:12px; font-weight:700;
            text-decoration:none; transition:all 0.2s;"
            onmouseover="this.style.background='#1a3a5c';this.style.color='white';this.style.borderColor='#1a3a5c'"
            onmouseout="this.style.background='white';this.style.color='#1a3a5c';this.style.borderColor='#e8edf2'">
            «
        </a>
        @endif

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
        <span style="padding:7px 14px; background:#f8faff; border:1.5px solid #f0f4f8;
            border-radius:8px; color:#ccc; font-size:12px; font-weight:700; cursor:not-allowed;">
            ‹ Préc.
        </span>
        @else
        <a href="{{ $paginator->previousPageUrl() }}"
            style="padding:7px 14px; background:white; border:1.5px solid #e8edf2;
            border-radius:8px; color:#1a3a5c; font-size:12px; font-weight:700;
            text-decoration:none; transition:all 0.2s;"
            onmouseover="this.style.background='#1a3a5c';this.style.color='white';this.style.borderColor='#1a3a5c'"
            onmouseout="this.style.background='white';this.style.color='#1a3a5c';this.style.borderColor='#e8edf2'">
            ‹ Préc.
        </a>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
            <span style="padding:7px 8px; color:#ccc; font-size:13px; font-weight:700;">…</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                    <span style="padding:7px 13px;
                        background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                        border:1.5px solid transparent;
                        border-radius:8px; color:white; font-size:12px; font-weight:800;
                        min-width:35px; text-align:center; display:inline-block;
                        box-shadow:0 3px 10px rgba(46,117,182,0.4);">
                        {{ $page }}
                    </span>
                    @else
                    <a href="{{ $url }}"
                        style="padding:7px 13px; background:white; border:1.5px solid #e8edf2;
                        border-radius:8px; color:#555; font-size:12px; font-weight:700;
                        text-decoration:none; min-width:35px; text-align:center;
                        display:inline-block; transition:all 0.2s;"
                        onmouseover="this.style.background='#eef4fd';this.style.borderColor='#2e75b6';this.style.color='#2e75b6'"
                        onmouseout="this.style.background='white';this.style.borderColor='#e8edf2';this.style.color='#555'">
                        {{ $page }}
                    </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"
            style="padding:7px 14px; background:white; border:1.5px solid #e8edf2;
            border-radius:8px; color:#1a3a5c; font-size:12px; font-weight:700;
            text-decoration:none; transition:all 0.2s;"
            onmouseover="this.style.background='#1a3a5c';this.style.color='white';this.style.borderColor='#1a3a5c'"
            onmouseout="this.style.background='white';this.style.color='#1a3a5c';this.style.borderColor='#e8edf2'">
            Suiv. ›
        </a>
        @else
        <span style="padding:7px 14px; background:#f8faff; border:1.5px solid #f0f4f8;
            border-radius:8px; color:#ccc; font-size:12px; font-weight:700; cursor:not-allowed;">
            Suiv. ›
        </span>
        @endif

        {{-- Last --}}
        @if ($paginator->hasMorePages())
        <a href="{{ $paginator->url($paginator->lastPage()) }}"
            style="padding:7px 11px; background:white; border:1.5px solid #e8edf2;
            border-radius:8px; color:#1a3a5c; font-size:12px; font-weight:700;
            text-decoration:none; transition:all 0.2s;"
            onmouseover="this.style.background='#1a3a5c';this.style.color='white';this.style.borderColor='#1a3a5c'"
            onmouseout="this.style.background='white';this.style.color='#1a3a5c';this.style.borderColor='#e8edf2'">
            »
        </a>
        @endif

    </div>
</div>
@endif
