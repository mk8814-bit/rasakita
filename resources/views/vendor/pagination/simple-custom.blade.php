@if ($paginator->hasPages())
<nav style="display: flex; justify-content: center; align-items: center; gap: 12px; margin-top: 20px;">
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
        <span style="padding: 8px 18px; border-radius: 20px; border: 1px solid #ddd; color: #aaa; font-size: 0.9rem; cursor: not-allowed; user-select: none;">
            Sebelumnya
        </span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" style="padding: 8px 18px; border-radius: 20px; border: 1px solid var(--terracotta, #8B4513); color: var(--terracotta, #8B4513); font-size: 0.9rem; text-decoration: none; transition: all 0.2s ease;" onmouseover="this.style.background='var(--terracotta, #8B4513)';this.style.color='white';" onmouseout="this.style.background='transparent';this.style.color='var(--terracotta, #8B4513)';">
            Sebelumnya
        </a>
    @endif

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" style="padding: 8px 18px; border-radius: 20px; border: 1px solid var(--terracotta, #8B4513); color: var(--terracotta, #8B4513); font-size: 0.9rem; text-decoration: none; transition: all 0.2s ease;" onmouseover="this.style.background='var(--terracotta, #8B4513)';this.style.color='white';" onmouseout="this.style.background='transparent';this.style.color='var(--terracotta, #8B4513)';">
            Selanjutnya
        </a>
    @else
        <span style="padding: 8px 18px; border-radius: 20px; border: 1px solid #ddd; color: #aaa; font-size: 0.9rem; cursor: not-allowed; user-select: none;">
            Selanjutnya
        </span>
    @endif
</nav>
@endif
