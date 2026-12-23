<style>
    .refs { padding: 4rem 0 7rem; background: var(--color-black); }

    /* Section switcher shared by the three References pages */
    .refs-tabs { display: inline-flex; gap: 0.35rem; padding: 0.35rem; margin-bottom: 3rem; background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 100px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04); max-width: 100%; overflow-x: auto; scrollbar-width: none; }
    .refs-tabs::-webkit-scrollbar { display: none; }
    .refs-tab { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.25rem; border-radius: 100px; font-size: 0.85rem; font-weight: 600; color: var(--color-text-secondary); white-space: nowrap; transition: var(--transition); }
    .refs-tab i { font-size: 0.8rem; opacity: 0.8; }
    .refs-tab:hover { color: var(--color-teal); }
    .refs-tab.active { background: var(--color-teal); color: #fff; box-shadow: 0 6px 18px var(--color-teal-glow-strong); }

    .refs-empty { text-align: center; padding: 4.5rem 1.5rem; border: 1px dashed var(--color-border-teal); border-radius: 12px; background: var(--color-surface); color: var(--color-text-secondary); }
    .refs-empty i { font-size: 2rem; color: var(--color-teal); margin-bottom: 1rem; }
    .refs-empty h2 { font-family: var(--font-heading); font-size: 1.3rem; margin-bottom: 0.4rem; color: var(--color-text-primary); }

    @media (max-width: 768px) {
        .refs { padding: 2.5rem 0 5rem; }
        .refs-tabs { display: flex; margin-bottom: 2rem; }
        .refs-tab { flex: 1; justify-content: center; padding: 0.6rem 0.9rem; font-size: 0.8rem; }
        .refs-tab i { display: none; }
    }
</style>
