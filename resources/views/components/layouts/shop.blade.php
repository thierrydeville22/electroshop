@props([
    'title' => 'ElectroShop - Composants électroniques',
    'description' => 'Découvrez notre sélection de composants électroniques, ordinateurs et accessoires.',
])
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') . ' | ' . $title }}</title>
    <meta name="description" content="{{ $description }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    @livewireStyles
</head>
    <body class="min-h-screen bg-gray-100 text-gray-900 antialiased">

    <x-layouts.partials.shop.header/>
    <x-layouts.partials.shop.navigation/>

    <main class="min-h-[60vh]">
        {{ $slot }}
    </main>

    <x-layouts.partials.footer/>

    @stack('scripts')
    <script>

        ((init) => (document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", init) : init()))(() => {
        const root = document.getElementById("ps-sheet");
        if (!root) return;
        const opener = root.querySelector("#ps-sheet-open");
        const overlay = root.querySelector("#ps-sheet-overlay");
        const panel = root.querySelector("#ps-sheet-panel");
        const form = root.querySelector("#ps-sheet-form");
        const input = root.querySelector("#ps-sheet-input");
        const clear = root.querySelector("#ps-sheet-clear");
        const list = root.querySelector("#ps-sheet-list");
        const sugg = root.querySelector("#ps-sheet-sugg");
        const none = root.querySelector("#ps-sheet-none");
        const count = root.querySelector("#ps-sheet-count");
        const frames = [...list.querySelectorAll("[role=option][data-search]")];
        const chips = [...sugg.querySelectorAll("[data-query]")];
        const MAX_SUGG = 4;
        const focusable = () => [...panel.querySelectorAll("a[href]:not([tabindex='-1']), button:not([disabled]):not([tabindex='-1']), input")].filter((el) => !el.closest("[hidden]"));
        console.log(overlay.hidden)
        let open = !overlay.hidden;

        let active = null;

        // The matched part of a name or a suggestion is set in ink and semibold.
        const mark = (span, query) => {
        const text = span.textContent;
        const at = query ? text.toLowerCase().indexOf(query) : -1;
        if (at < 0) {
        span.textContent = text;
        return;
    }
        const strong = document.createElement("mark");
        strong.className = "bg-transparent font-semibold text-neutral-950 dark:text-neutral-50";
        strong.textContent = text.slice(at, at + query.length);
        span.replaceChildren(text.slice(0, at), strong, text.slice(at + query.length));
    };

        const shown = () => frames.filter((frame) => !frame.hidden);
        // The active frame is the input's active descendant: tinted and scrolled into view.
        const activate = (frame) => {
        frames.forEach((other) => other.setAttribute("aria-selected", String(other === frame)));
        active = frame;
        if (!frame) {
        input.removeAttribute("aria-activedescendant");
        return;
    }
        input.setAttribute("aria-activedescendant", frame.id);
        frame.scrollIntoView({ block: "nearest" });
    };

        // Narrows the suggestions and the frames to the words typed, and says how many frames match.
        const filter = () => {
        const raw = input.value.trim();
        const query = raw.toLowerCase();
        let n = 0;
        chips.forEach((chip) => {
        const fits = query !== "" && chip.getAttribute("data-query").includes(query) && n < MAX_SUGG;
        if (fits) n += 1;
        chip.parentElement.hidden = !fits;
        mark(chip.querySelector("[data-name]"), query);
    });
        sugg.hidden = n === 0;
        let found = 0;
        frames.forEach((frame) => {
        const fits = frame.getAttribute("data-search").includes(query);
        frame.hidden = !fits;
        if (fits) found += 1;
        mark(frame.querySelector("[data-name]"), query);
    });
        none.hidden = found > 0;
        count.textContent = found === 0 ? "No frames" : found === 1 ? "1 frame" : `${found} frames`;
        root.querySelector("#ps-sheet-none-q").textContent = raw;
        root.querySelector("#ps-sheet-all-q").textContent = raw;
        clear.hidden = raw === "";
        activate(null);
    };

        const setOpen = (next) => {
        open = next;
        overlay.hidden = !next;
        opener.setAttribute("aria-expanded", String(next));
        // The page behind doesn't scroll while the search is open.
        document.documentElement.classList.toggle("overflow-hidden", next);
        if (next) {
        input.focus();
        input.select();
    } else {
        activate(null);
        opener.focus();
    }
    };
        if (open) document.documentElement.classList.add("overflow-hidden");

        opener.addEventListener("click", () => setOpen(true));
        root.querySelectorAll("[data-sheet-close]").forEach((el) => el.addEventListener("click", () => setOpen(false)));

        document.addEventListener("keydown", (event) => {
        if (!open) {
        // "/" opens the search from anywhere outside a field; ⌘K and Ctrl K too.
        const typing = event.target.closest("input, textarea, select, [contenteditable]");
        if ((event.key === "/" && !typing) || (event.key.toLowerCase() === "k" && (event.metaKey || event.ctrlKey))) {
        event.preventDefault();
        setOpen(true);
    }
        return;
    }
        if (event.key === "Escape") {
        event.preventDefault();
        setOpen(false);
    } else if (event.key === "Tab") {
        // Tab and Shift+Tab go round the search, never out to the page behind it.
        const items = focusable();
        const first = items[0];
        const last = items[items.length - 1];
        if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
    }
    });
        // Focus that lands behind the open search (a click, or Tab from outside the page) moves into it.
        document.addEventListener("focusin", (event) => {
        if (open && !panel.contains(event.target)) input.focus();
    });

        input.addEventListener("input", filter);
        input.addEventListener("keydown", (event) => {
        const items = shown();
        const i = items.indexOf(active);
        if (event.key === "ArrowDown" || event.key === "ArrowUp") {
        event.preventDefault();
        if (!items.length) return;
        if (event.key === "ArrowDown") activate(items[Math.min(i + 1, items.length - 1)]);
        else activate(i <= 0 ? items[0] : items[i - 1]);
    } else if (event.key === "Enter" && active) {
        // Enter on a frame opens it; with none active the form searches the words typed.
        event.preventDefault();
        active.click();
    }
    });
        clear.addEventListener("click", () => {
        input.value = "";
        filter();
        input.focus();
    });
        // A suggestion puts its words in the field.
        chips.forEach((chip) => chip.addEventListener("click", () => {
        input.value = chip.getAttribute("data-query");
        filter();
        input.focus();
    }));

        list.addEventListener("mousedown", (event) => event.preventDefault());
        list.addEventListener("pointermove", (event) => {
        const frame = event.target.closest("[role=option][data-search]");
        if (frame && frame !== active) activate(frame);
    });
        // A frame, or See all, goes to its page: the search closes behind it.
        list.addEventListener("click", (event) => {
        if (event.target.closest("[role=option][data-search]")) setOpen(false);
    });
        root.querySelector("#ps-sheet-all").addEventListener("click", () => setOpen(false));

        // A stand-in for the results page: the form would load /search?q=…
        form.addEventListener("submit", (event) => {
        event.preventDefault();
        if (input.value.trim()) setOpen(false);
    });
    });
</script>
@livewireScripts
</body>
</html>
