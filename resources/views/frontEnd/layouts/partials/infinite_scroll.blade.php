@php
    $nextUrl = $products->nextPageUrl();
    $totalCount = $products->total();
    $loadedCount = $products->lastItem() ?? 0;
@endphp

@if($totalCount > 0)
<div class="sc-infinite-wrap"
     id="sc-infinite-wrap"
     data-next-url="{{ $nextUrl ?? '' }}"
     data-total="{{ $totalCount }}"
     data-loaded="{{ $loadedCount }}"
     data-grid-selector="{{ $gridSelector ?? '.sc-infinite-grid' }}">

    <div class="sc-scroll-loader" id="sc-scroll-loader" aria-live="polite" style="display: none;">
        <div class="sc-skeleton-grid" aria-hidden="true">
            @for($i = 0; $i < 6; $i++)
            <div class="sc-skeleton-card">
                <div class="sc-skel-img sc-shimmer"></div>
                <div class="sc-skel-line sc-shimmer"></div>
                <div class="sc-skel-line is-short sc-shimmer"></div>
                <div class="sc-skel-btn sc-shimmer"></div>
            </div>
            @endfor
        </div>
        <div class="sc-scroll-loader-pill">
            <div class="sc-scroll-spinner" aria-hidden="true">
                <span class="sc-ring"></span>
                <span class="sc-core"></span>
            </div>
            <div class="sc-scroll-loader-text">
                <strong>{{ gh_t('Loading more products') }}<span class="sc-dot-wave"><i></i><i></i><i></i></span></strong>
                <span id="sc-scroll-progress-text">{{ $loadedCount }} / {{ $totalCount }}</span>
            </div>
        </div>
    </div>

    <div class="sc-scroll-error" id="sc-scroll-error" style="display: none;">
        <span><i class="fa-solid fa-circle-exclamation me-1"></i> {{ gh_t('Failed to load more products.') }}</span>
        <button type="button" class="sc-scroll-retry-btn" id="sc-scroll-retry">
            <i class="fa-solid fa-rotate-right"></i> {{ gh_t('Try Again') }}
        </button>
    </div>

    <div class="sc-scroll-end" id="sc-scroll-end" style="{{ empty($nextUrl) && $totalCount > 0 ? '' : 'display: none;' }}">
        <span class="sc-scroll-end-pill">
            <i class="fa-solid fa-circle-check"></i>
            <span id="sc-scroll-end-text">{{ gh_t('Show all') }} ({{ $totalCount }})</span>
        </span>
    </div>

    <div id="sc-scroll-sentinel" style="height: 1px; width: 100%;" aria-hidden="true"></div>
</div>

@once
@push('script')
@php
    $ghScrollLabelShowAll = gh_t('Show all');
@endphp
<script>
(function () {
    function initInfiniteScroll() {
        var wrap = document.getElementById("sc-infinite-wrap");
        if (!wrap || wrap.dataset.initialized === "1") return;
        wrap.dataset.initialized = "1";

        var showAllLabel = @json($ghScrollLabelShowAll);

        var gridSelector = wrap.getAttribute("data-grid-selector") || ".sc-infinite-grid";
        var grid = document.querySelector(gridSelector);
        if (!grid) return;

        var loader = document.getElementById("sc-scroll-loader");
        var endBox = document.getElementById("sc-scroll-end");
        var endText = document.getElementById("sc-scroll-end-text");
        var errBox = document.getElementById("sc-scroll-error");
        var retryBtn = document.getElementById("sc-scroll-retry");
        var sentinel = document.getElementById("sc-scroll-sentinel");
        var progressText = document.getElementById("sc-scroll-progress-text");

        var nextUrl = wrap.getAttribute("data-next-url") || "";
        var total = parseInt(wrap.getAttribute("data-total") || "0", 10);
        var loaded = parseInt(wrap.getAttribute("data-loaded") || "0", 10);
        var isLoading = false;

        function buildFetchUrl(url) {
            try {
                var u = new URL(url, window.location.origin);
                u.searchParams.set("infinite", "1");
                return u.toString();
            } catch (e) {
                return url + (url.indexOf("?") === -1 ? "?infinite=1" : "&infinite=1");
            }
        }

        function setShowingCount(lastItem, totalItems) {
            var el = document.querySelector(".showing-data span");
            if (el && totalItems > 0) {
                el.textContent = "1-" + lastItem + " / " + totalItems;
            }
            if (progressText) {
                progressText.textContent = lastItem + " / " + totalItems;
            }
            if (endText) {
                endText.textContent = showAllLabel + " (" + totalItems + ")";
            }
        }

        function showEndState() {
            if (loader) loader.style.display = "none";
            if (errBox) errBox.style.display = "none";
            if (endBox && total > 0) endBox.style.display = "flex";
        }

        function loadNextPage() {
            if (isLoading || !nextUrl) return;
            isLoading = true;
            if (errBox) errBox.style.display = "none";
            if (endBox) endBox.style.display = "none";
            if (loader) loader.style.display = "block";

            var startedAt = Date.now();
            fetch(buildFetchUrl(nextUrl), {
                method: "GET",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "Accept": "application/json"
                },
                credentials: "same-origin"
            })
            .then(function (res) {
                if (!res.ok) throw new Error("HTTP " + res.status);
                return res.json();
            })
            .then(function (data) {
                var elapsed = Date.now() - startedAt;
                var waitMs = Math.max(0, 260 - elapsed);
                setTimeout(function () {
                    if (data && data.html) {
                        var tmp = document.createElement("div");
                        tmp.innerHTML = data.html;
                        var newCards = Array.prototype.slice.call(tmp.children);
                        newCards.forEach(function (card, idx) {
                            card.classList.add("sc-scroll-reveal");
                            card.style.animationDelay = Math.min(idx * 25, 220) + "ms";
                            grid.appendChild(card);
                        });
                    }

                    nextUrl = (data && data.next_url) ? data.next_url : "";
                    loaded = (data && data.last_item) ? data.last_item : loaded;
                    total = (data && data.total !== undefined) ? data.total : total;
                    setShowingCount(loaded, total);

                    if (loader) loader.style.display = "none";
                    isLoading = false;

                    if (!nextUrl) {
                        showEndState();
                    } else if (sentinel) {
                        var rect = sentinel.getBoundingClientRect();
                        if (rect.top <= (window.innerHeight || document.documentElement.clientHeight) + 240) {
                            loadNextPage();
                        }
                    }
                }, waitMs);
            })
            .catch(function () {
                if (loader) loader.style.display = "none";
                if (errBox) errBox.style.display = "flex";
                isLoading = false;
            });
        }

        if (retryBtn) {
            retryBtn.addEventListener("click", function () {
                loadNextPage();
            });
        }

        if (!nextUrl) {
            showEndState();
            return;
        }

        if ("IntersectionObserver" in window && sentinel) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting && nextUrl && !isLoading) {
                        loadNextPage();
                    }
                });
            }, {
                root: null,
                rootMargin: "320px 0px",
                threshold: 0.01
            });
            observer.observe(sentinel);
        } else {
            var scrollTick = false;
            window.addEventListener("scroll", function () {
                if (scrollTick || !nextUrl || isLoading) return;
                scrollTick = true;
                requestAnimationFrame(function () {
                    scrollTick = false;
                    if (!sentinel || !nextUrl || isLoading) return;
                    var rect = sentinel.getBoundingClientRect();
                    if (rect.top <= (window.innerHeight || document.documentElement.clientHeight) + 320) {
                        loadNextPage();
                    }
                });
            }, { passive: true });
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initInfiniteScroll);
    } else {
        initInfiniteScroll();
    }
})();
</script>
@endpush
@endonce
@endif
