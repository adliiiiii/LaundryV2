# Anti-slop provenance

Source assets: the `install-anti-slop` skill bundled with opencode.

Source identity: the skill package does not expose a separate source commit;
the installed revision is therefore recorded as the local skill asset snapshot
used on 2026-11-28.

Installed plugin entry point: `tools/oxlint/anti-slop/index.ts`.

The nested `vendor/eslint-stylistic/UPSTREAM.md` records the upstream revision
for the vendored spacing implementation and its local adaptations.

Intentional deviations: the optional Effect plugin is not enabled because this
project has no direct `effect` dependency.
