# Demo plugin for RISE

A small, complete example to start your own RISE plugin from. Works on RISE 3.0 and newer.

It shows:
- a left menu page with a list (add / edit / delete in a modal, undo delete, Excel / Print)
- per-record access: team members add items; the creator or an admin can edit or delete them
- a settings page (Settings > Plugins > Demo) with a text setting and an image upload
- install / update / uninstall scripts that create and remove the plugin's own tables and files
- action links under the plugin's name on Settings > Plugins

## Folder structure

```
Demo/
├── index.php                  plugin info (header) + hooks
├── Config/Routes.php          urls → controllers
├── DB/Install/database.sql    tables (run on install and update)
├── DB/Uninstall/database.sql  drop the tables (run on uninstall)
├── Language/english/          default_lang.php (+ custom_lang.php for your own changes)
├── Module/
│   ├── Controllers/           Demo.php (page), Demo_settings.php (settings)
│   ├── Models/                Demo_items_model.php, Demo_settings_model.php
│   ├── Libraries/             Demo_installer.php (runs the SQL files)
│   ├── Helpers/               demo_general_helper.php (loaded by index.php)
│   └── Views/                 demo/, settings/, update_modal.php
└── assets/css/demo.css        loaded only on the plugin's pages
```

Every folder has an `index.html` to block directory listing.

## Make your own plugin from it

1. Copy the folder and rename it, ex: `My_Plugin`. The folder name is the plugin's name in the hooks (`register_installation_hook("My_Plugin", ...)`, `app_filter_action_links_of_My_Plugin`) and the root of its namespace (`My_Plugin\Module\Controllers`).
2. Replace the prefix `demo` everywhere with your own: tables, language keys, helper functions, CSS classes, routes.
3. Update the header in `index.php` (name, description, version, `Requires at least`, author).
4. Install and activate it from Settings > Plugins (or upload a zip with the folder inside).

## Guidelines used here

- **Prefix everything** (tables, functions, classes, language keys, CSS) with the plugin prefix.
- **index.php** can be loaded twice in one request (Settings > Plugins): only hooks there; files with functions or classes are loaded with `require_once`, and every function has a `function_exists()` check.
- The plugin's classes are autoloaded only after it's activated: the install / update / uninstall hooks load their files themselves.
- **Own tables**: settings are saved in `demo_settings`, not in the core `settings` table (reading core settings with `get_setting()` is fine).
- **Uninstall cleans up**: tables dropped and uploaded files deleted.
- **Security**: guard every controller (`access_only_team_members()`, `access_only_admin_or_settings_admin()`), check record access before edit / delete, validate input (`validate_submitted_data`), clean saved text (`clean_data`), cast numbers before using them in SQL, escape output (`esc()`), keep helper methods `private` (every public method is a url), allow only the file types you need (no svg).
- **Files**: use the core file functions (`upload_file_to_temp`, `move_files_from_temp_dir_to_permanent_dir`, `delete_app_files`, `get_source_url_of_file`) so files also work with external storage.
- **Assets**: load CSS / JS only on the pages that use them, with a version query to bust the cache.
- **Language**: add new keys to `default_lang.php`; users override them in `custom_lang.php`. Reuse core keys (`save`, `title`…) when they fit.
- Use the core UI helpers (`appTable`, `appForm`, `modal_anchor`, `js_anchor`, feather icons) so the plugin looks like the rest of the app in every theme.
