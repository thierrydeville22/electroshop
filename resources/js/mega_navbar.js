
    ((init) => (document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", init) : init()))(() => {
    const nav = document.getElementById("mm-store");
    if (!nav) return;
    const menu = document.getElementById("mm-store-menu");
    const toggle = document.getElementById("mm-store-toggle");
    const close = document.getElementById("mm-store-close");
    const scrim = document.getElementById("mm-store-scrim");
    const sections = [...nav.querySelectorAll("[data-menu]")];
    const wide = window.matchMedia("(min-width: 64rem)");
    const buttonOf = (section) => section.querySelector(":scope > button");
    const panelOf = (section) => document.getElementById(buttonOf(section).getAttribute("aria-controls"));
    const isOpen = (section) => buttonOf(section).getAttribute("aria-expanded") === "true";
    const drawerOpen = () => menu.hasAttribute("data-open");
    // The panel a click opened: the pointer leaving it doesn't close it.
    let pinned = null;
    let openTimer = 0;
    let closeTimer = 0;

    const show = (section, open) => {
    buttonOf(section).setAttribute("aria-expanded", String(open));
    panelOf(section).hidden = !open;
};
    // In the bar one panel is open at a time. A panel opened from closed fades in (data-enter, for
    // that moment only); going from one open panel to the next swaps them in place.
    const openOnly = (section, pin) => {
    const fresh = !sections.some(isOpen);
    sections.forEach((s) => {
    if (s !== section) show(s, false);
});
    if (fresh) {
    const panel = panelOf(section);
    panel.setAttribute("data-enter", "");
    setTimeout(() => panel.removeAttribute("data-enter"), 200);
}
    show(section, true);
    pinned = pin ? section : null;
};
    const closeAll = () => {
    sections.forEach((s) => show(s, false));
    pinned = null;
};

    sections.forEach((section) => {
    const button = buttonOf(section);
    button.addEventListener("click", () => {
    clearTimeout(openTimer);
    // In the drawer, sections open and close side by side.
    if (!wide.matches) show(section, !isOpen(section));
    // A click keeps a panel the mouse opened; a second click closes it.
    else if (isOpen(section) && pinned === section) closeAll();
    else openOnly(section, true);
});
    // With a mouse, resting on a trigger opens its panel after a moment, and the panel waits
    // while the pointer travels to it.
    button.addEventListener("pointerenter", (event) => {
    if (!wide.matches || event.pointerType !== "mouse" || isOpen(section)) return;
    openTimer = setTimeout(() => openOnly(section, false), 150);
});
    section.addEventListener("pointerenter", (event) => {
    if (wide.matches && event.pointerType === "mouse" && isOpen(section)) clearTimeout(closeTimer);
});
    section.addEventListener("pointerleave", (event) => {
    if (!wide.matches || event.pointerType !== "mouse") return;
    clearTimeout(openTimer);
    if (!isOpen(section) || pinned === section || section.contains(document.activeElement)) return;
    clearTimeout(closeTimer);
    closeTimer = setTimeout(() => show(section, false), 300);
});
    // Tabbing out of a panel closes it. Focus that goes nowhere (a click on the panel's own
    // padding) doesn't.
    section.addEventListener("focusout", (event) => {
    if (!wide.matches || !event.relatedTarget || section.contains(event.relatedTarget)) return;
    show(section, false);
    if (pinned === section) pinned = null;
});
});

    // Below lg the whole list is a drawer: a modal dialog while open.
    const tabbable = () => [...menu.querySelectorAll("a[href], button:not([disabled]), input")].filter((el) => el.tabIndex >= 0 && el.getClientRects().length > 0);
    const setOpen = (open) => {
    toggle.setAttribute("aria-expanded", String(open));
    menu.toggleAttribute("data-open", open);
    scrim.hidden = !open;
    document.documentElement.classList.toggle("overflow-hidden", open);
    if (open) {
    menu.setAttribute("role", "dialog");
    menu.setAttribute("aria-modal", "true");
    menu.setAttribute("aria-label", "Menu");
} else {
    menu.removeAttribute("role");
    menu.removeAttribute("aria-modal");
    menu.removeAttribute("aria-label");
}
};
    const dismiss = () => {
    setOpen(false);
    toggle.focus();
};
    toggle.addEventListener("click", () => {
    setOpen(true);
    close.focus();
});
    close.addEventListener("click", dismiss);
    scrim.addEventListener("click", dismiss);

    document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
    // A panel in the bar closes first, back to its trigger; otherwise the drawer.
    const open = sections.find(isOpen);
    if (wide.matches && open) {
    const inside = open.contains(document.activeElement);
    closeAll();
    if (inside) buttonOf(open).focus();
} else if (drawerOpen()) {
    event.preventDefault();
    dismiss();
}
} else if (event.key === "Tab" && drawerOpen()) {
    // Tab and Shift+Tab go round the drawer.
    const items = tabbable();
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
    // Focus that lands behind the open drawer moves into it.
    document.addEventListener("focusin", (event) => {
    if (drawerOpen() && !menu.contains(event.target)) tabbable()[0]?.focus();
});

    // A click outside the menus closes the open panel.
    document.addEventListener("click", (event) => {
    const open = sections.find(isOpen);
    if (wide.matches && open && !event.composedPath().some((el) => sections.includes(el))) closeAll();
});
    // Following a link closes the menu (pages that change without a reload need this).
    menu.addEventListener("click", (event) => {
    if (!event.target.closest("a[href]")) return;
    closeAll();
    if (drawerOpen()) setOpen(false);
});

    // Crossing lg swaps the bar and the drawer, so everything closes once the width settles (a
    // window that only flickers across it, as a full-page screenshot makes it, keeps its menus).
    let wasWide = wide.matches;
    wide.addEventListener("change", () => {
    setTimeout(() => {
    if (wide.matches === wasWide) return;
    wasWide = wide.matches;
    closeAll();
    setOpen(false);
}, 100);
});
});

((init) => (document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", init) : init()))(() => {
    const root = document.getElementById("cart-mini");
    if (!root) return;
    const opener = document.getElementById("cart-mini-open");
    const panel = document.getElementById("cart-mini-panel");
    const status = document.getElementById("cart-mini-status");
    const badge = document.getElementById("cart-mini-badge");
    const count = document.getElementById("cart-mini-count");
    const empty = document.getElementById("cart-mini-empty");
    const subtotalEl = document.getElementById("cart-mini-subtotal");
    const checkout = document.getElementById("cart-mini-checkout");

    const money = (n) => `£${n.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")}`;
    const round = (n) => Math.round(n * 100) / 100;
    const priceOf = (li) => Number(li.getAttribute("data-price"));
    const say = (text) => {
    status.textContent = text;
};

    // ── The popover ──
    // The bag opens and closes it. Escape closes it with focus back on the bag; so does a click
    // outside, and tabbing out of it. It stays open while its own lines change.
    const setOpen = (open, refocus) => {
    opener.setAttribute("aria-expanded", String(open));
    panel.hidden = !open;
    if (refocus) opener.focus();
};
    opener.addEventListener("click", () => setOpen(panel.hidden));
    document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !panel.hidden) {
    event.preventDefault();
    setOpen(false, true);
}
});
    // The click's path, not its target: Remove hides its own button, which then reads as outside.
    document.addEventListener("click", (event) => {
    const path = event.composedPath();
    if (!panel.hidden && !path.includes(panel) && !path.includes(opener)) setOpen(false);
});
    panel.addEventListener("focusout", (event) => {
    const next = event.relatedTarget;
    if (next && !panel.contains(next) && next !== opener) setOpen(false);
});

    // ── Lines ──
    // Each line has a stepper from 1 to its stock (the field's max) that moves its total, and
    // Remove, which leaves a sentence with Undo in the line's place. The design's render() redraws
    // the totals after every change, and say() announces them.
    const lines = () => [...root.querySelectorAll("[data-line]")];
    const isLive = (li) => !li.hidden && li.querySelector("[data-gone]").hidden;
    const nameOf = (li) => li.getAttribute("data-name");
    const qtyOf = (li) => Number(li.querySelector("[data-qty]").value);
    const show = (li, q) => {
    const input = li.querySelector("[data-qty]");
    const each = li.querySelector("[data-each]");
    input.value = String(q);
    li.querySelector('[data-step="-1"]').disabled = q <= 1;
    li.querySelector('[data-step="1"]').disabled = q >= Number(input.max);
    li.querySelector("[data-line-total]").textContent = money(priceOf(li) * q);
    each.textContent = `${money(priceOf(li))} each`;
    each.hidden = q === 1;
};
    const setQty = (li, wanted) => {
    const max = Number(li.querySelector("[data-qty]").max);
    const q = Math.min(max, Math.max(1, Math.floor(wanted) || 1));
    show(li, q);
    render();
    say(wanted > max ? `Only ${max} of ${nameOf(li)} in stock. Total ${totalText()}.` : `${nameOf(li)}, quantity ${q}. Total ${totalText()}.`);
};
    const removeLine = (li) => {
    li.querySelector("[data-body]").hidden = true;
    li.querySelector("[data-gone]").hidden = false;
    render();
    say(`${nameOf(li)} removed. Total ${totalText()}.`);
    li.querySelector("[data-undo]").focus();
};
    const restoreLine = (li) => {
    li.querySelector("[data-gone]").hidden = true;
    li.querySelector("[data-body]").hidden = false;
    render();
    say(`${nameOf(li)} is back. Total ${totalText()}.`);
    li.querySelector("[data-remove]").focus();
};
    root.addEventListener("click", (event) => {
    const step = event.target.closest("[data-step]");
    const remove = event.target.closest("[data-remove]");
    const undo = event.target.closest("[data-undo]");
    if (step) {
    const li = step.closest("[data-line]");
    setQty(li, qtyOf(li) + Number(step.getAttribute("data-step")));
    // A stepper that reached its limit is now disabled: focus stays in the line, on the field.
    if (step.disabled) li.querySelector("[data-qty]").focus();
} else if (remove) removeLine(remove.closest("[data-line]"));
    else if (undo) restoreLine(undo.closest("[data-line]"));
});
    // A typed whole number in range shows at once; anything else is settled when the field is left.
    root.addEventListener("input", (event) => {
    const input = event.target.closest("[data-qty]");
    if (!input) return;
    const q = Number(input.value);
    if (Number.isInteger(q) && q >= 1 && q <= Number(input.max)) {
    show(input.closest("[data-line]"), q);
    render();
}
});
    root.addEventListener("change", (event) => {
    const input = event.target.closest("[data-qty]");
    if (input) setQty(input.closest("[data-line]"), Number(input.value));
});

    const totals = () => {
    const live = lines().filter(isLive);
    return { items: live.reduce((n, li) => n + qtyOf(li), 0), subtotal: round(live.reduce((sum, li) => sum + priceOf(li) * qtyOf(li), 0)) };
};
    const totalText = () => money(totals().subtotal);

    // The bag's count, the heading's count and the subtotal follow the lines.
    function render() {
    const t = totals();
    badge.textContent = String(t.items);
    opener.setAttribute("aria-label", t.items === 1 ? "Bag, 1 item" : `Bag, ${t.items} items`);
    count.textContent = `(${t.items})`;
    subtotalEl.textContent = money(t.subtotal);
    checkout.disabled = t.items === 0;
    empty.hidden = t.items > 0;
}
});
