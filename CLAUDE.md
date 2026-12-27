# Demo (RISE plugin)

Free example plugin for developers ("start your own plugin from this"), improved version of the public github.com/fairsketch/Demo. Plain RISE plugin like Contact_Us_Page / Login_Page_Builder: **no `System/` framework, no Plugin_Manager code, no license check**. `Requires at least: 3.0` – keep it working on old cores (see Rules).
Own folder, untracked in RISE. Never commit. Keep this plugin's knowledge here (`.claude/notes/`), never in RISE notes.

## Rules
- **Old-core compatibility (3.0+):** use only core functions/hooks/lang keys that exist in RISE 3.0 (checked 2026-12-27 against the pre-3.1 commit: `git log -S'"app_version" => "3.1"' -- app/Config/Rise.php`, archive its parent to a temp dir and grep). No `_get_clean_value` (3.1+) → cast ints in SQL; no `Read_only_session`, `includes/upload_button`, 4.x-only lang keys (ex: `image` → own `demo_image`); no app_lang english fallback before 4.3 → keys must exist in each shipped language.
- It's a teaching example: keep code small, commented in plain words, core patterns only (Taxes-style CRUD). README.md = the guidelines buyers read; update it with structural changes.
- Prefix `demo` for tables, lang keys, helper functions, CSS classes.
- `index.php` may be included twice per request (Settings > Plugins) → only hooks + `require_once`; helpers `function_exists`-guarded.

## Knowledge
- `.claude/notes/plugin.md` – files, tables, flows, testing. Update after every change.
