
<script>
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
</script>
